<?php require 'views/layout/header.php'; ?>

<div class="py-6">
    <div class="flex items-center mb-6">
        <a href="<?= BASE_URL ?>/categories" class="text-gray-500 hover:text-gray-800 dark:text-gray-400 dark:hover:text-white mr-4">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Nova Categoria</h2>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
        <form action="<?= BASE_URL ?>/categories/create" method="POST" class="space-y-4">
            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nome</label>
                <input type="text" name="name" required class="block w-full border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-gray-500 focus:border-gray-500 sm:text-sm dark:bg-gray-700 dark:text-white py-2 px-3" placeholder="Ex: Supermercado">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tipo</label>
                    <select name="type" id="category_type" required onchange="toggleBudget()" class="block w-full border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-gray-500 focus:border-gray-500 sm:text-sm dark:bg-gray-700 dark:text-white py-2 px-3">
                        <option value="expense">Despesa</option>
                        <option value="income">Receita</option>
                    </select>
                </div>
                <div id="budget_container">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">50/30/20</label>
                    <select name="budget_type" class="block w-full border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-gray-500 focus:border-gray-500 sm:text-sm dark:bg-gray-700 dark:text-white py-2 px-3">
                        <option value="needs">50% Necessidade</option>
                        <option value="wants">30% Desejo</option>
                        <option value="investments">20% Poupança/Invest.</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Ícone</label>
                    <select name="icon" class="block w-full border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-gray-500 focus:border-gray-500 sm:text-sm dark:bg-gray-700 dark:text-white py-2 px-3 font-awesome">
                        <option value="fas fa-tag">&#xf02b; Etiqueta</option>
                        <option value="fas fa-shopping-cart">&#xf07a; Carrinho</option>
                        <option value="fas fa-utensils">&#xf2e7; Comida</option>
                        <option value="fas fa-car">&#xf1b9; Carro</option>
                        <option value="fas fa-home">&#xf015; Casa</option>
                        <option value="fas fa-bolt">&#xf0e7; Energia</option>
                        <option value="fas fa-wifi">&#xf1eb; Internet</option>
                        <option value="fas fa-medkit">&#xf0fa; Saúde</option>
                        <option value="fas fa-graduation-cap">&#xf19d; Educação</option>
                        <option value="fas fa-briefcase">&#xf0b1; Trabalho</option>
                        <option value="fas fa-chart-line">&#xf201; Investimento</option>
                    </select>
                    <style>
                        .font-awesome { font-family: 'Font Awesome 6 Free', 'Inter', sans-serif; font-weight: 900; }
                    </style>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Cor</label>
                    <input type="color" name="color" value="#3182CE" class="block w-full h-10 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-gray-500 focus:border-gray-500 cursor-pointer">
                </div>
            </div>

            <button type="submit" class="w-full bg-gray-800 dark:bg-gray-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-gray-900 dark:hover:bg-gray-500 focus:outline-none mt-6">
                Salvar Categoria
            </button>
        </form>
    </div>
</div>

<script>
    function toggleBudget() {
        var type = document.getElementById('category_type').value;
        var budgetContainer = document.getElementById('budget_container');
        if (type === 'income') {
            budgetContainer.style.display = 'none';
        } else {
            budgetContainer.style.display = 'block';
        }
    }
</script>

<?php require 'views/layout/footer.php'; ?>
