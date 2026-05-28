<?php require 'views/layout/header.php'; ?>

<div class="py-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Objetivos</h2>
        <a href="<?= BASE_URL ?>/goals/create" class="bg-blue-500 hover:bg-blue-600 text-white p-2 rounded-full shadow w-10 h-10 flex items-center justify-center">
            <i class="fas fa-plus"></i>
        </a>
    </div>

    <div class="space-y-4">
        <?php if (empty($goals)): ?>
            <div class="text-center py-10 text-gray-500 dark:text-gray-400">
                <i class="fas fa-bullseye text-4xl mb-3"></i>
                <p>Você ainda não tem objetivos definidos.</p>
                <a href="<?= BASE_URL ?>/goals/create" class="text-primary mt-2 inline-block">Criar meu primeiro objetivo</a>
            </div>
        <?php else: ?>
            <?php foreach ($goals as $goal): ?>
                <?php
                    $percent = $goal['target_amount'] > 0 ? min(100, ($goal['saved_amount'] / $goal['target_amount']) * 100) : 0;
                    $remaining = max(0, $goal['target_amount'] - $goal['saved_amount']);
                ?>
                <div class="bg-white dark:bg-gray-800 rounded-xl p-5 shadow-sm border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center mb-3">
                        <div class="w-12 h-12 rounded-full bg-blue-100 dark:bg-blue-900 text-blue-500 dark:text-blue-300 flex items-center justify-center text-xl mr-4">
                            <i class="<?= htmlspecialchars($goal['icon']) ?>"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-gray-800 dark:text-white"><?= htmlspecialchars($goal['name']) ?></h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Prazo: <?= format_date($goal['deadline_date']) ?></p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-gray-500 dark:text-gray-400">Objetivo</p>
                            <p class="font-bold text-gray-800 dark:text-white"><?= format_currency($goal['target_amount']) ?></p>
                        </div>
                    </div>

                    <div class="mb-2 flex justify-between text-sm">
                        <span class="text-primary font-semibold"><?= format_currency($goal['saved_amount']) ?></span>
                        <span class="text-gray-500 dark:text-gray-400">Falta <?= format_currency($remaining) ?></span>
                    </div>

                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
                        <div class="bg-blue-500 h-2.5 rounded-full" style="width: <?= $percent ?>%"></div>
                    </div>
                    <div class="mt-1 text-right text-xs text-gray-500 dark:text-gray-400">
                        <?= number_format($percent, 1, ',', '.') ?>% Concluído
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php require 'views/layout/footer.php'; ?>
