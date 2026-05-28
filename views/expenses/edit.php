<?php require 'views/layout/header.php'; ?>

<div class="py-6">
    <div class="flex items-center mb-6">
        <a href="<?= BASE_URL ?>/expenses" class="text-gray-500 hover:text-gray-800 dark:text-gray-400 dark:hover:text-white mr-4">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Editar Despesa</h2>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
        <form action="<?= BASE_URL ?>/expenses/edit?id=<?= $expense['id'] ?>" method="POST" class="space-y-4">
            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Valor (R$)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <span class="text-gray-500 sm:text-sm">R$</span>
                    </div>
                    <input type="text" name="amount" required value="<?= number_format($expense['amount'], 2, ',', '.') ?>" class="money pl-10 block w-full border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-red-500 focus:border-red-500 sm:text-lg dark:bg-gray-700 dark:text-white py-2" inputmode="numeric">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Descrição</label>
                <input type="text" name="description" required value="<?= htmlspecialchars($expense['description']) ?>" class="block w-full border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-red-500 focus:border-red-500 sm:text-sm dark:bg-gray-700 dark:text-white py-2 px-3">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Data</label>
                    <input type="date" name="expense_date" required value="<?= $expense['expense_date'] ?>" class="block w-full border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-red-500 focus:border-red-500 sm:text-sm dark:bg-gray-700 dark:text-white py-2 px-3">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Categoria</label>
                    <select name="category_id" required class="block w-full border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-red-500 focus:border-red-500 sm:text-sm dark:bg-gray-700 dark:text-white py-2 px-3">
                        <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $expense['category_id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Forma de Pagamento</label>
                <select name="payment_method" class="block w-full border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-red-500 focus:border-red-500 sm:text-sm dark:bg-gray-700 dark:text-white py-2 px-3">
                    <option value="">Opcional...</option>
                    <option value="dinheiro" <?= $expense['payment_method'] == 'dinheiro' ? 'selected' : '' ?>>Dinheiro</option>
                    <option value="cartao_credito" <?= $expense['payment_method'] == 'cartao_credito' ? 'selected' : '' ?>>Cartão de Crédito</option>
                    <option value="cartao_debito" <?= $expense['payment_method'] == 'cartao_debito' ? 'selected' : '' ?>>Cartão de Débito</option>
                    <option value="pix" <?= $expense['payment_method'] == 'pix' ? 'selected' : '' ?>>PIX</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Observações</label>
                <textarea name="observations" rows="2" class="block w-full border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-red-500 focus:border-red-500 sm:text-sm dark:bg-gray-700 dark:text-white py-2 px-3"><?= htmlspecialchars($expense['observations'] ?? '') ?></textarea>
            </div>

            <button type="submit" class="w-full bg-blue-500 text-white font-bold py-3 px-4 rounded-lg hover:bg-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-300 mt-4">
                Atualizar Despesa
            </button>
        </form>
    </div>
</div>

<?php require 'views/layout/footer.php'; ?>
