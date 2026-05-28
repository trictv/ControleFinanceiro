<?php require 'views/layout/header.php'; ?>

<div class="py-6">
    <!-- Resumo -->
    <div class="bg-primary rounded-xl p-6 text-white shadow-lg mb-6">
        <h3 class="text-sm font-medium opacity-80">Saldo Atual</h3>
        <h1 class="text-3xl font-bold mt-1"><?= format_currency($balance) ?></h1>

        <div class="flex justify-between mt-6 pt-4 border-t border-blue-400">
            <div>
                <p class="text-xs opacity-80"><i class="fas fa-arrow-up mr-1 text-green-300"></i> Receitas</p>
                <p class="font-semibold"><?= format_currency($totalIncomes) ?></p>
            </div>
            <div class="text-right">
                <p class="text-xs opacity-80"><i class="fas fa-arrow-down mr-1 text-red-300"></i> Despesas</p>
                <p class="font-semibold"><?= format_currency($totalExpenses) ?></p>
            </div>
        </div>
    </div>

    <!-- Economia Mensal -->
    <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow-sm border border-gray-100 dark:border-gray-700 mb-6 flex items-center justify-between">
        <div>
            <h4 class="text-sm text-gray-500 dark:text-gray-400">Economia no Mês</h4>
            <p class="text-lg font-bold text-green-500"><?= format_currency($savedAmount) ?></p>
        </div>
        <div class="w-16 h-16 rounded-full border-4 border-green-500 flex items-center justify-center">
            <span class="text-sm font-bold text-green-500"><?= $savedPercentage ?>%</span>
        </div>
    </div>

    <!-- Últimas Movimentações -->
    <div class="mb-4 flex justify-between items-end">
        <h2 class="text-lg font-bold text-gray-800 dark:text-white">Últimas Movimentações</h2>
    </div>

    <div class="space-y-3">
        <?php if (empty($recentTransactions)): ?>
            <div class="text-center py-6 text-gray-500 dark:text-gray-400">
                <i class="fas fa-inbox text-3xl mb-2"></i>
                <p>Nenhuma movimentação neste mês.</p>
            </div>
        <?php else: ?>
            <?php foreach ($recentTransactions as $transaction): ?>
                <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow-sm border border-gray-100 dark:border-gray-700 flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-white mr-3" style="background-color: <?= $transaction['category_color'] ?? ($transaction['type'] == 'expense' ? '#F56565' : '#48BB78') ?>">
                            <i class="<?= $transaction['category_icon'] ?? 'fas fa-tag' ?>"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800 dark:text-white"><?= htmlspecialchars($transaction['description']) ?></p>
                            <p class="text-xs text-gray-500 dark:text-gray-400"><?= format_date($transaction['expense_date']) ?> • <?= htmlspecialchars($transaction['category_name'] ?? 'Categoria') ?></p>
                        </div>
                    </div>
                    <div class="text-right">
                        <?php if ($transaction['type'] == 'expense'): ?>
                            <p class="font-bold text-red-500">- <?= format_currency($transaction['amount']) ?></p>
                        <?php else: ?>
                            <p class="font-bold text-green-500">+ <?= format_currency($transaction['amount']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php require 'views/layout/footer.php'; ?>
