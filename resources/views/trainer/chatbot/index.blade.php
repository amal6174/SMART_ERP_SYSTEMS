@extends('layouts.trainer')
@section('title', 'AI Assistant')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">
                <i class="bi bi-robot me-2 text-primary"></i>AI Assistant
            </h3>
            <p class="text-muted">Ask anything about your batches, students, and attendance</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('trainer.chatbot.history') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-clock-history me-1"></i> History
            </a>
            <form action="{{ route('trainer.chatbot.clear') }}" method="POST"
                  onsubmit="return confirm('Clear all chat history?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-trash me-1"></i> Clear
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

    {{-- Chat Window --}}
    <div class="card shadow-sm border-0" style="height: calc(100vh - 260px); min-height: 500px; display:flex; flex-direction:column;">

        <div class="card-header bg-white border-bottom d-flex align-items-center gap-2">
            <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center"
                 style="width:38px;height:38px;">
                <i class="bi bi-robot text-white fs-5"></i>
            </div>
            <div>
                <div class="fw-semibold">Smart ERP Assistant</div>
                <small class="text-success"><i class="bi bi-circle-fill" style="font-size:8px;"></i> Online — Trainer Mode</small>
            </div>
        </div>

        {{-- Messages --}}
        <div class="card-body overflow-auto d-flex flex-column gap-3 p-4"
             id="chatMessages" style="flex:1;">

            {{-- Welcome --}}
            <div class="d-flex gap-2 align-items-start">
                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:34px;height:34px;">
                    <i class="bi bi-robot text-white small"></i>
                </div>
                <div class="p-3 rounded-3 bg-light" style="max-width:75%;">
                    <p class="mb-1">Hello <strong>{{ Auth::user()->name }}</strong>! I'm your <strong>Smart ERP Assistant</strong>. 👋</p>
                    <p class="mb-1">I can help you with:</p>
                    <ul class="mb-0 ps-3">
                        <li>Your batch and student queries</li>
                        <li>Attendance insights</li>
                        <li>Teaching tips and ERP guidance</li>
                    </ul>
                </div>
            </div>

            {{-- Previous history --}}
            @foreach($chats as $chat)
                <div class="d-flex gap-2 justify-content-end">
                    <div class="p-3 rounded-3 text-white" style="max-width:75%; background:#0f4c75;">
                        {{ $chat->questions }}
                    </div>
                    <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:34px;height:34px;">
                        <i class="bi bi-person-fill text-white small"></i>
                    </div>
                </div>
                <div class="d-flex gap-2 align-items-start">
                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:34px;height:34px;">
                        <i class="bi bi-robot text-white small"></i>
                    </div>
                    <div class="p-3 rounded-3 bg-light chat-reply" style="max-width:75%;">
                        {!! nl2br(e($chat->generated_sql)) !!}
                    </div>
                </div>
            @endforeach

        </div>

        {{-- Input --}}
        <div class="card-footer bg-white border-top p-3">
            <form id="chatForm" class="d-flex gap-2">
                @csrf
                <input type="text"
                       id="messageInput"
                       class="form-control"
                       placeholder="Ask about your batches, students, attendance..."
                       autocomplete="off"
                       maxlength="1000"
                       required>
                <button type="submit" class="btn btn-primary px-4" id="sendBtn">
                    <i class="bi bi-send-fill"></i>
                </button>
            </form>
            <div class="mt-2 d-flex flex-wrap gap-2">
                <button class="btn btn-outline-secondary btn-sm suggestion-chip">How many students are in my batches?</button>
                <button class="btn btn-outline-secondary btn-sm suggestion-chip">Show attendance summary this month</button>
                <button class="btn btn-outline-secondary btn-sm suggestion-chip">How to mark attendance?</button>
                <button class="btn btn-outline-secondary btn-sm suggestion-chip">List my active batches</button>
            </div>
        </div>

    </div>

</div>

<style>
    #chatMessages { scroll-behavior: smooth; }
    .chat-reply { white-space: pre-wrap; line-height: 1.6; }
    .suggestion-chip { font-size: 12px; border-radius: 20px; }
    .typing-indicator span {
        display: inline-block; width: 8px; height: 8px;
        background: #94a3b8; border-radius: 50%; margin: 0 2px;
        animation: bounce 1.2s infinite;
    }
    .typing-indicator span:nth-child(2) { animation-delay: .2s; }
    .typing-indicator span:nth-child(3) { animation-delay: .4s; }
    @keyframes bounce {
        0%, 60%, 100% { transform: translateY(0); }
        30% { transform: translateY(-6px); }
    }
</style>

<script>
    const chatMessages = document.getElementById('chatMessages');
    const chatForm     = document.getElementById('chatForm');
    const msgInput     = document.getElementById('messageInput');
    const sendBtn      = document.getElementById('sendBtn');
    const csrf         = '{{ csrf_token() }}';

    chatMessages.scrollTop = chatMessages.scrollHeight;

    document.querySelectorAll('.suggestion-chip').forEach(btn => {
        btn.addEventListener('click', () => {
            msgInput.value = btn.textContent.trim();
            msgInput.focus();
        });
    });

    function addMessage(text, role) {
        const wrap   = document.createElement('div');
        wrap.className = 'd-flex gap-2 align-items-start' + (role === 'user' ? ' justify-content-end' : '');

        const avatar = document.createElement('div');
        avatar.className = 'rounded-circle d-flex align-items-center justify-content-center flex-shrink-0';
        avatar.style.cssText = 'width:34px;height:34px;';

        const bubble = document.createElement('div');
        bubble.className = 'p-3 rounded-3';
        bubble.style.maxWidth = '75%';

        if (role === 'user') {
            avatar.classList.add('bg-secondary');
            avatar.innerHTML = '<i class="bi bi-person-fill text-white small"></i>';
            bubble.style.background = '#0f4c75';
            bubble.classList.add('text-white');
            bubble.textContent = text;
            wrap.appendChild(bubble);
            wrap.appendChild(avatar);
        } else {
            avatar.classList.add('bg-primary');
            avatar.innerHTML = '<i class="bi bi-robot text-white small"></i>';
            bubble.classList.add('bg-light', 'chat-reply');
            bubble.innerHTML = text.replace(/\n/g, '<br>');
            wrap.appendChild(avatar);
            wrap.appendChild(bubble);
        }

        chatMessages.appendChild(wrap);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    function addTyping() {
        const wrap   = document.createElement('div');
        wrap.id = 'typingIndicator';
        wrap.className = 'd-flex gap-2 align-items-start';
        const avatar = document.createElement('div');
        avatar.className = 'rounded-circle bg-primary d-flex align-items-center justify-content-center flex-shrink-0';
        avatar.style.cssText = 'width:34px;height:34px;';
        avatar.innerHTML = '<i class="bi bi-robot text-white small"></i>';
        const bubble = document.createElement('div');
        bubble.className = 'p-3 rounded-3 bg-light typing-indicator';
        bubble.innerHTML = '<span></span><span></span><span></span>';
        wrap.appendChild(avatar); wrap.appendChild(bubble);
        chatMessages.appendChild(wrap);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    function removeTyping() {
        document.getElementById('typingIndicator')?.remove();
    }

    chatForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const msg = msgInput.value.trim();
        if (!msg) return;

        addMessage(msg, 'user');
        msgInput.value = '';
        sendBtn.disabled = true;
        msgInput.disabled = true;
        addTyping();

        try {
            const res  = await fetch('{{ route("trainer.chatbot.send") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ message: msg }),
            });
            removeTyping();
            const data = await res.json();
            addMessage(data.success ? data.reply : ('⚠️ ' + (data.message || 'Something went wrong.')), 'bot');
        } catch {
            removeTyping();
            addMessage('⚠️ Network error. Please try again.', 'bot');
        } finally {
            sendBtn.disabled = false;
            msgInput.disabled = false;
            msgInput.focus();
        }
    });
</script>

@endsection
