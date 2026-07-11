@extends('layouts.student')
@section('title','AI Assistant')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold"><i class="bi bi-robot me-2" style="color:#667eea;"></i>AI Assistant</h3>
            <p class="text-muted">Ask about your attendance, fees, placement, or get study tips</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('student.chatbot.history') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-clock-history me-1"></i> History
            </a>
            <form action="{{ route('student.chatbot.clear') }}" method="POST" onsubmit="return confirm('Clear chat history?')">
                @csrf @method('DELETE')
                <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash me-1"></i> Clear</button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0" style="height:calc(100vh - 260px);min-height:500px;display:flex;flex-direction:column;">

        <div class="card-header bg-white border-bottom d-flex align-items-center gap-2">
            <div class="rounded-circle d-flex align-items-center justify-content-center"
                 style="width:38px;height:38px;background:linear-gradient(135deg,#667eea,#764ba2);">
                <i class="bi bi-robot text-white fs-5"></i>
            </div>
            <div>
                <div class="fw-semibold">Smart ERP Assistant</div>
                <small class="text-success"><i class="bi bi-circle-fill" style="font-size:8px;"></i> Online — Student Mode</small>
            </div>
        </div>

        <div class="card-body overflow-auto d-flex flex-column gap-3 p-4" id="chatMessages" style="flex:1;">

            <div class="d-flex gap-2 align-items-start">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:34px;height:34px;background:linear-gradient(135deg,#667eea,#764ba2);">
                    <i class="bi bi-robot text-white small"></i>
                </div>
                <div class="p-3 rounded-3 bg-light" style="max-width:75%;">
                    <p class="mb-1">Hi <strong>{{ Auth::user()->name }}</strong>! I'm your <strong>Smart ERP Assistant</strong>. 👋</p>
                    <p class="mb-1">I can help you with:</p>
                    <ul class="mb-0 ps-3">
                        <li>Attendance and fee queries</li>
                        <li>Placement information</li>
                        <li>Study tips and career advice</li>
                        <li>How to use the Student Portal</li>
                    </ul>
                </div>
            </div>

            @foreach($chats as $chat)
                <div class="d-flex gap-2 justify-content-end">
                    <div class="p-3 rounded-3 text-white" style="max-width:75%;background:linear-gradient(135deg,#667eea,#764ba2);">
                        {{ $chat->questions }}
                    </div>
                    <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:34px;height:34px;">
                        <i class="bi bi-person-fill text-white small"></i>
                    </div>
                </div>
                <div class="d-flex gap-2 align-items-start">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:34px;height:34px;background:linear-gradient(135deg,#667eea,#764ba2);">
                        <i class="bi bi-robot text-white small"></i>
                    </div>
                    <div class="p-3 rounded-3 bg-light chat-reply" style="max-width:75%;">
                        {!! nl2br(e($chat->generated_sql)) !!}
                    </div>
                </div>
            @endforeach

        </div>

        <div class="card-footer bg-white border-top p-3">
            <form id="chatForm" class="d-flex gap-2">
                @csrf
                <input type="text" id="messageInput" class="form-control"
                       placeholder="Ask about your attendance, fees, or anything..."
                       autocomplete="off" maxlength="1000" required>
                <button type="submit" id="sendBtn" class="btn px-4 text-white"
                        style="background:linear-gradient(135deg,#667eea,#764ba2);">
                    <i class="bi bi-send-fill"></i>
                </button>
            </form>
            <div class="mt-2 d-flex flex-wrap gap-2">
                <button class="btn btn-outline-secondary btn-sm suggestion-chip">What is my attendance rate?</button>
                <button class="btn btn-outline-secondary btn-sm suggestion-chip">How much fee is due?</button>
                <button class="btn btn-outline-secondary btn-sm suggestion-chip">Am I placed?</button>
                <button class="btn btn-outline-secondary btn-sm suggestion-chip">Give me study tips</button>
            </div>
        </div>

    </div>
</div>

<style>
    #chatMessages { scroll-behavior: smooth; }
    .chat-reply { white-space: pre-wrap; line-height: 1.6; }
    .suggestion-chip { font-size: 12px; border-radius: 20px; }
    .typing-indicator span {
        display:inline-block;width:8px;height:8px;background:#94a3b8;
        border-radius:50%;margin:0 2px;animation:bounce 1.2s infinite;
    }
    .typing-indicator span:nth-child(2){animation-delay:.2s;}
    .typing-indicator span:nth-child(3){animation-delay:.4s;}
    @keyframes bounce{0%,60%,100%{transform:translateY(0);}30%{transform:translateY(-6px);}}
</style>

<script>
    const chatMessages = document.getElementById('chatMessages');
    const chatForm     = document.getElementById('chatForm');
    const msgInput     = document.getElementById('messageInput');
    const sendBtn      = document.getElementById('sendBtn');
    const csrf         = '{{ csrf_token() }}';

    chatMessages.scrollTop = chatMessages.scrollHeight;

    document.querySelectorAll('.suggestion-chip').forEach(btn =>
        btn.addEventListener('click', () => { msgInput.value = btn.textContent.trim(); msgInput.focus(); })
    );

    function addMsg(text, role) {
        const wrap   = document.createElement('div');
        wrap.className = 'd-flex gap-2 align-items-start' + (role==='user' ? ' justify-content-end' : '');
        const avatar = document.createElement('div');
        avatar.className = 'rounded-circle d-flex align-items-center justify-content-center flex-shrink-0';
        avatar.style.cssText = 'width:34px;height:34px;';
        const bubble = document.createElement('div');
        bubble.className = 'p-3 rounded-3'; bubble.style.maxWidth = '75%';
        if (role==='user') {
            avatar.style.background = '#6b7280'; avatar.innerHTML = '<i class="bi bi-person-fill text-white small"></i>';
            bubble.style.background = 'linear-gradient(135deg,#667eea,#764ba2)';
            bubble.classList.add('text-white'); bubble.textContent = text;
            wrap.appendChild(bubble); wrap.appendChild(avatar);
        } else {
            avatar.style.background = 'linear-gradient(135deg,#667eea,#764ba2)';
            avatar.innerHTML = '<i class="bi bi-robot text-white small"></i>';
            bubble.classList.add('bg-light','chat-reply'); bubble.innerHTML = text.replace(/\n/g,'<br>');
            wrap.appendChild(avatar); wrap.appendChild(bubble);
        }
        chatMessages.appendChild(wrap); chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    function addTyping() {
        const w = document.createElement('div'); w.id='typingIndicator'; w.className='d-flex gap-2 align-items-start';
        const a = document.createElement('div'); a.className='rounded-circle d-flex align-items-center justify-content-center flex-shrink-0';
        a.style.cssText='width:34px;height:34px;background:linear-gradient(135deg,#667eea,#764ba2);';
        a.innerHTML='<i class="bi bi-robot text-white small"></i>';
        const b = document.createElement('div'); b.className='p-3 rounded-3 bg-light typing-indicator';
        b.innerHTML='<span></span><span></span><span></span>';
        w.appendChild(a); w.appendChild(b); chatMessages.appendChild(w);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    chatForm.addEventListener('submit', async e => {
        e.preventDefault();
        const msg = msgInput.value.trim(); if (!msg) return;
        addMsg(msg, 'user'); msgInput.value = ''; sendBtn.disabled = true; msgInput.disabled = true;
        addTyping();
        try {
            const res  = await fetch('{{ route("student.chatbot.send") }}', {
                method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':csrf,'Accept':'application/json'},
                body: JSON.stringify({ message: msg })
            });
            document.getElementById('typingIndicator')?.remove();
            const data = await res.json();
            addMsg(data.success ? data.reply : '⚠️ '+(data.message||'Something went wrong.'), 'bot');
        } catch { document.getElementById('typingIndicator')?.remove(); addMsg('⚠️ Network error. Try again.','bot'); }
        finally { sendBtn.disabled=false; msgInput.disabled=false; msgInput.focus(); }
    });
</script>
@endsection
