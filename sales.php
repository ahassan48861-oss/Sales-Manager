<?php 
$page_title = "Sales";
$current_page = 'sales';
include 'header.php'; 

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM sales WHERE user_id = ? ORDER BY date DESC");
$stmt->execute([$user_id]);
$sales = $stmt->fetchAll();
?>
<div class="flex-1 ml-72 p-8">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-4xl font-semibold">Sales</h1>
            <button onclick="showAddModal('sale')" 
                    class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-3xl font-semibold flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> New Sale
            </button>
        </div>

        <div class="bg-white rounded-3xl shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-slate-50 border-b">
                    <tr>
                        <th class="text-left px-8 py-5 font-medium text-slate-500">Date</th>
                        <th class="text-left px-8 py-5 font-medium text-slate-500">Customer</th>
                        <th class="text-left px-8 py-5 font-medium text-slate-500">Amount</th>
                        <th class="text-left px-8 py-5 font-medium text-slate-500">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php if(empty($sales)): ?>
                        <tr><td colspan="4" class="px-8 py-12 text-center text-slate-400">No sales recorded yet.</td></tr>
                    <?php else: ?>
                        <?php foreach($sales as $sale): ?>
                        <tr class="hover:bg-slate-50">
                            <td class="px-8 py-5"><?= $sale['date'] ?></td>
                            <td class="px-8 py-5"><?= htmlspecialchars($sale['customer']) ?></td>
                            <td class="px-8 py-5 font-medium text-emerald-600">₹<?= number_format($sale['amount'], 2) ?></td>
                            <td class="px-8 py-5">
                                <span class="px-4 py-1 bg-emerald-100 text-emerald-700 text-xs font-medium rounded-full"><?= $sale['status'] ?></span>
                            </td>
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