@extends('layouts.trainer')
@section('title', 'Chat History')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Chat History</h3>
            <p class="text-muted">Your past conversations with the AI assistant</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('trainer.chatbot.index') }}" class="btn btn-primary">
                <i class="bi bi-robot me-1"></i> Open Chat
            </a>
            <form action="{{ route('trainer.chatbot.clear') }}" method="POST"
                  onsubmit="return confirm('Clear all chat history?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-outline-danger">
                    <i class="bi bi-trash me-1"></i> Clear All
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Your Question</th>
                        <th>AI Response</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($chats as $chat)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td style="max-width:280px;">
                                <div class="text-truncate fw-semibold" title="{{ $chat->questions }}">
                                    {{ $chat->questions }}
                                </div>
                            </td>
                            <td style="max-width:400px;">
                                <div class="text-truncate text-muted" title="{{ $chat->generated_sql }}">
                                    {{ Str::limit($chat->generated_sql, 120) }}
                                </div>
                            </td>
                            <td class="text-nowrap">
                                <small class="text-muted">{{ $chat->created_at->format('d M Y, h:i A') }}</small>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-5">
                                <i class="bi bi-chat-square-dots fs-2 d-block mb-2"></i>
                                No chat history yet.
                                <a href="{{ route('trainer.chatbot.index') }}">Start a conversation</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="d-flex justify-content-end mt-3">
                {{ $chats->links() }}
            </div>
        </div>
    </div>

</div>

@endsection
