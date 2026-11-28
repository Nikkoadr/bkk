@extends('errors.layout')

@section('kode', '503')
@section('ikon', 'fa-screwdriver-wrench')
@section('judul', 'Sedang Dalam Perawatan')

@section('pesan', 'Sistem sedang diperbarui atau dalam perawatan. Silakan kembali lagi beberapa saat lagi.')

@section('saran')
    <p>Pendaftaran dan pembayaran akan tersedia kembali setelah perawatan selesai.</p>
@endsection
