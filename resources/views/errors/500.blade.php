@extends('errors.layout')

@section('kode', '500')
@section('ikon', 'fa-server')
@section('judul', 'Terjadi Gangguan pada Server')

@section('pesan', 'Maaf, sistem sedang mengalami gangguan. Data yang sudah terkirim tidak hilang, tetapi silakan coba lagi beberapa saat lagi.')

@section('saran')
    <p>Jika masalah berulang, hubungi admin BKK dan sertakan waktu kejadian agar bisa diperiksa.</p>
@endsection
