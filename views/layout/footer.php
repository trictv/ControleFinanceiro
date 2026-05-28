    </main>

    <?php if (isset($_SESSION['user_id'])): ?>
    <nav class="fixed bottom-0 w-full bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 bottom-nav z-50">
        <div class="flex justify-around items-center h-16 max-w-md mx-auto">
            <a href="<?= BASE_URL ?>/" class="flex flex-col items-center justify-center w-full text-gray-500 hover:text-primary dark:text-gray-400 dark:hover:text-primary <?= $_SERVER['REQUEST_URI'] == '/' || $_SERVER['REQUEST_URI'] == '' ? 'text-primary dark:text-primary' : '' ?>">
                <i class="fas fa-home text-xl mb-1"></i>
                <span class="text-xs">Início</span>
            </a>
            <a href="<?= BASE_URL ?>/expenses" class="flex flex-col items-center justify-center w-full text-gray-500 hover:text-red-500 dark:text-gray-400 dark:hover:text-red-400 <?= strpos($_SERVER['REQUEST_URI'], '/expenses') !== false ? 'text-red-500 dark:text-red-400' : '' ?>">
                <i class="fas fa-arrow-down text-xl mb-1"></i>
                <span class="text-xs">Despesas</span>
            </a>
            <div class="flex flex-col items-center justify-center w-full relative -top-5">
                <button onclick="document.getElementById('addMenu').classList.toggle('hidden')" class="bg-primary text-white rounded-full w-14 h-14 flex items-center justify-center shadow-lg hover:bg-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-300 transition-transform transform active:scale-95">
                    <i class="fas fa-plus text-2xl"></i>
                </button>

                <div id="addMenu" class="hidden absolute bottom-16 left-1/2 transform -translate-x-1/2 bg-white dark:bg-gray-800 rounded-lg shadow-xl border border-gray-100 dark:border-gray-700 w-48 py-2">
                    <a href="<?= BASE_URL ?>/incomes/create" class="block px-4 py-2 text-sm text-green-600 dark:text-green-400 hover:bg-gray-50 dark:hover:bg-gray-700"><i class="fas fa-plus-circle mr-2"></i> Nova Receita</a>
                    <a href="<?= BASE_URL ?>/expenses/create" class="block px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-gray-50 dark:hover:bg-gray-700"><i class="fas fa-minus-circle mr-2"></i> Nova Despesa</a>
                    <a href="<?= BASE_URL ?>/goals/create" class="block px-4 py-2 text-sm text-blue-600 dark:text-blue-400 hover:bg-gray-50 dark:hover:bg-gray-700"><i class="fas fa-bullseye mr-2"></i> Nova Meta</a>
                </div>
            </div>
            <a href="<?= BASE_URL ?>/budget" class="flex flex-col items-center justify-center w-full text-gray-500 hover:text-purple-500 dark:text-gray-400 dark:hover:text-purple-400 <?= strpos($_SERVER['REQUEST_URI'], '/budget') !== false ? 'text-purple-500 dark:text-purple-400' : '' ?>">
                <i class="fas fa-chart-pie text-xl mb-1"></i>
                <span class="text-xs">50/30/20</span>
            </a>
            <a href="<?= BASE_URL ?>/profile" class="flex flex-col items-center justify-center w-full text-gray-500 hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-200 <?= strpos($_SERVER['REQUEST_URI'], '/profile') !== false ? 'text-gray-800 dark:text-gray-200' : '' ?>">
                <i class="fas fa-user text-xl mb-1"></i>
                <span class="text-xs">Perfil</span>
            </a>
        </div>
    </nav>
    <script>
        // Close floating menu when clicking outside
        document.addEventListener('click', function(event) {
            var isClickInside = document.getElementById('addMenu').contains(event.target) || event.target.closest('button');
            if (!isClickInside) {
                document.getElementById('addMenu').classList.add('hidden');
            }
        });
    </script>
    <?php endif; ?>

    <script>
        // Helper para formatar moeda nos inputs
        document.querySelectorAll('.money').forEach(function(el) {
            el.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                value = (value/100).toFixed(2) + '';
                value = value.replace(".", ",");
                value = value.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
                e.target.value = value;
            });
        });
    </script>
</body>
</html>
