@extends('layouts.app')

@section('title', 'Pengaturan Absensi')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Pengaturan Absensi</h3>
                    </div>
                    <form action="{{ route('admin.settings.absensi.update') }}" method="POST">
                        @csrf
                        <div class="card-body">
                            <div class="form-group">
                                <label for="absensi_start_time">Waktu Mulai Absensi</label>
                                <input type="text" name="absensi_start_time" id="absensi_start_time"
                                    class="form-control form-control-xl flatpickr-time @error('absensi_start_time') is-invalid @enderror"
                                    value="{{ old('absensi_start_time', $settings['absensi_start_time'] ?? '') }}">
                                @error('absensi_start_time')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="absensi_end_time">Waktu Selesai Absensi</label>
                                <input type="text" name="absensi_end_time" id="absensi_end_time"
                                    class="form-control form-control-xl flatpickr-time @error('absensi_end_time') is-invalid @enderror"
                                    value="{{ old('absensi_end_time', $settings['absensi_end_time'] ?? '') }}">
                                @error('absensi_end_time')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">Simpan Pengaturan Absensi</button>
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
