<?php require 'views/layout/header.php'; ?>

<div class="py-6">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-2">Regra 50/30/20</h2>
        <p class="text-sm text-gray-600 dark:text-gray-400">Planejamento financeiro inteligente para organizar seu dinheiro.</p>
    </div>

    <!-- Filtro -->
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

    <?php if ($totalIncomes <= 0): ?>
        <div class="bg-yellow-50 dark:bg-yellow-900 border border-yellow-200 dark:border-yellow-700 rounded-xl p-4 text-center">
            <i class="fas fa-exclamation-triangle text-yellow-500 text-3xl mb-2"></i>
            <p class="text-sm text-yellow-700 dark:text-yellow-300">Você precisa registrar receitas neste mês para visualizar o planejamento 50/30/20.</p>
        </div>
    <?php else: ?>
        <div class="bg-white dark:bg-gray-800 rounded-xl p-5 shadow-sm border border-gray-100 dark:border-gray-700 mb-6 text-center">
            <h3 class="text-sm text-gray-500 dark:text-gray-400">Renda Total do Mês</h3>
            <p class="text-2xl font-bold text-green-500"><?= format_currency($totalIncomes) ?></p>
        </div>

        <div class="space-y-4">
            <!-- 50% Necessidades -->
            <?php
                $perc_needs = $targets['needs'] > 0 ? ($spent['needs'] / $targets['needs']) * 100 : 0;
                $color_needs = $perc_needs > 100 ? 'bg-red-500' : ($perc_needs > 80 ? 'bg-yellow-500' : 'bg-blue-500');
            ?>
            <div class="bg-white dark:bg-gray-800 rounded-xl p-5 shadow-sm border border-gray-100 dark:border-gray-700">
                <div class="flex justify-between items-center mb-2">
                    <h3 class="font-bold text-gray-800 dark:text-white flex items-center">
                        <span class="w-8 h-8 rounded-full bg-blue-100 text-blue-500 flex items-center justify-center mr-2 text-sm">50%</span>
                        Necessidades
                    </h3>
                    <div class="text-right">
                        <p class="text-xs text-gray-500 dark:text-gray-400">Orçamento</p>
                        <p class="font-semibold text-gray-800 dark:text-white"><?= format_currency($targets['needs']) ?></p>
                    </div>
                </div>

                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5 mb-2">
                    <div class="<?= $color_needs ?> h-2.5 rounded-full transition-all duration-500" style="width: <?= min(100, $perc_needs) ?>%"></div>
                </div>

                <div class="flex justify-between text-sm">
                    <span class="text-gray-600 dark:text-gray-400">Gasto: <strong><?= format_currency($spent['needs']) ?></strong></span>
                    <span class="<?= $perc_needs > 100 ? 'text-red-500' : 'text-gray-500' ?>"><?= number_format($perc_needs, 1, ',', '.') ?>%</span>
                </div>
            </div>

            <!-- 30% Desejos -->
            <?php
                $perc_wants = $targets['wants'] > 0 ? ($spent['wants'] / $targets['wants']) * 100 : 0;
                $color_wants = $perc_wants > 100 ? 'bg-red-500' : ($perc_wants > 80 ? 'bg-yellow-500' : 'bg-purple-500');
            ?>
            <div class="bg-white dark:bg-gray-800 rounded-xl p-5 shadow-sm border border-gray-100 dark:border-gray-700">
                <div class="flex justify-between items-center mb-2">
                    <h3 class="font-bold text-gray-800 dark:text-white flex items-center">
                        <span class="w-8 h-8 rounded-full bg-purple-100 text-purple-500 flex items-center justify-center mr-2 text-sm">30%</span>
                        Desejos
                    </h3>
                    <div class="text-right">
                        <p class="text-xs text-gray-500 dark:text-gray-400">Orçamento</p>
                        <p class="font-semibold text-gray-800 dark:text-white"><?= format_currency($targets['wants']) ?></p>
                    </div>
                </div>

                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5 mb-2">
                    <div class="<?= $color_wants ?> h-2.5 rounded-full transition-all duration-500" style="width: <?= min(100, $perc_wants) ?>%"></div>
                </div>

                <div class="flex justify-between text-sm">
                    <span class="text-gray-600 dark:text-gray-400">Gasto: <strong><?= format_currency($spent['wants']) ?></strong></span>
                    <span class="<?= $perc_wants > 100 ? 'text-red-500' : 'text-gray-500' ?>"><?= number_format($perc_wants, 1, ',', '.') ?>%</span>
                </div>
            </div>

            <!-- 20% Investimentos -->
            <?php
                $perc_inv = $targets['investments'] > 0 ? ($spent['investments'] / $targets['investments']) * 100 : 0;
                $color_inv = $perc_inv >= 100 ? 'bg-green-500' : 'bg-yellow-500';
            ?>
            <div class="bg-white dark:bg-gray-800 rounded-xl p-5 shadow-sm border border-gray-100 dark:border-gray-700">
                <div class="flex justify-between items-center mb-2">
                    <h3 class="font-bold text-gray-800 dark:text-white flex items-center">
                        <span class="w-8 h-8 rounded-full bg-green-100 text-green-500 flex items-center justify-center mr-2 text-sm">20%</span>
                        Poupança/Invest.
                    </h3>
                    <div class="text-right">
                        <p class="text-xs text-gray-500 dark:text-gray-400">Meta Mínima</p>
                        <p class="font-semibold text-gray-800 dark:text-white"><?= format_currency($targets['investments']) ?></p>
                    </div>
                </div>

                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5 mb-2">
                    <div class="<?= $color_inv ?> h-2.5 rounded-full transition-all duration-500" style="width: <?= min(100, $perc_inv) ?>%"></div>
                </div>

                <div class="flex justify-between text-sm">
                    <span class="text-gray-600 dark:text-gray-400">Guardado: <strong><?= format_currency($spent['investments']) ?></strong></span>
                    <span class="<?= $perc_inv >= 100 ? 'text-green-500 font-bold' : 'text-gray-500' ?>"><?= number_format($perc_inv, 1, ',', '.') ?>%</span>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require 'views/layout/footer.php'; ?>
