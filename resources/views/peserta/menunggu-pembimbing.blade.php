@extends('layouts.app')

@section('title', 'Menunggu Penempatan Pembimbing')

@section('content-header')
<div class="row mb-2">
    <div class="col-sm-6"><h1 class="m-0">Menunggu Penempatan Pembimbing</h1></div>
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('peserta.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Menunggu Pembimbing</li>
        </ol>
    </div>
</div>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-info card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-hourglass-half mr-2"></i> Penempatan Pembimbing
                </h3>
            </div>
            <div class="card-body text-center py-5">
                <i class="fas fa-user-clock fa-4x text-info mb-3"></i>
                <h4>Halo, {{ $peserta->nama ?? Auth::user()->name }}!</h4>
                <p class="text-muted mb-4">
                    Akun Anda sudah aktif, namun pembimbing instansi dan/atau pembimbing lapangan belum ditugaskan oleh Admin.
                    Silakan tunggu proses penempatan. Halaman fitur peserta akan terbuka otomatis setelah kedua pembimbing ditugaskan.
                </p>
                <div class="row justify-content-center">
                    <div class="col-md-5">
                        <div class="info-box">
                            <span class="info-box-icon bg-primary"><i class="fas fa-user-tie"></i></span>
                            <div class="info-box-content text-left">
                                <span class="info-box-text">Pembimbing Instansi</span>
                                <span class="info-box-number">
                                    {{ $peserta && $peserta->pembimbingInstansi ? 'Sudah Ditugaskan' : 'Belum Ditugaskan' }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="info-box">
                            <span class="info-box-icon bg-success"><i class="fas fa-user-shield"></i></span>
                            <div class="info-box-content text-left">
                                <span class="info-box-text">Pembimbing Lapangan</span>
                                <span class="info-box-number">
                                    {{ $peserta && $peserta->pembimbingKominfo ? 'Sudah Ditugaskan' : 'Belum Ditugaskan' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer text-center">
                <a href="{{ route('peserta.dashboard') }}" class="btn btn-primary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
