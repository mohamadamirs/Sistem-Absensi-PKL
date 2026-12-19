@extends('layouts.app')

@section('title', 'Detail Kegiatan Harian')

@section('content-header')
<div class="row mb-2">
    <div class="col-sm-6"><h1 class="m-0">Detail Kegiatan Harian</h1></div>
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('peserta.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('peserta.kegiatan.index') }}">Kegiatan Harian</a></li>
            <li class="breadcrumb-item active">Detail</li>
        </ol>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-tasks mr-2"></i> {{ $kegiatan->judul_kegiatan }}
                </h3>
                <div class="card-tools">
                    <a href="{{ route('peserta.kegiatan.index') }}" class="btn btn-sm btn-default" title="Kembali">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-unbordered mb-3">
                    <li class="list-group-item">
                        <b>Tanggal Kegiatan</b>
                        <span class="float-right">{{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('d M Y') }}</span>
                    </li>
                    <li class="list-group-item">
                        <b>Judul Kegiatan</b>
                        <span class="float-right">{{ $kegiatan->judul_kegiatan }}</span>
                    </li>
                    <li class="list-group-item">
                        <b>Dilaporkan Pada</b>
                        <span class="float-right">{{ $kegiatan->created_at ? $kegiatan->created_at->format('d M Y H:i') : '-' }}</span>
                    </li>
                </ul>
                <h5 class="mt-3"><i class="fas fa-align-left mr-1"></i> Deskripsi Kegiatan</h5>
                <p class="text-justify">{{ $kegiatan->deskripsi }}</p>
                @if($kegiatan->foto)
                    <h5 class="mt-3"><i class="fas fa-image mr-1"></i> Foto Dokumentasi</h5>
                    <img src="{{ asset('storage/kegiatan/' . $kegiatan->foto) }}" alt="Foto Kegiatan" class="img-fluid rounded img-thumbnail">
                @endif
            </div>
            <div class="card-footer">
                <a href="{{ route('peserta.kegiatan.edit', $kegiatan->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit Kegiatan
                </a>
                <a href="{{ route('peserta.kegiatan.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
