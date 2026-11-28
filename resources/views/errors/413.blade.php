@extends('errors.layout')

@section('kode', '413')
@section('ikon', 'fa-file-circle-exclamation')
@section('judul', 'File Terlalu Besar')

@section('pesan', 'File yang Anda kirim melebihi batas ukuran yang diizinkan server, sehingga datanya tidak terkirim.')

@section('saran')
    <p class="font-semibold text-[#0a4b8a] mb-1">Yang bisa Anda lakukan:</p>
    <ul class="list-disc list-inside space-y-1">
        <li>Unggah bukti pembayaran berukuran maksimal 2 MB.</li>
        <li>Kompres atau kecilkan foto terlebih dahulu bila perlu.</li>
        <li>Ulangi pendaftaran setelah file diperkecil.</li>
    </ul>
@endsection
