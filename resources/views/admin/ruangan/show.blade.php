@extends('layouts.app')

@section('title', 'Detail Ruangan')

@section('content-header')
<div class="row mb-2">
    <div class="col-sm-6">
        <h1 class="m-0">Detail Ruangan</h1>
    </div>
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.ruangan.index') }}">Ruangan</a></li>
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
                    <i class="fas fa-door-open mr-2"></i> Informasi Ruangan
                </h3>
                <div class="card-tools">
                    <a href="{{ route('admin.ruangan.index') }}" class="btn btn-sm btn-default" title="Kembali">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-unbordered mb-3">
                    <li class="list-group-item">
                        <b>Nama Bidang</b>
                        <span class="float-right">{{ $ruangan->bidang }}</span>
                    </li>
                    <li class="list-group-item">
                        <b>Tempat / Lokasi</b>
                        <span class="float-right">{{ $ruangan->tempat }}</span>
                    </li>
                    <li class="list-group-item">
                        <b>Kapasitas Maksimal</b>
                        <span class="float-right">{{ $ruangan->maksimal }} orang</span>
                    </li>
                    <li class="list-group-item">
                        <b>Dibuat</b>
                        <span class="float-right">{{ $ruangan->created_at ? $ruangan->created_at->format('d M Y H:i') : '-' }}</span>
                    </li>
                    <li class="list-group-item">
                        <b>Terakhir Diperbarui</b>
                        <span class="float-right">{{ $ruangan->updated_at ? $ruangan->updated_at->format('d M Y H:i') : '-' }}</span>
                    </li>
                </ul>
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.ruangan.edit', $ruangan->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit Ruangan
                </a>
                <form action="{{ route('admin.ruangan.destroy', $ruangan->id) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Yakin ingin menghapus ruangan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash-alt"></i> Hapus
                    </button>
                </form>
                <a href="{{ route('admin.ruangan.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
