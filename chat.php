<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CYC Assistant - Consultores CYC</title>
    <link rel="icon" href="favicon.png" type="image/png">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('background.jpg') no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
        }
        body::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.48);
            z-index: -1;
        }
        .chat-container {
            width: 100%; max-width: 920px; height: 92vh;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 25px 70px rgba(0,0,0,0.35);
            overflow: hidden;
            display: flex; flex-direction: column;
        }
        .chat-header {
            background: linear-gradient(to right, #003087, #0052cc);
            color: white;
            padding: 15px 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .chat-header img.logo-main { width: 46px; height: 46px; border-radius: 8px; object-fit: contain; }
        .chat-header h1 { font-size: 22px; margin: 0; }
        .chat-header p { font-size: 13.5px; opacity: 0.95; margin: 2px 0 0 0; }

        .chat-body { flex: 1; padding: 30px; overflow-y: auto; background: #f8fafc; }
        .message { display: flex; max-width: 80%; margin-bottom: 15px; }
        .user-message { justify-content: flex-end; }
        .bot-message { justify-content: flex-start; }
        .message-bubble {
            padding: 14px 20px;
            border-radius: 18px;
            line-height: 1.5;
            font-size: 15.5px;
        }
        .user-bubble { background: #2563eb; color: white; border-bottom-right-radius: 4px; }
        .bot-bubble { background: #f1f5f9; color: #1e2937; border-bottom-left-radius: 4px; }

        .chat-footer {
            padding: 20px 25px;
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
        }
        .input-area { display: flex; gap: 12px; }
        input {
            flex: 1;
            padding: 16px 22px;
            border: 2px solid #cbd5e1;
            border-radius: 50px;
            font-size: 16px;
        }
        button {
            padding: 0 32px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
        }
        button:hover { background: #1d4ed8; }
    </style>
</head>
<body>
    <div class="chat-container">
        <div class="chat-header">
            <div style="display:flex; align-items:center; gap:12px;">
                <img src="logo-cyc.png" alt="CYC" class="logo-main">
                <div>
                    <h1>CYC Assistant</h1>
                    <p>Asistente Virtual Oficial de Consultores CYC</p>
                </div>
            </div>
            <div>
                <button onclick="nuevoChat()" style="margin-right:8px;">Nuevo Chat</button>
                <button onclick="limpiarChat()">Limpiar Chat</button>
            </div>
        </div>
        
        <div class="chat-body" id="chatBody">
            <!-- Pantalla inicial -->
            <div id="step1">
                <h2 style="text-align:center; margin-bottom:10px;">Estimado usuario,</h2>
                <p style="text-align:center; margin-bottom:25px;">Para brindarle una atención personalizada, por favor escriba su:</p>
                <p style="text-align:center; font-weight:bold; margin-bottom:15px;">Nombre y Apellido</p>
                <form id="nameForm" class="input-area">
                    <input type="text" id="userInput" placeholder="Escriba su Nombre y Apellido..." autocomplete="off">
                    <button type="submit">Continuar</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const chatBody = document.getElementById('chatBody');
        const nameForm = document.getElementById('nameForm');
        const userInput = document.getElementById('userInput');

        function addMessage(text, isUser) {
            const div = document.createElement('div');
            div.className = `message ${isUser ? 'user-message' : 'bot-message'}`;
            div.innerHTML = `<div class="message-bubble ${isUser ? 'user-bubble' : 'bot-bubble'}">${text}</div>`;
            chatBody.appendChild(div);
            chatBody.scrollTop = chatBody.scrollHeight;
        }

        nameForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const nombre = userInput.value.trim();
            if (!nombre) return;

            // Ocultar el formulario inicial
            document.getElementById('step1').style.display = 'none';

            // Saludo personalizado
            addMessage(`Bienvenido, <strong>${nombre}</strong>.<br>¿En qué podemos ayudarle hoy?`, false);

            // Mostrar el menú de consultas
            const menuHTML = `
                <select class="consulta-select" onchange="seleccionarConsulta(this.value)" style="width:100%; padding:15px; border:2px solid #cbd5e1; border-radius:12px; font-size:16px; margin-top:15px;">
                    <option value="">-- Tipo de consulta --</option>
                    <option value="Información general sobre cursos">Información general sobre cursos</option>
                    <option value="Cursos de Minería y Maquinaria Pesada">Cursos de Minería y Maquinaria Pesada</option>
                    <option value="Cursos de Electricidad Industrial">Cursos de Electricidad Industrial</option>
                    <option value="Cursos de Ofimática y Excel">Cursos de Ofimática y Excel</option>
                    <option value="Inscripciones y matrículas">Inscripciones y matrículas</option>
                    <option value="Franquicia SENCE">Franquicia SENCE</option>
                    <option value="Acceso a Moodle">Acceso a Moodle</option>
                    <option value="Otra consulta">Otra consulta</option>
                </select>
            `;
            chatBody.innerHTML += menuHTML;
        });

        function seleccionarConsulta(texto) {
            if (texto === "") return;
            addMessage(texto, true);
            fetch('api/send-message.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ message: texto })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) addMessage(data.response, false);
            });
        }

        function nuevoChat() { if(confirm("¿Iniciar nueva conversación?")) location.reload(); }
        function limpiarChat() { if(confirm("¿Borrar conversación actual?")) location.reload(); }
    </script>
</body>
</html>