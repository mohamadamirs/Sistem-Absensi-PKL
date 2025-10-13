@extends('layouts.app')

@section('title', 'Pengaturan Website')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Pengaturan</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tbody>
                            <tr onclick="window.location='{{ route('admin.settings.absensi.edit') }}'" style="cursor:pointer;">
                                <td>
                                    <i class="fas fa-clock mr-2"></i> Pengaturan Absensi
                                </td>
                            </tr>
                            <tr onclick="window.location='{{ route('admin.settings.izin-cuti.edit') }}'" style="cursor:pointer;">
                                <td>
                                    <i class="fas fa-calendar-alt mr-2"></i> Pengaturan Izin / Cuti
                                </td>
                            </tr>
                            {{-- Tambahkan kategori pengaturan lain di sini --}}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection