@php
    $judul = $judul ?? 'Formulir Pendaftaran Tidak Bisa Dibuka Langsung';
    $pesan = $pesan ?? 'Halaman formulir pendaftaran hanya bisa dibuka dengan memilih lowongan (PT) lalu menekan tombol Daftar di halaman utama.';
    $catatan = $catatan ?? 'Pesan ini muncul jika alamat halaman diketik langsung, di-refresh, atau dibuka dari riwayat browser. Itu bukan tanda data Anda rusak.';
    $langkah = $langkah ?? [
        'Kembali ke daftar loker.',
        'Pilih PT / lowongan yang ingin dilamar.',
        'Klik tombol Daftar pada kartu lowongan tersebut.',
    ];
    $utamaLabel = $utamaLabel ?? 'Kembali ke Daftar Loker';
    $utamaUrl = $utamaUrl ?? url('/').'#loker';
    $keduaLabel = $keduaLabel ?? 'Cek Kode Pendaftaran';
    $keduaUrl = $keduaUrl ?? url('/').'#cari';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="robots" content="noindex" />
  <title>{{ $judul }} - BKK SMK Muhammadiyah Kandanghaur</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/dist/img/logoKotak_kecil.png') }}" />
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet" />
  <style>
    * { font-family: 'Inter', sans-serif; }
    body { background: #f0f8ff; }
    .btn-primary-custom { background: #0b6bcb; transition: all 0.2s; }
    .btn-primary-custom:hover { background: #1a7fdf; transform: scale(1.02); }
    .sky-shadow { box-shadow: 0 6px 24px rgba(11, 107, 203, 0.08); }
  </style>
</head>
<body>
  <div class="min-h-screen flex flex-col">
    <nav class="bg-white/80 backdrop-blur border-b border-[#dcebfa] shadow-sm">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center h-16 md:h-20">
          <a href="{{ url('/') }}" class="flex items-center gap-2 flex-shrink-0">
            <img src="{{ asset('assets/dist/img/logobkk.png') }}" alt="BKK Logo" class="h-12 w-auto object-contain" />
            <span class="text-[#0a4b8a] font-bold text-base sm:text-lg">BKK SMK</span>
          </a>
        </div>
      </div>
    </nav>

    <main class="flex-1 w-full max-w-2xl mx-auto px-4 sm:px-6 py-10 md:py-16">
      <div class="bg-white rounded-3xl border border-[#dcebfa] sky-shadow overflow-hidden">
        <div class="bg-gradient-to-r from-[#0a4b8a] to-[#2b8cdf] px-6 py-6 text-center">
          <div class="mx-auto w-14 h-14 rounded-full bg-white/15 flex items-center justify-center mb-3">
            <i class="fas fa-triangle-exclamation text-white text-2xl"></i>
          </div>
          <h1 class="text-white text-lg sm:text-xl font-bold leading-snug">{{ $judul }}</h1>
        </div>

        <div class="px-6 sm:px-8 py-7 text-[#1f5b8a]">
          <p class="text-sm sm:text-base leading-relaxed">{{ $pesan }}</p>

          @if (! empty($catatan))
            <p class="text-sm sm:text-base leading-relaxed mt-3">{{ $catatan }}</p>
          @endif

          @if (! empty($langkah))
            <div class="mt-6 bg-[#f5faff] border border-[#dcebfa] rounded-2xl p-4">
              <p class="text-xs font-bold uppercase tracking-wide text-[#0a4b8a] mb-2">Langkah yang benar</p>
              <ol class="list-decimal list-inside space-y-1.5 text-sm">
                @foreach ($langkah as $item)
                  <li>{{ $item }}</li>
                @endforeach
              </ol>
            </div>
          @endif

          <div class="mt-7 flex flex-col sm:flex-row gap-3">
            <a href="{{ $utamaUrl }}"
               class="btn-primary-custom text-white px-5 py-3 rounded-full text-sm font-semibold text-center shadow-md shadow-[#0b6bcb]/15 flex items-center justify-center gap-2">
              <i class="fas fa-arrow-left"></i> {{ $utamaLabel }}
            </a>
            <a href="{{ $keduaUrl }}"
               class="bg-white text-[#0b6bcb] border border-[#b9d9f7] px-5 py-3 rounded-full text-sm font-semibold text-center hover:bg-[#eaf4ff] transition flex items-center justify-center gap-2">
              <i class="fas fa-search"></i> {{ $keduaLabel }}
            </a>
          </div>
        </div>
      </div>
    </main>

    <footer class="bg-white/80 border-t border-[#dcebfa] py-4 text-center text-xs text-[#1a3f6a]">
      &copy; {{ date('Y') }} <a href="https://bkk.smkmuhkandanghaur.sch.id" class="font-semibold text-[#0b6bcb] hover:underline">BKK SMK Muhammadiyah Kandanghaur</a>
    </footer>
  </div>
</body>
</html>
