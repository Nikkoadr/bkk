@extends('errors.layout')

@section('kode', '405')
@section('ikon', 'fa-triangle-exclamation')
@section('judul', 'Metode Tidak Diizinkan')

@section('pesan', 'Halaman ini tidak bisa dibuka dengan cara tersebut. Biasanya karena alamat diketik langsung, di-refresh, atau dibuka dari riwayat browser.')

@section('saran')
    <p class="font-semibold text-[#0a4b8a] mb-1">Langkah yang benar:</p>
    <ol class="list-decimal list-inside space-y-1">
        <li>Kembali ke beranda.</li>
        <li>Pilih PT / lowongan, lalu klik tombol <strong>Daftar</strong>.</li>
        <li>Atau isi kode pendaftaran pada kolom pencarian.</li>
    </ol>
@endsection
