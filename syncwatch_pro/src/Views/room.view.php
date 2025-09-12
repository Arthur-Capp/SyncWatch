<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sala: <?= htmlspecialchars($room->getName()) ?> | SyncWatch</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://vjs.zencdn.net/8.10.0/video-js.css" rel="stylesheet">
    <link href="/syncwatch_pro/public/assets/css/landing.css" rel="stylesheet">
</head>
<body class="min-h-screen">
    <header class="bg-black/30 backdrop-blur-lg p-4 border-b border-gray-800">
        <div class="container mx-auto flex justify-between items-center">
            <a href="/syncwatch_pro/perfil.php" class="itim-font text-xl font-bold text-white flex items-center">
                <span class="glow-text">Sync</span><span class="text-accent">Watch</span>
            </a>
            <div class="flex items-center space-x-4">
                <button class="neon-btn px-4 py-1 text-sm" onclick="alert('Código da sala: <?= $room->getCode() ?>')">
                    <i data-feather="share-2" class="mr-1"></i>
                    Convidar
                </button>
                <a href="/syncwatch_pro/logout.php" class="neon-btn px-4 py-1 text-sm">Sair</a>
            </div>
        </div>
    </header>

    <main class="container mx-auto p-4 flex flex-col lg:flex-row gap-6">
        <div class="flex-grow">
            <div class="video-container bg-black rounded-lg">
                <video id="video-player" class="video-js vjs-big-play-centered w-full h-full" controls preload="auto"></video>
            </div>

            <div class="mt-4">
                <h1 class="text-2xl font-bold mb-2"><?= htmlspecialchars($room->getName()) ?> <span class="text-base font-mono text-gray-500">(<?= $room->getCode() ?>)</span></h1>
                <p class="text-gray-400">Organizado por <span class="text-accent"><?= htmlspecialchars($roomData['owner_username']) ?></span></p>
            </div>

            <?php if ($isOwner): ?>
                <div class="mt-6 card-glass p-4">
                    <h2 class="font-semibold mb-2">Painel do Dono</h2>
                    <p class="text-sm text-gray-400 mb-4">Apenas você pode enviar um novo vídeo para esta sala.</p>
                    <label for="video-upload" class="neon-btn px-3 py-1 text-sm cursor-pointer inline-flex items-center">
                        <i data-feather="upload" class="mr-1 h-4 w-4"></i>
                        <span id="upload-label-text">Enviar Vídeo</span>
                    </label>
                    <input type="file" id="video-upload" accept="video/*" class="d-none" style="display: none;">
                </div>
            <?php endif; ?>

            </div>

        <div class="lg:w-96 flex-shrink-0 flex flex-col">
            <div class="card-glass flex-grow flex flex-col">
                <div class="p-4 border-b border-gray-700">
                    <h2 class="font-semibold">Chat da Sala</h2>
                </div>

                <div id="chat-messages-container" class="flex-grow p-4 overflow-y-auto scrollbar-hide">
                    <div class="space-y-4">
                        <?php foreach ($chatHistory as $msg): ?>
                            <div class="chat-message p-3 rounded-lg <?= $msg['username'] === $currentUser ? 'user-message ml-8' : '' ?>">
                                <div class="flex items-start space-x-2">
                                    <div>
                                        <div class="flex items-baseline space-x-2">
                                            <span class="font-semibold"><?= htmlspecialchars($msg['username']) ?></span>
                                        </div>
                                        <p class="mt-1"><?= htmlspecialchars($msg['message']) ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="p-4 border-t border-gray-700">
                    <div class="flex">
                        <input type="text" id="message-input" placeholder="Digite uma mensagem..." class="neon-input flex-grow rounded-r-none">
                        <button id="send-btn" class="neon-btn neon-btn-primary rounded-l-none px-4">
                            <i data-feather="send"></i>
                        </button>
                    </div>
                </div>
            </div>

            </div>
    </main>

    <script src="https://vjs.zencdn.net/8.10.0/video.min.js"></script>
    <script src="https://cdn.socket.io/4.7.5/socket.io.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>

    <script>
        // Inicia bibliotecas visuais
        AOS.init({ duration: 800, easing: 'ease-in-out', once: true });
        feather.replace();

        // Auto-scroll chat to bottom
        const chatContainer = document.getElementById('chat-messages-container');
        if(chatContainer) {
            chatContainer.scrollTop = chatContainer.scrollHeight;
        }

        // --- SEU CÓDIGO DE SINCRONIZAÇÃO E CHAT (DO ARQUIVO ANTIGO) ---
        const wsServer = "<?= $wsServer ?>";
        const roomCode = "<?= $room->getCode() ?>";
        const username = "<?= htmlspecialchars($currentUser) ?>";
        const isOwner = <?= $isOwner ? 'true' : 'false' ?>;

        const socket = io(`ws://${wsServer}`);
        const player = videojs('video-player');

        const messageInput = document.getElementById('message-input');
        const sendBtn = document.getElementById('send-btn');
        const videoUploadInput = document.getElementById('video-upload');
        const uploadLabel = document.querySelector('label[for="video-upload"]');

        let performingSeek = false;

        function addMessage(sender, text, isSelf) {
            const messageWrapper = document.createElement('div');
            const messageDiv = document.createElement('div');
            messageDiv.className = `chat-message p-3 rounded-lg ${isSelf ? 'user-message ml-8' : ''}`;

            const innerHtml = `
                <div class="flex items-start space-x-2">
                    <div>
                        <div class="flex items-baseline space-x-2">
                            <span class="font-semibold">${sender}</span>
                        </div>
                        <p class="mt-1">${text}</p>
                    </div>
                </div>
            `;
            messageDiv.innerHTML = innerHtml;

            chatContainer.querySelector('.space-y-4').appendChild(messageDiv);
            chatContainer.scrollTop = chatContainer.scrollHeight;
        }

        function sendMessage() {
            const message = messageInput.value.trim();
            if (message) {
                addMessage(username, message, true);
                socket.emit('chat-message', roomCode, username, message);
                messageInput.value = '';
            }
        }

        if(sendBtn) sendBtn.addEventListener('click', sendMessage);
        if(messageInput) messageInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') sendMessage();
        });

        player.on('play', () => {
            if (!performingSeek) socket.emit('play-video', roomCode, player.currentTime());
        });

        player.on('pause', () => {
            if (!performingSeek) socket.emit('pause-video', roomCode);
        });

        player.on('seeking', () => {
            socket.emit('seek-video', roomCode, player.currentTime());
        });

        // --- LÓGICA DE UPLOAD DE VÍDEO (REVISADA) ---
        if (isOwner && videoUploadInput) {
            videoUploadInput.addEventListener('change', async (e) => {
                const file = e.target.files[0];
                const uploadLabelText = document.getElementById('upload-label-text');

                if (file && uploadLabelText) {
                    const originalText = uploadLabelText.textContent;
                    uploadLabelText.textContent = 'Enviando...';
                    videoUploadInput.disabled = true;
                    
                    try {
                        const formData = new FormData();
                        formData.append('video', file);
                        formData.append('room_code', roomCode);
                        
                        const response = await fetch('/syncwatch_pro/src/Handlers/upload_video.php', { 
                            method: 'POST', 
                            body: formData 
                        });

                        if (!response.ok) {
                            throw new Error(`Erro no servidor: ${response.statusText}`);
                        }
                        
                        const result = await response.json();

                        if (!result.success || !result.url) {
                            throw new Error(result.error || 'URL do vídeo não foi retornada pelo servidor.');
                        }
                        
                        const videoUrl = `/syncwatch_pro/public/${result.url.replace(/\\/g, '/')}`;
                        socket.emit('change-video', roomCode, videoUrl);

                    } catch (error) {
                        console.error('Erro no upload:', error);
                        alert('Falha no upload: ' + error.message);
                    } finally {
                        uploadLabelText.textContent = originalText;
                        videoUploadInput.disabled = false;
                        // Limpa o valor do input para permitir o upload do mesmo arquivo novamente
                        videoUploadInput.value = ''; 
                    }
                }
            });
        }

        socket.on('connect', () => socket.emit('join-room', roomCode, username));

        socket.on('room-state', (state) => {
            if (state.videoSource) {
                const fullVideoUrl = state.videoSource.replace(/\\/g, '/'); // CORRIGIDO
                if (player.currentSrc() !== fullVideoUrl) {
                    player.src({ src: fullVideoUrl, type: 'video/mp4' });
                }
            }
            player.currentTime(state.currentTime);
            if (state.isPlaying) player.play(); else player.pause();
        });

        socket.on('play-video', (time) => {
            performingSeek = true;
            player.currentTime(time);
            player.play();
            setTimeout(() => { performingSeek = false; }, 100);
        });

        socket.on('pause-video', () => player.pause());

        socket.on('seek-video', (time) => {
            performingSeek = true;
            if (Math.abs(player.currentTime() - time) > 1) {
                player.currentTime(time);
            }
            setTimeout(() => { performingSeek = false; }, 100);
        });

        socket.on('change-video', (videoSource) => {
            const fullVideoUrl = videoSource.replace(/\\/g, '/'); // CORRIGIDO
            player.src({ src: fullVideoUrl, type: 'video/mp4' });
            player.play();
        });

        socket.on('chat-message', (sender, message) => addMessage(sender, message, false));
    </script>
</body>
</html>