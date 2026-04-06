<?php 
$page_title = "Expenses";
$current_page = 'expenses';
include 'header.php'; 

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM expenses WHERE user_id = ? ORDER BY date DESC");
$stmt->execute([$user_id]);
$expenses = $stmt->fetchAll();
?>
<div class="flex-1 ml-72 p-8">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-4xl font-semibold">Expenses</h1>
            <button onclick="showAddModal('expense')" 
                    class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-3xl font-semibold flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> New Expense
            </button>
        </div>

        <div class="bg-white rounded-3xl shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-slate-50 border-b">
                    <tr>
                        <th class="text-left px-8 py-5 font-medium text-slate-500">Date</th>
                        <th class="text-left px-8 py-5 font-medium text-slate-500">Category</th>
                        <th class="text-left px-8 py-5 font-medium text-slate-500">Amount</th>
                        <th class="text-left px-8 py-5 font-medium text-slate-500">Note</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php if(empty($expenses)): ?>
                        <tr><td colspan="4" class="px-8 py-12 text-center text-slate-400">No expenses recorded yet.</td></tr>
                    <?php else: ?>
                        <?php foreach($expenses as $exp): ?>
                        <tr class="hover:bg-slate-50">
                            <td class="px-8 py-5"><?= $exp['date'] ?></td>
                            <td class="px-8 py-5"><?= htmlspecialchars($exp['category']) ?></td>
                            <td class="px-8 py-5 font-medium text-red-600">- ₹<?= number_format($exp['amount'], 2) ?></td>
                            <td class="px-8 py-5 text-slate-600"><?= htmlspecialchars($exp['note'] ?? '') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="js/app.js"></script>
</body>
</html>