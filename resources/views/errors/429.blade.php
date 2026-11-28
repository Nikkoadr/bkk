@extends('errors.layout')

@section('kode', '429')
@section('ikon', 'fa-hourglass-half')
@section('judul', 'Terlalu Banyak Percobaan')

@section('pesan', 'Anda mengirim permintaan terlalu sering dalam waktu singkat. Sistem membatasi jumlah percobaan untuk menjaga layanan tetap stabil.')

@section('saran')
    <p>Tunggu sekitar satu menit, lalu ulangi langkah Anda. Jangan menekan tombol kirim berulang kali.</p>
@endsection
