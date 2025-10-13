@extends('layouts.app')

@section('title', 'Pengaturan Izin / Cuti')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Pengaturan Izin / Cuti</h3>
                    </div>
                    <form action="{{ route('admin.settings.izin-cuti.update') }}" method="POST">
                        @csrf
                        <div class="card-body">
                            <div class="form-group">
                                <label for="izin_cuti_deadline">Batas Waktu Pengajuan Izin/Cuti</label>
                                <input type="text" name="izin_cuti_deadline" id="izin_cuti_deadline"
                                    class="form-control form-control-xl flatpickr-time @error('izin_cuti_deadline') is-invalid @enderror"
                                    value="{{ old('izin_cuti_deadline', $settings['izin_cuti_deadline'] ?? '') }}">
                                @error('izin_cuti_deadline')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">Simpan Pengaturan Izin / Cuti</button>
                            <a href="{{ route('admin.settings.index') }}" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            flatpickr(".flatpickr-time", {
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i",
                time_24hr: true,
                minuteIncrement: 30,
            });
        });
    </script>
@endpush
