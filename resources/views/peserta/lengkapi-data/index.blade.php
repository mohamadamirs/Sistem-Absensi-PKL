@extends('layouts.app')

@section('title', 'Lengkapi Data Diri')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-10">

                {{-- Tampilkan pesan sesuai status peserta --}}
                @if ($peserta->status == 'registrasi')
                    <div class="alert alert-info text-center">
                        <h4 class="alert-heading">Selamat Datang, {{ Auth::user()->name }}!</h4>
                        <p>Akun Anda telah berhasil dibuat. Sebelum melanjutkan, harap lengkapi data diri Anda di bawah ini
                            dan unggah surat permohonan resmi dari sekolah/kampus Anda untuk proses verifikasi.</p>
                    </div>
                @elseif($peserta->status == 'menunggu_persetujuan')
                    <div class="alert alert-warning text-center">
                        <h4 class="alert-heading">Pengajuan Terkirim!</h4>
                        <p>Terima kasih telah melengkapi data. Permohonan Anda sedang dalam proses verifikasi oleh admin.
                            Anda akan mendapatkan notifikasi jika status permohonan Anda berubah. Anda belum dapat mengakses
                            fitur lain saat ini.</p>
                    </div>
                @elseif($peserta->status == 'ditolak')
                    <div class="alert alert-danger text-center">
                        <h4 class="alert-heading">Permohonan Ditolak</h4>
                        <p>Mohon maaf, permohonan Anda sebelumnya telah ditolak. Silakan periksa kembali data atau surat
                            permohonan Anda dan ajukan kembali jika diperlukan.</p>
                    </div>
                @endif


                {{-- Tampilkan form hanya jika statusnya BUKAN 'menunggu_persetujuan' --}}
                @if ($peserta->status != 'menunggu_persetujuan')
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Form Kelengkapan Data & Pengajuan Permohonan</h3>
                        </div>
                        <form action="{{ route('peserta.lengkapi-data.store') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="nama">Nama Lengkap</label>
                                            <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                                id="nama" name="nama"
                                                value="{{ old('nama') && old('nama') != 'belum diisi' ? old('nama') : ($peserta->nama == 'belum diisi' ? '' : $peserta->nama) }}"
                                                placeholder="Masukkan Nama Lengkap" required>
                                            @error('nama')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="nisn">NISN / NIM</label>
                                            <input type="text" class="form-control @error('nisn') is-invalid @enderror"
                                                id="nisn" name="nisn"
                                                value="{{ old('nisn') && old('nisn') != 'belum diisi' ? old('nisn') : ($peserta->nisn == 'belum diisi' ? '' : $peserta->nisn) }}"
                                                placeholder="Masukkan NISN / NIM" required>
                                            @error('nisn')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="asal_sekolah">Asal Sekolah / Kampus</label>
                                            <input type="text"
                                                class="form-control @error('asal_sekolah') is-invalid @enderror"
                                                id="asal_sekolah" name="asal_sekolah"
                                                value="{{ old('asal_sekolah') && old('asal_sekolah') != 'belum diisi' ? old('asal_sekolah') : ($peserta->asal_sekolah == 'belum diisi' ? '' : $peserta->asal_sekolah) }}"
                                                placeholder="Masukkan Asal Sekolah / Kampus" required>
                                            @error('asal_sekolah')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="kelas">Kelas</label>
                                            <input type="text" class="form-control @error('kelas') is-invalid @enderror"
                                                id="kelas" name="kelas"
                                                value="{{ old('kelas') && old('kelas') != 'belum diisi' ? old('kelas') : ($peserta->kelas == 'belum diisi' ? '' : $peserta->kelas) }}"
                                                placeholder="Contoh: XII" required>
                                            @error('kelas')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="jurusan">Jurusan</label>
                                            <input type="text"
                                                class="form-control @error('jurusan') is-invalid @enderror" id="jurusan"
                                                name="jurusan"
                                                value="{{ old('jurusan') && old('jurusan') != 'belum diisi' ? old('jurusan') : ($peserta->jurusan == 'belum diisi' ? '' : $peserta->jurusan) }}"
                                                placeholder="Contoh: RPL" required>
                                            @error('jurusan')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="lahir">Tanggal Lahir</label>
                                            <input type="date" class="form-control @error('lahir') is-invalid @enderror"
                                                id="lahir" name="lahir"
                                                value="{{ old('lahir') && old('lahir') != '0000-00-00' ? old('lahir') : ($peserta->lahir == '0000-00-00' ? '' : $peserta->lahir) }}"
                                                required>
                                            @error('lahir')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="telepon">No. Telepon Aktif</label>
                                            <input type="tel"
                                                class="form-control @error('telepon') is-invalid @enderror" id="telepon"
                                                name="telepon"
                                                value="{{ old('telepon') && old('telepon') != 'belum diisi' ? old('telepon') : ($peserta->telepon == 'belum diisi' ? '' : $peserta->telepon) }}"
                                                placeholder="Contoh: 081234567890" required>
                                            @error('telepon')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="alamat">Alamat Lengkap</label>
                                    <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" rows="3"
                                        placeholder="Masukkan Alamat Lengkap" required>{{ old('alamat') && old('alamat') != 'belum diisi' ? old('alamat') : ($peserta->alamat == 'belum diisi' ? '' : $peserta->alamat) }}</textarea>
                                    @error('alamat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <hr>
                                <h5 class="mt-4 mb-3">Detail Periode Magang & Surat Permohonan</h5>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="mulai_magang">Tanggal Mulai Magang</label>
                                            <input type="date"
                                                class="form-control @error('mulai_magang') is-invalid @enderror"
                                                id="mulai_magang" name="mulai_magang"
                                                value="{{ old('mulai_magang') && old('mulai_magang') != '0000-00-00' ? old('mulai_magang') : ($peserta->mulai_magang == '0000-00-00' ? '' : $peserta->mulai_magang) }}"
                                                required>
                                            @error('mulai_magang')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="selesai_magang">Tanggal Selesai Magang</label>
                                            <input type="date"
                                                class="form-control @error('selesai_magang') is-invalid @enderror"
                                                id="selesai_magang" name="selesai_magang"
                                                value="{{ old('selesai_magang') && old('selesai_magang') != '0000-00-00' ? old('selesai_magang') : ($peserta->selesai_magang == '0000-00-00' ? '' : $peserta->selesai_magang) }}"
                                                required>
                                            @error('selesai_magang')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="file_surat">Unggah Surat Permohonan (PDF, maks 2MB)</label>
                                    <input type="file"
                                        class="form-control-file @error('file_surat') is-invalid @enderror"
                                        id="file_surat" name="file_surat" required accept=".pdf">
                                    @error('file_surat')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox"
                                            class="form-check-input @error('agree_terms') is-invalid @enderror"
                                            id="agree_terms" name="agree_terms" value="1"
                                            {{ old('agree_terms') ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="agree_terms">Saya menyetujui <a
                                                href="#" data-toggle="modal" data-target="#termsModal">syarat dan
                                                ketentuan</a> yang berlaku.</label>
                                        @error('agree_terms')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary btn-lg btn-block" id="submitButton">Ajukan
                                    Permohonan Sekarang</button>
                            </div>
                        </form>

                        <!-- Modal Syarat dan Ketentuan -->
                        <div class="modal fade" id="termsModal" tabindex="-1" role="dialog"
                            aria-labelledby="termsModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="termsModalLabel">Aturan Peserta PKL/Magang di Dinas
                                            Komunikasi, Informatika Dan Statistik Kabupaten Brebes
                                        </h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <h6>I. Persyaratan Umum</h6>
                                        <ul>
                                            <li>Surat Izin: Peserta PKL/Magang harus memiliki surat izin dari sekolah atau universitas yang bersangkutan.</li>
                                            <li>Jadwal: Peserta harus mematuhi jadwal yang telah ditentukan oleh dinas.</li>
                                            <li>Dokumen: Peserta harus melengkapi dokumen yang diperlukan, seperti fotokopi kartu pelajar/mahasiswa, fotokopi KTP, dan lain-lain.</li>
                                        </ul>

                                        <h6>II. Kegiatan Selama PKL/Magang</h6>
                                        <ul>
                                            <li>Pembimbingan: Peserta akan dibimbing oleh staf dinas yang berpengalaman.</li>
                                            <li>Tugas dan Tanggung Jawab: Peserta harus menjalankan tugas dan tanggung jawab yang diberikan oleh pembimbing.</li>
                                            <li>Kerja Sama: Peserta diharapkan dapat bekerja sama dengan staf dinas lainnya.</li>
                                            <li>Laporan: Peserta harus membuat laporan tentang kegiatan PKL/Magang.</li>
                                        </ul>

                                        <h6>III. Aturan Lainnya</h6>
                                        <ul>
                                            <li>Kedisiplinan: Peserta harus datang tepat waktu dan tidak boleh meninggalkan tempat kerja tanpa izin.</li>
                                            <li>Keamanan: Peserta harus menjaga keamanan dan kerahasiaan data dan informasi yang diperoleh selama PKL/Magang.</li>
                                            <li>Pakaian: Peserta harus mengenakan pakaian yang sopan dan rapi.</li>
                                            <li>Etika: Peserta harus mematuhi etika kerja dan berinteraksi dengan staf dinas lainnya.</li>
                                        </ul>

                                        <h6>IV. Sanksi</h6>
                                        <ul>
                                            <li>Peringatan: Peserta yang melanggar aturan dapat diberikan peringatan oleh pembimbing.</li>
                                            <li>Pengakhiran PKL/Magang: Peserta yang melanggar aturan secara serius dapat diakhiri PKL/Magangnya oleh Dinas Komunikasi, Informatika Dan Statistik Kabupaten Brebes.</li>
                                        </ul>

                                        <p>Dengan mematuhi aturan ini, peserta PKL/Magang dapat menjalankan kegiatan PKL/Magang dengan efektif dan efisien, serta memperoleh pengalaman yang berharga.</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const form = document.querySelector('form');
                const agreeTermsCheckbox = document.getElementById('agree_terms');
                const submitButton = document.getElementById('submitButton');

                form.addEventListener('submit', function(event) {
                    if (!agreeTermsCheckbox.checked) {
                        event.preventDefault();
                        alert('Anda harus menyetujui syarat dan ketentuan untuk melanjutkan.');
                        agreeTermsCheckbox.classList.add('is-invalid');
                    } else {
                        agreeTermsCheckbox.classList.remove('is-invalid');
                    }
                });
            });
        </script>
    @endpush
    </div>
    </div>
    </div>
@endsection
