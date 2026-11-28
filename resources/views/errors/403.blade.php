@extends('errors.layout')

@section('kode', '403')
@section('ikon', 'fa-lock')
@section('judul', 'Akses Ditolak')

@section('pesan', 'Anda tidak memiliki izin untuk membuka halaman ini.')

@section('saran')
    <p>Jika Anda admin atau operator BKK, pastikan sudah masuk dengan akun yang benar.</p>
@endsection
