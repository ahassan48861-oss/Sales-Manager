<?php 
$page_title = "Inventory";
$current_page = 'inventory';
include 'header.php'; 

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM inventory WHERE user_id = ? ORDER BY item");
$stmt->execute([$user_id]);
$inventory = $stmt->fetchAll();
?>
<div class="flex-1 ml-72 p-8">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-4xl font-semibold">Inventory</h1>
            <button onclick="alert('Add Inventory feature coming soon')" 
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-3xl font-semibold flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> Add Item
            </button>
        </div>

        <div class="bg-white rounded-3xl shadow overflow-hidden">
            <?php if(empty($inventory)): ?>
                <div class="p-12 text-center text-slate-500">
                    No items in inventory yet.
                </div>
            <?php else: ?>
                <table class="w-full">
                    <thead class="bg-slate-50 border-b">
                        <tr>
                            <th class="text-left px-8 py-5">Item</th>
                            <th class="text-left px-8 py-5">Stock</th>
                            <th class="text-right px-8 py-5">Price</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php foreach($inventory as $item): ?>
                        <tr class="hover:bg-slate-50">
                            <td class="px-8 py-5 font-medium"><?= htmlspecialchars($item['item']) ?></td>
                            <td class="px-8 py-5"><?= $item['stock'] ?></td>
                            <td class="px-8 py-5 text-right">₹<?= number_format($item['price'], 2) ?></td>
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