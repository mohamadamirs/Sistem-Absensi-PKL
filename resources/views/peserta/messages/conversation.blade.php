@extends('layouts.app')

@section('title', 'Percakapan dengan ' . ($pembimbingModel->user->name ?? $pembimbingModel->nama))

@section('content-header')
<div class="row mb-2">
    <div class="col-sm-6">
        <h1 class="m-0">Percakapan dengan {{ $pembimbingModel->user->name ?? $pembimbingModel->nama }}</h1>
    </div>
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('peserta.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('peserta.messages.index') }}">Pesan</a></li>
            <li class="breadcrumb-item active">Percakapan</li>
        </ol>
    </div>
</div>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Riwayat Percakapan</h3>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="message-container" style="max-height: 400px; overflow-y: auto; display: flex; flex-direction: column-reverse;">
                    @forelse ($messages as $message)
                        <div class="card mb-2 @if($message->sender_type === get_class($peserta)) bg-info @else bg-secondary @endif text-white">
                            <div class="card-body p-2">
                                <small class="float-right">{{ $message->created_at->diffForHumans() }}</small>
                                <strong>
                                    @if($message->sender_type === get_class($peserta))
                                        Anda
                                    @else
                                        {{ $pembimbingModel->user->name ?? $pembimbingModel->nama }}
                                    @endif
                                </strong>
                                <p class="mb-0">{{ $message->message }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-muted">Belum ada pesan dalam percakapan ini.</p>
                    @endforelse
                </div>

                <div class="mt-3">
                    {{ $messages->links('pagination::bootstrap-4') }}
                </div>
            </div>
            <div class="card-footer">
                <form action="{{ route('peserta.messages.send', ['pembimbingId' => $pembimbingModel->id, 'pembimbingType' => $pembimbingModel->getTable() === 'pembimbing_instansi' ? 'instansi' : 'kominfo']) }}" method="POST">
                    @csrf
                    <div class="input-group">
                        <textarea name="message" class="form-control" placeholder="Ketik balasan..." rows="1" required>{{ old('message') }}</textarea>
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-primary">Balas</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection