# Deployment Kubernetes (BKK)

Dokumen ini merangkum hal yang **wajib** dipenuhi agar aplikasi pendaftaran aman
dijalankan di Kubernetes, plus penyebab error yang paling sering muncul.

## 1. Ringkasan status

| Area | Status | Catatan |
|---|---|---|
| Session & cache | Aman multi-replica | `SESSION_DRIVER=database`, `CACHE_STORE=database` (tabel `sessions` & `cache` sudah ada). |
| Rate limit | Perlu IP asli | `trustProxies(*)` sudah aktif; pastikan ingress mengirim `X-Forwarded-For`. |
| Upload bukti bayar | **Belum aman jika tanpa PVC** | File disimpan di `storage/app/public/bukti_transfer` (disk pod). |
| Migrasi | **Berisiko jika >1 replica** | Entrypoint menjalankan `migrate`; gunakan Job + `RUN_MIGRATIONS=false`. |
| Aset frontend | Aman | `public/build` dibangun di dalam image Docker. |
| Log | Hilang saat pod restart | Set `LOG_CHANNEL=stderr` agar masuk ke log k8s. |
| HTTPS | Aman | `URL::forceScheme('https')` aktif untuk `APP_ENV != local`. |

## 2. Environment wajib

```env
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:...            # wajib, jangan pernah kosong
APP_URL=https://bkk.example.sch.id

APP_LOCALE=id
# Opsional. Jika diubah dari UTC, data lama tetap memakai offset lama;
# samakan dengan zona waktu server agar jam pendaftaran konsisten.
APP_TIMEZONE=Asia/Jakarta

LOG_CHANNEL=stderr
LOG_LEVEL=warning

DB_CONNECTION=mysql
DB_HOST=...
DB_DATABASE=bkk
DB_USERNAME=...
DB_PASSWORD=...

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
FILESYSTEM_DISK=local

# Opsional: true jika memakai HTTPS di ingress
SESSION_SECURE_COOKIE=true

# Matikan di pod app jika migrasi dijalankan lewat Job
RUN_MIGRATIONS=false

MIDTRANS_MERCHANT_ID=...
MIDTRANS_CLIENT_KEY=...
MIDTRANS_SERVER_KEY=...
MIDTRANS_PRODUCTION_STATUS=true
```

> `APP_DEBUG=true` di produksi akan menampilkan stack trace ke pengguna dan
> membocorkan isi `.env`. Pastikan `false`.

## 3. Storage upload (paling penting)

Bukti transfer disimpan oleh `Storage::disk('local')` ke:

```
storage/app/public/bukti_transfer/
```

dan disajikan lewat symlink `public/storage` → `storage/app/public`
(`php artisan storage:link`, sudah dijalankan entrypoint).

Karena filesystem pod **ephemeral**:

- 1 replica + tanpa PVC: file hilang setiap pod restart, dan admin akan melihat
  gambar rusak/404.
- ≥2 replica tanpa shared storage: file hanya ada di pod yang menerima upload,
  pod lain tidak bisa menyajikannya.

Pilihan yang benar:

1. **PVC `ReadWriteMany`** (NFS/CephFS/EFS) di-mount ke `/app/storage/app/public`.
2. **S3/MinIO**: set `FILESYSTEM_DISK=s3` dan lengkapi `AWS_*`. URL bukti di
   panel admin sudah otomatis memakai `Storage::disk(...)->url()` saat disk bukan
   `local`, jadi tidak perlu mengubah view. Pastikan bucket bisa diakses publik
   atau memakai signed URL.

Contoh PVC + mount:

```yaml
apiVersion: v1
kind: PersistentVolumeClaim
metadata:
  name: bkk-uploads
spec:
  accessModes: ["ReadWriteMany"]
  resources:
    requests:
      storage: 5Gi
---
# di container app
volumeMounts:
  - name: uploads
    mountPath: /app/storage/app/public
volumes:
  - name: uploads
    persistentVolumeClaim:
      claimName: bkk-uploads
```

## 4. Migrasi database

`entrypoint.sh` menjalankan `php artisan migrate --force` saat start. Dengan
beberapa replica, dua pod bisa migrasi bersamaan. Yang aman:

1. Buat Job sekali jalan untuk migrasi.
2. Set `RUN_MIGRATIONS=false` pada Deployment aplikasi.

```yaml
apiVersion: batch/v1
kind: Job
metadata:
  name: bkk-migrate
spec:
  backoffLimit: 3
  template:
    spec:
      restartPolicy: OnFailure
      containers:
        - name: migrate
          image: nikkoadr/bkk:latest
          command: ["php", "artisan", "migrate", "--force"]
          envFrom:
            - secretRef: { name: bkk-env }
```

## 5. Probe & scaling

- Liveness/readiness: `GET /up` (route bawaan Laravel, mengembalikan 200).
- Session dan cache memakai database, jadi aman untuk banyak replica.
- Jangan set `readOnlyRootFilesystem: true` tanpa `emptyDir` untuk:
  `storage/framework`, `storage/logs`, `bootstrap/cache`, `storage/app/public`.

Contoh probe:

```yaml
startupProbe:
  httpGet: { path: /up, port: 8000 }
  failureThreshold: 30
  periodSeconds: 2
readinessProbe:
  httpGet: { path: /up, port: 8000 }
  periodSeconds: 10
livenessProbe:
  httpGet: { path: /up, port: 8000 }
  periodSeconds: 20
```

### Izin filesystem

Image saat ini menjalankan proses sebagai **root**, sehingga penulisan ke
`storage/` dan pembuatan symlink selalu berhasil. Jika Anda menerapkan
`runAsNonRoot`, sesuaikan kepemilikan direktori dan gunakan `fsGroup`:

```yaml
securityContext:
  runAsUser: 33        # www-data
  runAsGroup: 33
  fsGroup: 33          # PVC/emptyDir otomatis bisa ditulis grup www-data
```

Yang harus bisa ditulis: `storage/`, `bootstrap/cache/`, dan `public/`
(untuk symlink `public/storage`). Untuk `emptyDir`:

```yaml
volumes:
  - name: framework
    emptyDir: {}
  - name: views
    emptyDir: {}
  - name: cache
    emptyDir: {}
volumeMounts:
  - { name: framework, mountPath: /app/storage/framework }
  - { name: views, mountPath: /app/storage/framework/views }
  - { name: cache, mountPath: /app/bootstrap/cache }
```

Jangan set `readOnlyRootFilesystem: true` tanpa `emptyDir` di atas.

## 6. Ingress, IP client, dan rate limit

Semua route publik memakai `throttle` per IP. Di balik ingress, tanpa
`trustProxies`, Laravel melihat IP pod ingress, sehingga **semua pengguna berbagi
satu kuota** dan bisa kena 429 bersamaan. `bootstrap/app.php` sudah memanggil
`$middleware->trustProxies(at: '*')`.

Pastikan ingress meneruskan header:

```yaml
nginx.ingress.kubernetes.io/use-forwarded-headers: "true"
```

Jika pod tidak dapat diakses langsung, `*` aman. Jika bisa, ganti `*` dengan CIDR
ingress.

## 7. Midtrans

- Callback URL di dashboard Midtrans: `https://<domain>/api/midtrans-callback`
  (route ada di `routes/api.php`, bebas CSRF).
- `MIDTRANS_SERVER_KEY` wajib diisi. Signature callback sekarang **ditolak**
  bila server key kosong.

## 8. Setelah deploy

```bash
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Entrypoint sudah melakukan ini otomatis, tetapi jalankan manual jika mengubah
`.env`/config pada pod yang sedang berjalan.

## 9. Tabel error umum

| Gejala | Penyebab | Solusi |
|---|---|---|
| 419 Page Expired saat submit | Sesi/CSRF hilang, cookie tidak terbawa | Cek `APP_KEY`, `SESSION_DRIVER=database`, `SESSION_DOMAIN`, TLS/`SESSION_SECURE_COOKIE`. |
| 429 Too Many Requests | IP client terbaca IP ingress | Aktifkan `trustProxies` + `use-forwarded-headers`. |
| Gambar bukti 404 setelah restart | File di filesystem pod | Pasang PVC RWX atau pindah ke S3. |
| Bukti 404 hanya di sebagian request | >1 replica tanpa shared storage | PVC RWX / S3, atau 1 replica. |
| 500 setelah deploy | Cache/config lama atau migrasi gagal | `php artisan optimize:clear`, cek log, jalankan migrasi via Job. |
| Error validasi bahasa Inggris | `APP_LOCALE` bukan `id` | Set `APP_LOCALE=id` (file `lang/id` sudah tersedia). |
| Callback Midtrans 403 | Server key kosong/salah | Isi `MIDTRANS_SERVER_KEY`. |
| Pod crash-loop `APP_KEY kosong` | Secret belum terpasang | Isi `APP_KEY` (entrypoint sengaja berhenti agar tidak 500 acak). |
| 413 File Terlalu Besar | Upload melebihi `post_max_size` | Sudah ada halaman 413; batasi file 2 MB di form. |
| 429 saat ramai | Kuota throttle per IP | Sudah ada halaman 429; pastikan IP client asli terdeteksi. |
| Semua POST 500 `No application encryption key` | `APP_KEY` kosong | Set `APP_KEY` lalu restart pod. |
| Redirect ke `http://` | Skema tidak terdeteksi | `trustProxies` + `APP_URL=https://...`. |
