<?php require 'views/layout/header.php'; ?>

<div class="py-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Despesas</h2>
        <a href="<?= BASE_URL ?>/expenses/create" class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-full shadow w-10 h-10 flex items-center justify-center">
            <i class="fas fa-plus"></i>
        </a>
    </div>

    <!-- Filtro Mês/Ano (Simplificado) -->
    <div class="bg-white dark:bg-gray-800 rounded-lg p-3 shadow-sm border border-gray-100 dark:border-gray-700 mb-6 flex justify-between items-center">
        <a href="?month=<?= $month == 1 ? 12 : $month - 1 ?>&year=<?= $month == 1 ? $year - 1 : $year ?>" class="text-gray-500 hover:text-primary p-2">
            <i class="fas fa-chevron-left"></i>
        </a>
        <span class="font-semibold text-gray-700 dark:text-gray-300">
            <?= date('M Y', mktime(0, 0, 0, $month, 1, $year)) ?>
        </span>
        <a href="?month=<?= $month == 12 ? 1 : $month + 1 ?>&year=<?= $month == 12 ? $year + 1 : $year ?>" class="text-gray-500 hover:text-primary p-2">
            <i class="fas fa-chevron-right"></i>
        </a>
    </div>

    <div class="space-y-3">
        <?php if (empty($expenses)): ?>
            <div class="text-center py-10 text-gray-500 dark:text-gray-400">
                <i class="fas fa-receipt text-4xl mb-3"></i>
                <p>Nenhuma despesa registrada neste mês.</p>
            </div>
        <?php else: ?>
            <?php foreach ($expenses as $expense): ?>
                <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow-sm border border-gray-100 dark:border-gray-700 relative group">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center text-white mr-3" style="background-color: <?= $expense['category_color'] ?? '#F56565' ?>">
                                <i class="<?= $expense['category_icon'] ?? 'fas fa-tag' ?>"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800 dark:text-white"><?= htmlspecialchars($expense['description']) ?></p>
                                <p class="text-xs text-gray-500 dark:text-gray-400"><?= format_date($expense['expense_date']) ?> • <?= htmlspecialchars($expense['category_name']) ?></p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-red-500">- <?= format_currency($expense['amount']) ?></p>
                        </div>
                    </div>
                    <!-- Ações Edit/Delete -->
                    <div class="mt-3 pt-3 border-t border-gray-100 dark:border-gray-700 flex justify-end space-x-3 text-sm">
                        <a href="<?= BASE_URL ?>/expenses/edit?id=<?= $expense['id'] ?>" class="text-blue-500 hover:text-blue-700"><i class="fas fa-edit"></i> Editar</a>
                        <form action="<?= BASE_URL ?>/expenses/delete" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir esta despesa?');" class="inline">
                            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                            <input type="hidden" name="id" value="<?= $expense['id'] ?>">
                            <button type="submit" class="text-red-500 hover:text-red-700"><i class="fas fa-trash"></i> Excluir</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php require 'views/layout/footer.php'; ?>
