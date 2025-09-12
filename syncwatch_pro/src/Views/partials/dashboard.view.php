<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <div class="card-glass p-6" data-aos="fade-up">
        <h2 class="text-xl font-semibold mb-4">Criar Nova Sala</h2>
        <p class="text-gray-400 mb-6">Comece a assistir com amigos em um ambiente sincronizado.</p>
        <form action="/syncwatch_pro/src/Handlers/create_room.php" method="POST">
            <div class="form-floating mb-3">
                <input type="text" name="room_name" class="neon-input w-full" placeholder="Nome da Sala" required>
            </div>
            <button type="submit" class="neon-btn neon-btn-primary inline-flex items-center">
                <i data-feather="plus" class="mr-2"></i>
                Criar Sala
            </button>
        </form>
    </div>
    <div class="card-glass p-6" data-aos="fade-up" data-aos-delay="100">
        <h2 class="text-xl font-semibold mb-4">Entrar em uma Sala</h2>
        <p class="text-gray-400 mb-6">Insira o código da sala para entrar na sessão de seus amigos.</p>
        <form action="/syncwatch_pro/src/Handlers/join_room.php" method="GET" class="flex">
            <input type="text" name="room_code" placeholder="Código da Sala" class="neon-input flex-grow rounded-r-none" required>
            <button type="submit" class="neon-btn neon-btn-primary rounded-l-none px-4">
                <i data-feather="arrow-right"></i>
            </button>
        </form>
    </div>
</div>

<div class="mb-8">
    <h2 class="text-xl font-semibold mb-6">Suas Salas Recentes</h2>
    <?php if (count($recentRooms) > 0): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($recentRooms as $room): ?>
                <div class="card-glass p-6 room-card" data-aos="fade-up">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="font-medium"><?= htmlspecialchars($room['name']) ?></h3>
                        <a href="/syncwatch_pro/public/edit_room.php?id=<?= $room['id'] ?>" class="text-gray-400 hover:text-accent">
                            <i data-feather="edit-2" class="w-4 h-4"></i>
                        </a>
                    </div>
                    <p class="text-gray-400 text-sm mb-4">Código: <span class="font-mono text-accent/80"><?= $room['code'] ?></span></p>
                    <div class="flex justify-end items-center">
                        <a href="/syncwatch_pro/room.php?code=<?= $room['code'] ?>" class="neon-btn px-4 py-1 text-sm">
                            Entrar
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="text-center text-gray-400">Nenhuma sala recente encontrada. Crie uma para começar!</p>
    <?php endif; ?>
</div>