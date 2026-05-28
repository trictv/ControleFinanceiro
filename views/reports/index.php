<?php require 'views/layout/header.php'; ?>

<div class="py-6">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-2">Relatórios</h2>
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

    <?php if (empty($expensesByCategory)): ?>
        <div class="text-center py-10 text-gray-500 dark:text-gray-400">
            <i class="fas fa-chart-bar text-4xl mb-3"></i>
            <p>Sem dados suficientes para gerar relatórios neste mês.</p>
        </div>
    <?php else: ?>
        <div class="bg-white dark:bg-gray-800 rounded-xl p-5 shadow-sm border border-gray-100 dark:border-gray-700 mb-6">
            <h3 class="font-bold text-gray-800 dark:text-white mb-4">Despesas por Categoria</h3>
            <canvas id="expensesChart" width="400" height="400"></canvas>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl p-5 shadow-sm border border-gray-100 dark:border-gray-700">
            <h3 class="font-bold text-gray-800 dark:text-white mb-4">Detalhamento</h3>
            <div class="space-y-3">
                <?php
                $total = array_sum(array_column($expensesByCategory, 'total'));
                foreach ($expensesByCategory as $cat):
                    $perc = $total > 0 ? ($cat['total'] / $total) * 100 : 0;
                ?>
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-700 dark:text-gray-300 flex items-center">
                                <span class="w-3 h-3 rounded-full mr-2" style="background-color: <?= $cat['color'] ?>;"></span>
                                <?= htmlspecialchars($cat['name']) ?>
                            </span>
                            <span class="font-semibold text-gray-800 dark:text-white"><?= format_currency($cat['total']) ?></span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-1.5">
                            <div class="h-1.5 rounded-full" style="width: <?= $perc ?>%; background-color: <?= $cat['color'] ?>;"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <?php
            $labels = [];
            $data = [];
            $colors = [];
            foreach ($expensesByCategory as $cat) {
                $labels[] = $cat['name'];
                $data[] = $cat['total'];
                $colors[] = $cat['color'];
            }
        ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const ctx = document.getElementById('expensesChart').getContext('2d');
                const isDarkMode = document.documentElement.classList.contains('dark');
                const textColor = isDarkMode ? '#e2e8f0' : '#4a5568';

                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: <?= json_encode($labels) ?>,
                        datasets: [{
                            data: <?= json_encode($data) ?>,
                            backgroundColor: <?= json_encode($colors) ?>,
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    color: textColor,
                                    padding: 20,
                                    usePointStyle: true
                                }
                            }
                        },
                        cutout: '70%'
                    }
                });
            });
        </script>
    <?php endif; ?>
</div>

<?php require 'views/layout/footer.php'; ?>
