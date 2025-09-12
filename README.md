# SyncWatch

<h3 align="center">Uma plataforma web de "watch party" para assistir vídeos de forma sincronizada com amigos.</h3>

<p align="center">
  <img alt="Linguagem Principal" src="https://img.shields.io/github/languages/top/Arthur-Capp/SyncWatch?color=39FF14">
  <img alt="Licença" src="https://img.shields.io/github/license/Arthur-Capp/SyncWatch?color=39FF14">
</p>

---

## 📜 Sobre o Projeto

[cite_start]Na era digital, a experiência de assistir a vídeos com amigos é frequentemente limitada por barreiras geográficas[cite: 289, 290]. [cite_start]A dificuldade em sincronizar a reprodução e a falta de um canal de comunicação integrado diminuem a experiência social[cite: 291].

[cite_start]O **SyncWatch** soluciona este problema através de uma plataforma web que permite a usuários criar salas virtuais, fazer o upload de um vídeo e convidar amigos para assistir de forma perfeitamente sincronizada[cite: 292, 293]. [cite_start]As ações do player (play, pause, busca) são espelhadas para todos em tempo real, e um chat integrado permite a comunicação durante a sessão, recriando a experiência de assistir a um filme juntos, mesmo distantes[cite: 294, 295].


## ✨ Funcionalidades

* [cite_start]**Autenticação Segura:** Sistema completo de cadastro e login de usuários[cite: 300].
* [cite_start]**Gerenciamento de Salas:** Crie e gerencie salas de exibição privadas com códigos únicos para compartilhamento[cite: 301, 302].
* [cite_start]**Upload de Vídeo:** O dono da sala pode fazer o upload de um arquivo de vídeo para ser exibido a todos os participantes[cite: 303].
* [cite_start]**Sincronização em Tempo Real:** As ações do player (play, pause, busca) são sincronizadas com baixa latência entre todos na sala[cite: 304].
* [cite_start]**Chat Integrado:** Um chat em tempo real permite a comunicação e interação durante a sessão[cite: 305].
* **Dashboard de Usuário:** Uma área de usuário moderna para gerenciar salas e configurações de perfil.
* [cite_start]**Design Responsivo:** Interface intuitiva e adaptável aos principais navegadores web[cite: 306].

## 🛠️ Tecnologias Utilizadas

O projeto foi construído com uma arquitetura híbrida, aproveitando o melhor de cada tecnologia:

* [cite_start]**Backend (Lógica de Negócio):** PHP 8.2 (Orientado a Objetos) [cite: 355]
* [cite_start]**Servidor de Tempo Real:** Node.js com a biblioteca Socket.IO [cite: 356]
* **Frontend:** HTML5, CSS3, JavaScript e Tailwind CSS
* [cite_start]**Banco de Dados:** SQLite 3 [cite: 357]
* [cite_start]**Player de Vídeo:** Video.js [cite: 489]
* [cite_start]**Ambiente de Desenvolvimento:** Servidor Apache (via XAMPP) [cite: 464]

## 🏗️ Arquitetura

[cite_start]A aplicação opera com dois servidores distintos que se comunicam através do cliente (navegador)[cite: 328]:

1.  [cite_start]**Servidor Web (PHP):** Responsável por servir as páginas, processar a lógica de negócio (autenticação, criação de salas) e interagir com o banco de dados[cite: 329, 330].
2.  [cite_start]**Servidor de Tempo Real (Node.js):** Gerencia a comunicação de baixa latência para a sincronização de vídeo e o chat, mantendo o estado de cada sala em memória[cite: 334, 335].

## 🚀 Guia de Instalação

[cite_start]Siga os passos abaixo para executar o projeto em um ambiente de desenvolvimento local[cite: 462].

### Pré-requisitos

* [cite_start][XAMPP](https://www.apachefriends.org/index.html) (com PHP 8.2+) [cite: 464]
* [cite_start][Node.js](https://nodejs.org/) (versão LTS recomendada) [cite: 465]

### Instalação

1.  **Configuração do Backend (PHP):**
    * [cite_start]Clone ou copie a pasta `syncwatch_pro` para o diretório `htdocs` do seu XAMPP (`C:\xampp\htdocs\`)[cite: 467].
    * [cite_start]Inicie o módulo **Apache** no painel de controle do XAMPP[cite: 468].
    * [cite_start]Acesse `http://localhost/syncwatch_pro/install.php` no navegador para criar o banco de dados[cite: 469].

2.  **Configuração do Servidor de Tempo Real (Node.js):**
    * [cite_start]Abra um terminal e navegue até a pasta `syncwatch-websocket`: `cd caminho/para/syncwatch-websocket`[cite: 471, 472].
    * [cite_start]Instale as dependências: `npm install`[cite: 473].
    * [cite_start]Inicie o servidor: `node server.js`[cite: 474].
    * *Mantenha este terminal aberto durante o uso da aplicação.*

3.  **Acesso à Aplicação:**
    * [cite_start]O ponto de entrada da aplicação é: `http://localhost/syncwatch_pro/public/`[cite: 476].

## ✒️ Autores

Este projeto foi desenvolvido como parte do curso Técnico em Desenvolvimento de Sistemas do Senac RS pela equipe:

* **Arthur da Silva Cappellari** - [GitHub](https://github.com/Arthur-Capp) | [LinkedIn](www.linkedin.com/in/arthur-cappellari-b54b371a7)
* **Aruã de Azevedo Weiser** - [GitHub](https://github.com/) | [LinkedIn](https://www.linkedin.com/in/)
* **Vitória Scherner Maier** - [GitHub](https://github.com/Vitoria20421) | [LinkedIn](www.linkedin.com/in/vitoria-scherner-maier-61170a272)

## 📄 Licença

Este projeto está sob a licença MIT. Veja o arquivo `LICENSE` para mais detalhes.