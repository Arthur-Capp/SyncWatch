const express = require('express');
const http = require('http');
const { Server } = require('socket.io');

const app = express();
const server = http.createServer(app);
const io = new Server(server, {
  cors: {
    origin: "http://localhost",
    methods: ["GET", "POST"]
  }
});

const roomStates = {};

io.on('connection', (socket) => {
  console.log('Novo cliente conectado:', socket.id);

  socket.on('join-room', (roomCode, username) => {
    socket.join(roomCode);
    console.log(`${username} entrou na sala ${roomCode}`);
    
    if (!roomStates[roomCode]) {
      roomStates[roomCode] = {
        currentTime: 0,
        isPlaying: false,
        videoSource: ''
      };
    }
    
    socket.emit('room-state', roomStates[roomCode]);
  });

  socket.on('play-video', (roomCode, time) => {
    if (roomStates[roomCode]) {
        roomStates[roomCode].currentTime = time;
        roomStates[roomCode].isPlaying = true;
    }
    socket.to(roomCode).emit('play-video', time);
  });

  socket.on('pause-video', (roomCode) => {
    if (roomStates[roomCode]) {
        roomStates[roomCode].isPlaying = false;
    }
    socket.to(roomCode).emit('pause-video');
  });

  socket.on('seek-video', (roomCode, time) => {
    if (roomStates[roomCode]) {
        roomStates[roomCode].currentTime = time;
    }
    socket.to(roomCode).emit('seek-video', time);
  });

  socket.on('chat-message', (roomCode, username, message) => {
    console.log(`[${roomCode}] ${username}: ${message}`);
    socket.to(roomCode).emit('chat-message', username, message);
  });

  // --- BLOCO CORRIGIDO ---
  socket.on('change-video', (roomCode, videoSource) => {
    if (roomStates[roomCode]) {
        roomStates[roomCode].videoSource = videoSource;
        roomStates[roomCode].currentTime = 0;
        roomStates[roomCode].isPlaying = true;
    }
    // CORREÇÃO 1: Usamos 'io.to' para enviar para TODOS na sala, incluindo quem fez o upload.
    // CORREÇÃO 2: Simplifiquei o evento, pois o cliente já sabe que o tempo deve ser 0.
    io.to(roomCode).emit('change-video', videoSource); 
  });

  socket.on('disconnect', () => {
    console.log('Cliente desconectado:', socket.id);
  });
});

const PORT = 3000;
server.listen(PORT, () => {
  console.log(`Servidor WebSocket rodando na porta ${PORT}`);
});