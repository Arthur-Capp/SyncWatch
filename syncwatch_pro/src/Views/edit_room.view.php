<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Sala | SyncWatch</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="/syncwatch_pro/public/assets/css/landing.css" rel="stylesheet">
</head>
<body>
    <div class="auth-container min-h-screen flex items-center justify-center p-4">
        <div class="card-glass max-w-lg w-full p-8 relative z-10">
            <div class="text-center mb-8">
                <h1 class="itim-font text-3xl font-bold mb-2">
                    Editar Sala "<span class="text-accent"><?= htmlspecialchars($room->getName()) ?></span>"
                </h1>
            </div>

            <form action="/syncwatch_pro/src/Handlers/update_room.php" method="POST" class="mb-4">
                <input type="hidden" name="room_id" value="<?= $room->getId() ?>">
                <div class="mb-4">
                    <label for="room_name" class="block text-gray-300 mb-2">Novo nome da Sala</label>
                    <input type="text" id="room_name" name="room_name" class="neon-input w-full" value="<?= htmlspecialchars($room->getName()) ?>" required>
                </div>
                <button type="submit" class="neon-btn neon-btn-primary w-full py-3">Salvar Alterações</button>
            </form>

            <div class="border-t border-gray-700 pt-4">
                <form action="/syncwatch_pro/src/Handlers/delete_room.php" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir esta sala? Esta ação é irreversível.');">
                    <input type="hidden" name="room_id" value="<?= $room->getId() ?>">
                    <button type="submit" class="neon-btn-danger w-full">Excluir Sala</button>
                </form>
            </div>
        </div>
    </div>
    <style>
        .neon-btn-danger { color: #FF1439; border: 2px solid #FF1439; border-radius: 8px; padding: 0.75rem 1.5rem; font-weight: 500; width: 100%; transition: all 0.3s ease; }
        .neon-btn-danger:hover { background-color: #FF1439; color: var(--primary-bg); }
    </style>
</body>
</html>