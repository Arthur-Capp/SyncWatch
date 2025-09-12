<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="card-glass p-8" data-aos="fade-up">
        <h2 class="text-xl font-semibold mb-6">Editar Dados da Conta</h2>
        <form id="form-edit-user" action="/syncwatch_pro/src/Handlers/update_user.php" method="POST">
            <div class="mb-4">
                <label for="username-input" class="block text-gray-300 mb-2">Nome de Usuário</label>
                <input type="text" class="neon-input w-full" id="username-input" name="username" required value="<?= htmlspecialchars($username) ?>">
            </div>
            <div class="mb-6">
                <label for="password-input" class="block text-gray-300 mb-2">Nova Senha (opcional)</label>
                <input type="password" class="neon-input w-full" id="password-input" name="password" placeholder="Deixe em branco para não alterar">
            </div>
            <button type="submit" class="neon-btn neon-btn-primary w-full">Salvar Alterações</button>
        </form>
    </div>

    <div class="card-glass p-8" data-aos="fade-up" data-aos-delay="100">
        <h2 class="text-xl font-semibold mb-6 text-red-500">Área de Risco</h2>
        <p class="text-gray-400 mb-6">Excluir sua conta é uma ação permanente e irreversível. Todos os seus dados e salas serão perdidos.</p>
        <form action="/syncwatch_pro/src/Handlers/delete_user.php" method="POST" onsubmit="return confirm('Tem certeza que deseja EXCLUIR sua conta? Esta ação é irreversível.');">
            <button type="submit" class="neon-btn-danger w-full">Excluir Minha Conta</button>
        </form>
    </div>
</div>

<style>
    .neon-btn-danger {
        color: #FF1439; border: 2px solid #FF1439; border-radius: 8px; padding: 0.75rem 1.5rem; font-weight: 500; width: 100%; transition: all 0.3s ease;
    }
    .neon-btn-danger:hover {
        background-color: #FF1439; color: var(--primary-bg);
    }
</style>