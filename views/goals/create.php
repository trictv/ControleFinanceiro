<?php require 'views/layout/header.php'; ?>

<div class="py-6">
    <div class="flex items-center mb-6">
        <a href="<?= BASE_URL ?>/goals" class="text-gray-500 hover:text-gray-800 dark:text-gray-400 dark:hover:text-white mr-4">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Nova Meta</h2>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
        <form action="<?= BASE_URL ?>/goals/create" method="POST" class="space-y-4">
            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nome da Meta</label>
                <input type="text" name="name" required class="block w-full border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm dark:bg-gray-700 dark:text-white py-2 px-3" placeholder="Ex: Viagem para Praia">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Valor Alvo (R$)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <span class="text-gray-500 sm:text-sm">R$</span>
                    </div>
                    <input type="text" name="target_amount" required class="money pl-10 block w-full border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-lg dark:bg-gray-700 dark:text-white py-2" placeholder="0,00" inputmode="numeric">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Prazo (Data limite)</label>
                <input type="date" name="deadline_date" required class="block w-full border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm dark:bg-gray-700 dark:text-white py-2 px-3">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Ícone</label>
                <select name="icon" class="block w-full border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm dark:bg-gray-700 dark:text-white py-2 px-3 font-awesome">
                    <option value="fas fa-bullseye">&#xf140; Alvo Geral</option>
                    <option value="fas fa-plane">&#xf072; Viagem</option>
                    <option value="fas fa-car">&#xf1b9; Carro</option>
                    <option value="fas fa-motorcycle">&#xf21c; Moto</option>
                    <option value="fas fa-home">&#xf015; Imóvel</option>
                    <option value="fas fa-mobile-alt">&#xf3cd; Celular</option>
                    <option value="fas fa-laptop">&#xf109; Notebook</option>
                    <option value="fas fa-graduation-cap">&#xf19d; Estudos</option>
                    <option value="fas fa-shield-alt">&#xf3ed; Reserva</option>
                </select>
                <style>
                    .font-awesome { font-family: 'Font Awesome 6 Free', 'Inter', sans-serif; font-weight: 900; }
                </style>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Descrição</label>
                <textarea name="description" rows="2" class="block w-full border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm dark:bg-gray-700 dark:text-white py-2 px-3"></textarea>
            </div>

            <button type="submit" class="w-full bg-blue-500 text-white font-bold py-3 px-4 rounded-lg hover:bg-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-300 mt-6">
                Salvar Meta
            </button>
        </form>
    </div>
</div>

<?php require 'views/layout/footer.php'; ?>
