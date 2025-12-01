<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Chat Grupo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .chat-header {
            background-color: #075E54;
            color: #fff;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-radius: 8px 8px 0 0;
        }
        .chat-box {
            height: 60vh;
            overflow-y: auto;
            background-color: #ece5dd;
            padding: 12px;
            border: 1px solid #ccc;
            border-top: none;
        }
        .message {
            max-width: 70%;
            padding: 8px 12px;
            border-radius: 10px;
            margin-bottom: 8px;
            display: inline-block;
            position: relative;
        }
        .message.right { background-color: #dcf8c6; float: right; clear: both; }
        .message.left  { background-color: #ffffff; float: left;  clear: both; }
        .message-time {
            font-size: 11px;
            color: #6b6b6b;
            text-align: right;
            margin-top: 4px;
        }
        .chat-input {
            border: 1px solid #ccc;
            border-top: none;
            padding: 8px;
            background: #f7f7f7;
            border-radius: 0 0 8px 8px;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        {{-- Cabecera --}}
        <div class="chat-header">
    <div class="d-flex align-items-center">
        <a href="{{ route('login') }}" class="btn btn-sm btn-light me-2">⬅️</a>
        <div>
            <strong>Fucho UTT</strong>
            <div class="small">{{ $participants }} participantes</div>
        </div>
    </div>
    <div>
        <button onclick="location.reload()" class="btn btn-sm btn-light">🔄 Actualizar</button>
    </div>
</div>

        {{-- Mensajes --}}
        <div id="chatBox" class="chat-box">
            @foreach($messages as $message)
                <div class="message {{ $message->user_id == auth()->id() ? 'right' : 'left' }}">
                    <strong>{{ $message->user->name }}</strong><br>
                    {{ $message->message }}
                    <div class="message-time">{{ $message->created_at->format('H:i') }}</div>
                </div>
            @endforeach
        </div>

        {{-- Input --}}
        <form method="POST" action="/message" class="chat-input">
            @csrf
            <div class="input-group">
                <input type="text" name="content" class="form-control" placeholder="Escribe tu mensaje..." required>
                <button type="submit" class="btn btn-primary">Enviar</button>
            </div>
        </form>
    </div>

    <script>
        const chatBox = document.getElementById('chatBox');
        chatBox.scrollTop = chatBox.scrollHeight;
    </script>
    
</body>
</html>