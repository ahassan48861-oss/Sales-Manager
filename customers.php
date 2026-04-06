<?php 
$page_title = "Customers";
$current_page = 'customers';
include 'header.php'; 

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM customers WHERE user_id = ? ORDER BY name");
$stmt->execute([$user_id]);
$customers = $stmt->fetchAll();
?>
<div class="flex-1 ml-72 p-8">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-4xl font-semibold">Customers</h1>
            <button onclick="alert('Add Customer feature coming soon')" 
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-3xl font-semibold flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> Add Customer
            </button>
        </div>

        <div class="bg-white rounded-3xl shadow overflow-hidden">
            <?php if(empty($customers)): ?>
                <div class="p-12 text-center">
                    <p class="text-slate-400">No customers found</p>
                    <p class="text-sm text-slate-500 mt-2">Add your first customer to get started.</p>
                </div>
            <?php else: ?>
                <table class="w-full">
                    <thead class="bg-slate-50 border-b">
                        <tr>
                            <th class="text-left px-8 py-5 font-medium text-slate-500">Name</th>
                            <th class="text-left px-8 py-5 font-medium text-slate-500">Email</th>
                            <th class="text-left px-8 py-5 font-medium text-slate-500">Last Visit</th>
                            <th class="text-right px-8 py-5 font-medium text-slate-500">Total Spent</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php foreach($customers as $customer): ?>
                        <tr class="hover:bg-slate-50">
                            <td class="px-8 py-5 font-medium"><?= htmlspecialchars($customer['name']) ?></td>
                            <td class="px-8 py-5 text-slate-600"><?= htmlspecialchars($customer['email'] ?? '—') ?></td>
                            <td class="px-8 py-5 text-slate-600"><?= $customer['last_visit'] ?? '—' ?></td>
                            <td class="px-8 py-5 text-right font-medium text-emerald-600">₹<?= number_format($customer['total_spent'] ?? 0, 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>
<script src="js/app.js"></script>
</body>
</html>