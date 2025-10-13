@extends('layouts.app')

@section('title', 'Pesan Anda')

@section('content-header')
<div class="row mb-2">
    <div class="col-sm-6">
        <h1 class="m-0">Pesan Anda</h1>
    </div>
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('peserta.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Pesan</li>
        </ol>
    </div>
</div>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Percakapan</h3>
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

                @forelse ($messages->groupBy(function($message) {
                    return $message->sender_type === 'App\\Models\\Peserta' ? $message->receiver_id . '-' . $message->receiver_type : $message->sender_id . '-' . $message->sender_type;
                }) as $conversationKey => $conversationMessages)
                    @php
                        $latestMessage = $conversationMessages->sortByDesc('created_at')->first();
                        $interlocutor = null;
                        $interlocutorType = null;

                        if ($latestMessage->sender_type === 'App\\Models\\Peserta') {
                            $interlocutor = $latestMessage->receiver;
                            $interlocutorType = $latestMessage->receiver_type === 'App\\Models\\PembimbingInstansi' ? 'instansi' : 'kominfo';
                        } else {
                            $interlocutor = $latestMessage->sender;
                            $interlocutorType = $latestMessage->sender_type === 'App\\Models\\PembimbingInstansi' ? 'instansi' : 'kominfo';
                        }
                    @endphp
                    <a href="{{ route('peserta.messages.conversation', ['pembimbingId' => $interlocutor->id, 'pembimbingType' => $interlocutorType]) }}" class="card mb-2 text-decoration-none text-dark">
                        <div class="card-body">
                            <h5 class="card-title">
                                Percakapan dengan <strong>{{ $interlocutor->user->name ?? $interlocutor->nama }}</strong>
                            </h5>
                            <p class="card-text text-muted">{{ Str::limit($latestMessage->message, 100) }}</p>
                            <small class="float-right text-muted">{{ $latestMessage->created_at->diffForHumans() }}</small>
                        </div>
                    </a>
                @empty
                    <p class="text-center text-muted">Belum ada percakapan.</p>
                @endforelse

                <div class="mt-3">
                    {{ $messages->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection