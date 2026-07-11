@extends('layouts.admin')

@section('title', 'AI Chatbot')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">
                <i class=" me-2 text-primary"></i>Smart ERP Assistant
            </h3>
            <p class="text-muted">Ask anything about students, fees, placements, attendance and more</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('chatbot.history') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-clock-history me-1"></i> History
            </a>
            <form action="{{ route('chatbot.clear') }}" method="POST"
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
    <div class="card shadow border-0" style="height: calc(100vh - 260px); min-height: 500px;">

        <div class="card-header bg-white border-bottom d-flex align-items-center gap-2">
            <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center"
                 style="width:38px;height:38px;">
                <i class="bi bi-robot text-white fs-5"></i>
            </div>
            <div>
                <div class="fw-semibold">Smart ERP Assistant</div>
                <small class="text-success"><i class="bi bi-circle-fill" style="font-size:8px;"></i> Online</small>
            </div>
        </div>

        {{-- Messages Area --}}
        <div class="card-body overflow-auto d-flex flex-column gap-3 p-4"
             id="chatMessages"
             style="flex:1;">

            {{-- Welcome message --}}
            <div class="d-flex gap-2 align-items-start" id="welcomeMsg">
                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:34px;height:34px;">
                    <i class="bi bi-robot text-white small"></i>
                </div>
                <div class="p-3 rounded-3 bg-light" style="max-width:75%;">
                    <p class="mb-1">Hello! I'm your <strong>Smart ERP Assistant</strong> powered by openAI API. </p>
                    <p class="mb-1">I can help you with:</p>
                    <ul class="mb-0 ps-3">
                        <li>Student, fee, attendance & placement queries</li>
                        <li>ERP usage guidance</li>
                        <li>Data summaries and insights</li>
                    </ul>
                </div>
            </div>

            {{-- Load existing chat history --}}
            @foreach($chats as $chat)
                {{-- User message --}}
                <div class="d-flex gap-2 justify-content-end">
                    <div class="p-3 rounded-3 text-white" style="max-width:75%; background:#2563eb;">
                        {{ $chat->questions }}
                    </div>
                    <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:34px;height:34px;">
                        <i class="bi bi-person-fill text-white small"></i>
                    </div>
                </div>
                {{-- AI reply --}}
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

        {{-- Input Area --}}
        <div class="card-footer bg-white border-top p-3">
            <form id="chatForm" class="d-flex gap-2">
                @csrf
                <input type="text"
                       id="messageInput"
                       class="form-control"
                       placeholder="Ask me anything about your ERP data..."
                       autocomplete="off"
                       maxlength="1000"
                       required>
                <button type="submit" class="btn btn-primary px-4" id="sendBtn">
                    <i class="bi bi-send-fill"></i>
                </button>
            </form>
            <div class="mt-2 d-flex flex-wrap gap-2" id="suggestions">
                <button class="btn btn-outline-secondary btn-sm suggestion-chip">How many students are enrolled?</button>
                <button class="btn btn-outline-secondary btn-sm suggestion-chip">What is the total fee collected?</button>
                <button class="btn btn-outline-secondary btn-sm suggestion-chip">How many students are placed?</button>
                <button class="btn btn-outline-secondary btn-sm suggestion-chip">Show me a summary of the ERP</button>
            </div>
        </div>

    </div>

</div>

<style>
    #chatMessages {
        scroll-behavior: smooth;
    }
    .chat-reply {
        white-space: pre-wrap;
        line-height: 1.6;
    }
    .suggestion-chip {
        font-size: 12px;
        border-radius: 20px;
    }
    .typing-indicator span {
        display: inline-block;
        width: 8px;
        height: 8px;
        background: #94a3b8;
        border-radius: 50%;
        margin: 0 2px;
        animation: bounce 1.2s infinite;
    }
    .typing-indicator span:nth-child(2) { animation-delay: 0.2s; }
    .typing-indicator span:nth-child(3) { animation-delay: 0.4s; }
    @keyframes bounce {
        0%, 60%, 100% { transform: translateY(0); }
        30% { transform: translateY(-6px); }
    }
</style>

<script>
    const chatMessages  = document.getElementById('chatMessages');
    const chatForm      = document.getElementById('chatForm');
    const messageInput  = document.getElementById('messageInput');
    const sendBtn       = document.getElementById('sendBtn');
    const csrfToken     = document.querySelector('meta[name="csrf-token"]')?.content
                          || '{{ csrf_token() }}';

    // Scroll to bottom on load
    chatMessages.scrollTop = chatMessages.scrollHeight;

    // Suggestion chips
    document.querySelectorAll('.suggestion-chip').forEach(btn => {
        btn.addEventListener('click', () => {
            messageInput.value = btn.textContent.trim();
            messageInput.focus();
        });
    });

    function addMessage(text, role) {
        const wrapper = document.createElement('div');
        wrapper.className = 'd-flex gap-2 align-items-start' + (role === 'user' ? ' justify-content-end' : '');

        const avatar = document.createElement('div');
        avatar.className = 'rounded-circle d-flex align-items-center justify-content-center flex-shrink-0';
        avatar.style.cssText = 'width:34px;height:34px;';

        const bubble = document.createElement('div');
        bubble.className = 'p-3 rounded-3';
        bubble.style.maxWidth = '75%';

        if (role === 'user') {
            avatar.classList.add('bg-secondary');
            avatar.innerHTML = '<i class="bi bi-person-fill text-white small"></i>';
            bubble.style.background = '#2563eb';
            bubble.classList.add('text-white');
            bubble.textContent = text;
            wrapper.appendChild(bubble);
            wrapper.appendChild(avatar);
        } else {
            avatar.classList.add('bg-primary');
            avatar.innerHTML = '<i class="bi bi-robot text-white small"></i>';
            bubble.classList.add('bg-light', 'chat-reply');
            bubble.innerHTML = text.replace(/\n/g, '<br>');
            wrapper.appendChild(avatar);
            wrapper.appendChild(bubble);
        }

        chatMessages.appendChild(wrapper);
        chatMessages.scrollTop = chatMessages.scrollHeight;
        return wrapper;
    }

    function addTypingIndicator() {
        const wrapper = document.createElement('div');
        wrapper.className = 'd-flex gap-2 align-items-start';
        wrapper.id = 'typingIndicator';

        const avatar = document.createElement('div');
        avatar.className = 'rounded-circle bg-primary d-flex align-items-center justify-content-center flex-shrink-0';
        avatar.style.cssText = 'width:34px;height:34px;';
        avatar.innerHTML = '<i class="bi bi-robot text-white small"></i>';

        const bubble = document.createElement('div');
        bubble.className = 'p-3 rounded-3 bg-light typing-indicator';
        bubble.innerHTML = '<span></span><span></span><span></span>';

        wrapper.appendChild(avatar);
        wrapper.appendChild(bubble);
        chatMessages.appendChild(wrapper);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    function removeTypingIndicator() {
        const el = document.getElementById('typingIndicator');
        if (el) el.remove();
    }

    chatForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const message = messageInput.value.trim();
        if (!message) return;

        // Show user message
        addMessage(message, 'user');
        messageInput.value = '';
        sendBtn.disabled = true;
        messageInput.disabled = true;

        // Show typing indicator
        addTypingIndicator();

        try {
            const res = await fetch('{{ route("chatbot.send") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ message }),
            });

            removeTypingIndicator();
            const data = await res.json();

            if (data.success) {
                addMessage(data.reply, 'bot');
            } else {
                addMessage('⚠️ Error: ' + (data.message || 'Something went wrong.'), 'bot');
            }
        } catch (err) {
            removeTypingIndicator();
            addMessage('⚠️ Network error. Please try again.', 'bot');
        } finally {
            sendBtn.disabled = false;
            messageInput.disabled = false;
            messageInput.focus();
        }
    });
</script>

@endsection
