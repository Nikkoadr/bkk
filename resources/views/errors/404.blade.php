@extends('errors.layout')

@section('kode', '404')
@section('ikon', 'fa-compass')
@section('judul', 'Halaman Tidak Ditemukan')

@section('pesan', 'Alamat halaman yang Anda buka tidak ada atau sudah dipindahkan. Periksa kembali tautannya.')

@section('saran')
    <p class="font-semibold text-[#0a4b8a] mb-1">Yang bisa Anda lakukan:</p>
    <ul class="list-disc list-inside space-y-1">
        <li>Kembali ke beranda untuk melihat daftar lowongan.</li>
        <li>Gunakan kolom pencarian kode pendaftaran untuk membuka status pendaftaran Anda.</li>
    </ul>
@endsection
