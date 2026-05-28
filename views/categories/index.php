<?php require 'views/layout/header.php'; ?>

<div class="py-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Categorias</h2>
        <a href="<?= BASE_URL ?>/categories/create" class="bg-gray-700 hover:bg-gray-800 text-white p-2 rounded-full shadow w-10 h-10 flex items-center justify-center">
            <i class="fas fa-plus"></i>
        </a>
    </div>

    <!-- Abas (Tabs) simplificadas -->
    <div class="flex mb-4 bg-gray-200 dark:bg-gray-700 p-1 rounded-lg">
        <button onclick="showTab('expenses')" id="tab-expenses" class="flex-1 py-2 rounded-md bg-white dark:bg-gray-800 shadow font-semibold text-sm transition-all text-gray-800 dark:text-white">Despesas</button>
        <button onclick="showTab('incomes')" id="tab-incomes" class="flex-1 py-2 rounded-md font-semibold text-sm text-gray-500 transition-all">Receitas</button>
    </div>

    <!-- Aba Despesas -->
    <div id="content-expenses" class="space-y-3">
        <?php foreach ($categoriesExpense as $cat): ?>
            <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow-sm border border-gray-100 dark:border-gray-700 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-white mr-3" style="background-color: <?= $cat['color'] ?>">
                        <i class="<?= $cat['icon'] ?>"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800 dark:text-white"><?= htmlspecialchars($cat['name']) ?></p>
                        <p class="text-xs text-gray-500">50/30/20: <?= $cat['budget_type'] == 'needs' ? 'Necessidades' : ($cat['budget_type'] == 'wants' ? 'Desejos' : 'Investimento') ?></p>
                    </div>
                </div>
                <form action="<?= BASE_URL ?>/categories/delete" method="POST" onsubmit="return confirm('Excluir esta categoria? Ela não pode ser excluída se estiver em uso.');">
                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                    <input type="hidden" name="id" value="<?= $cat['id'] ?>">
                    <button type="submit" class="text-red-500 hover:text-red-700 p-2"><i class="fas fa-trash"></i></button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Aba Receitas -->
    <div id="content-incomes" class="space-y-3 hidden">
        <?php foreach ($categoriesIncome as $cat): ?>
            <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow-sm border border-gray-100 dark:border-gray-700 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-white mr-3" style="background-color: <?= $cat['color'] ?>">
                        <i class="<?= $cat['icon'] ?>"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800 dark:text-white"><?= htmlspecialchars($cat['name']) ?></p>
                    </div>
                </div>
                <form action="<?= BASE_URL ?>/categories/delete" method="POST" onsubmit="return confirm('Excluir esta categoria? Ela não pode ser excluída se estiver em uso.');">
                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                    <input type="hidden" name="id" value="<?= $cat['id'] ?>">
                    <button type="submit" class="text-red-500 hover:text-red-700 p-2"><i class="fas fa-trash"></i></button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
function showTab(tab) {
    if (tab === 'expenses') {
        document.getElementById('content-expenses').classList.remove('hidden');
        document.getElementById('content-incomes').classList.add('hidden');

        document.getElementById('tab-expenses').classList.add('bg-white', 'dark:bg-gray-800', 'shadow', 'text-gray-800', 'dark:text-white');
        document.getElementById('tab-expenses').classList.remove('text-gray-500');

        document.getElementById('tab-incomes').classList.remove('bg-white', 'dark:bg-gray-800', 'shadow', 'text-gray-800', 'dark:text-white');
        document.getElementById('tab-incomes').classList.add('text-gray-500');
    } else {
        document.getElementById('content-incomes').classList.remove('hidden');
        document.getElementById('content-expenses').classList.add('hidden');

        document.getElementById('tab-incomes').classList.add('bg-white', 'dark:bg-gray-800', 'shadow', 'text-gray-800', 'dark:text-white');
        document.getElementById('tab-incomes').classList.remove('text-gray-500');

        document.getElementById('tab-expenses').classList.remove('bg-white', 'dark:bg-gray-800', 'shadow', 'text-gray-800', 'dark:text-white');
        document.getElementById('tab-expenses').classList.add('text-gray-500');
    }
}
</script>

<?php require 'views/layout/footer.php'; ?>
