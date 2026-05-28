<?php require 'views/layout/header.php'; ?>

<div class="py-6">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Perfil</h2>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-5 mb-6">
        <form action="<?= BASE_URL ?>/profile" method="POST" class="space-y-4">
            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">

            <div class="flex justify-center mb-6">
                <div class="w-24 h-24 rounded-full bg-blue-100 dark:bg-blue-900 text-blue-500 dark:text-blue-300 flex items-center justify-center text-4xl">
                    <i class="fas fa-user"></i>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nome Completo</label>
                <input type="text" name="name" required value="<?= htmlspecialchars($user['name']) ?>" class="block w-full border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-primary focus:border-primary sm:text-sm dark:bg-gray-700 dark:text-white py-2 px-3">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                <input type="email" name="email" required value="<?= htmlspecialchars($user['email']) ?>" class="block w-full border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-primary focus:border-primary sm:text-sm dark:bg-gray-700 dark:text-white py-2 px-3">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nova Senha (deixe em branco para não alterar)</label>
                <input type="password" name="password" class="block w-full border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-primary focus:border-primary sm:text-sm dark:bg-gray-700 dark:text-white py-2 px-3">
            </div>

            <div class="flex items-center justify-between py-3 border-t border-b border-gray-100 dark:border-gray-700 mt-4">
                <div>
                    <p class="text-sm font-medium text-gray-700 dark:text-gray-300">Modo Escuro</p>
                    <p class="text-xs text-gray-500">Alternar tema do aplicativo</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="dark_mode" value="1" class="sr-only peer" <?= $user['dark_mode'] ? 'checked' : '' ?>>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                </label>
            </div>

            <button type="submit" class="w-full bg-primary text-white font-bold py-3 px-4 rounded-lg hover:bg-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-300 mt-6">
                Salvar Alterações
            </button>
        </form>
    </div>

    <div class="mt-6 flex flex-col space-y-3">
        <a href="<?= BASE_URL ?>/categories" class="bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-800 dark:text-white font-medium py-3 px-4 rounded-lg flex justify-between items-center transition">
            <span class="flex items-center"><i class="fas fa-tags mr-3 text-gray-500 dark:text-gray-400"></i> Gerenciar Categorias</span>
            <i class="fas fa-chevron-right text-sm text-gray-400"></i>
        </a>
    </div>

    <div class="text-center mt-8 mb-4">
        <a href="<?= BASE_URL ?>/logout" class="text-red-500 font-semibold flex items-center justify-center hover:text-red-600 transition">
            <i class="fas fa-sign-out-alt mr-2"></i> Sair da Conta
        </a>
    </div>
</div>

<?php require 'views/layout/footer.php'; ?>
