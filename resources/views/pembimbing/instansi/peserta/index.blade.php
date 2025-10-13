@extends('layouts.app')

@section('title', 'Daftar Peserta Bimbingan')

@push('css')
<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.bootstrap4.min.css">
@endpush

@section('content-header')
<div class="row mb-2">
    <div class="col-sm-6"><h1 class="m-0">Peserta Bimbingan</h1></div>
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('pembimbing.instansi.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Peserta Bimbingan</li>
        </ol>
    </div>
</div>
@endsection

@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">Daftar Lengkap Peserta di Bawah Bimbingan Anda</h3></div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="pesertaTable" class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>Nama Peserta</th>
                        <th>NISN / NIM</th>
                        <th>Asal Sekolah / Kampus</th>
                        <th>Status Magang</th>
                        <th style="width:150px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pesertaBimbingan as $peserta)
                    <tr>
                        <td>{{ $peserta->nama }}</td>
                        <td>{{ $peserta->nisn }}</td>
                        <td>{{ $peserta->asal_sekolah }}</td>
                        <td>
                            <span class="badge {{ $peserta->status == 'aktif' ? 'badge-success' : 'badge-secondary' }}">
                                {{ ucfirst($peserta->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('pembimbing.instansi.peserta.show', $peserta->id) }}" class="btn btn-info btn-sm mb-1">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                            <a href="{{ route('pembimbing.instansi.peserta.generateQrCode', $peserta->id) }}" class="btn btn-primary btn-sm mb-1">
                                <i class="fas fa-qrcode"></i> Buat QR
                            </a>
                            <a href="{{ route('pembimbing.instansi.peserta.messages', $peserta->id) }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-envelope"></i> Pesan
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Saat ini Anda belum membimbing peserta manapun.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer clearfix">
        {{-- DataTables akan menangani paginasi, jadi ini bisa dihapus atau dikondisikan --}}
        {{-- {{ $pesertaBimbingan->links() }} --}}
    </div>
</div>

<!-- Modal untuk menampilkan QR Code -->
<div class="modal fade" id="qrCodeModal" tabindex="-1" role="dialog" aria-labelledby="qrCodeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="qrCodeModalLabel">QR Code Absensi untuk <span id="pesertaNamaModal"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <img src="" id="qrCodeImage" alt="QR Code Absensi" style="max-width: 100%;">
                <p class="mt-3 text-muted">QR Code ini berlaku selama 1 menit.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<!-- DataTables  & Plugins -->
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.9/js/responsive.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.bootstrap4.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.colVis.min.js"></script>

<script>
    $(function () {
        $("#pesertaTable").DataTable({
            "responsive": true,
            "lengthChange": false,
            "autoWidth": false,
            "searching": true, // Hanya mengaktifkan pencarian
            "paging": true,    // Mengaktifkan paginasi
            "info": true,      // Menampilkan informasi
            "buttons": []      // Menghapus semua tombol
        });

        @if (session('qrCodeBase64'))
            $('#qrCodeImage').attr('src', "{{ session('qrCodeBase64') }}");
            $('#pesertaNamaModal').text("{{ session('pesertaNama') }}");
            $('#qrCodeModal').modal('show');
        @endif
    });
</script>
@endpush