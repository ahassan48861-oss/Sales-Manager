<?php 
$page_title = "Dashboard";
$current_page = 'dashboard';
include 'header.php'; 

$user_id = $_SESSION['user_id'];

// KPI Calculations
$total_sales = $pdo->prepare("SELECT COALESCE(SUM(amount), 0) FROM sales WHERE user_id = ?");
$total_sales->execute([$user_id]);
$total_sales = $total_sales->fetchColumn();

$total_expenses = $pdo->prepare("SELECT COALESCE(SUM(amount), 0) FROM expenses WHERE user_id = ?");
$total_expenses->execute([$user_id]);
$total_expenses = $total_expenses->fetchColumn();

$active_customers = $pdo->prepare("SELECT COUNT(*) FROM customers WHERE user_id = ?");
$active_customers->execute([$user_id]);
$active_customers = $active_customers->fetchColumn();

// Recent Data
$stmt = $pdo->prepare("SELECT * FROM sales WHERE user_id = ? ORDER BY date DESC LIMIT 5");
$stmt->execute([$user_id]);
$recent_sales = $stmt->fetchAll();

$stmt = $pdo->prepare("SELECT * FROM expenses WHERE user_id = ? ORDER BY date DESC LIMIT 5");
$stmt->execute([$user_id]);
$recent_expenses = $stmt->fetchAll();

$stmt = $pdo->prepare("SELECT * FROM customers WHERE user_id = ? ORDER BY last_visit DESC LIMIT 5");
$stmt->execute([$user_id]);
$recent_customers = $stmt->fetchAll();
?>
<div class="flex-1 ml-72 p-8">
    <div class="max-w-7xl mx-auto">
        <h1 class="text-4xl font-semibold mb-2">Dashboard</h1>
        <p class="text-slate-600 mb-8">Overview of your business performance this month.</p>

        <!-- KPI Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <div class="bg-white rounded-3xl p-6 shadow card">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-slate-500 text-sm">Total Sales</p>
                        <p class="text-4xl font-semibold mt-2">₹<?= number_format($total_sales, 2) ?></p>
                    </div>
                    <div class="text-3xl">💰</div>
                </div>
                <p class="text-xs text-slate-400 mt-4">vs last month: ₹0.00</p>
            </div>

            <div class="bg-white rounded-3xl p-6 shadow card">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-slate-500 text-sm">Net Profit</p>
                        <p class="text-4xl font-semibold mt-2 text-blue-600">₹<?= number_format($total_sales - $total_expenses, 2) ?></p>
                    </div>
                    <div class="text-3xl">📈</div>
                </div>
                <p class="text-xs text-slate-400 mt-4">vs last month: ₹0.00</p>
            </div>

            <div class="bg-white rounded-3xl p-6 shadow card">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-slate-500 text-sm">Total Expenses</p>
                        <p class="text-4xl font-semibold mt-2">₹<?= number_format($total_expenses, 2) ?></p>
                    </div>
                    <div class="text-3xl">📤</div>
                </div>
                <p class="text-xs text-slate-400 mt-4">vs last month: ₹0.00</p>
            </div>

            <div class="bg-white rounded-3xl p-6 shadow card">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-slate-500 text-sm">Active Customers</p>
                        <p class="text-4xl font-semibold mt-2"><?= $active_customers ?></p>
                    </div>
                    <div class="text-3xl">👥</div>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-10">
            <div class="bg-white rounded-3xl p-8 shadow">
                <h3 class="font-semibold text-lg mb-6">Revenue & Expenses Trend</h3>
                <canvas id="trendChart" height="100"></canvas>
            </div>
            <div class="bg-white rounded-3xl p-8 shadow">
                <h3 class="font-semibold text-lg mb-6">Expense Breakdown</h3>
                <canvas id="expenseBreakdown" height="100"></canvas>
            </div>
        </div>

        <!-- Recent Sections -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-3xl p-8 shadow">
                <h3 class="font-semibold text-lg mb-6">Recent Customers</h3>
                <div class="space-y-6">
                    <?php if(empty($recent_customers)): ?>
                        <p class="text-slate-500 text-center py-8">No recent customers found.</p>
                    <?php else: ?>
                        <?php foreach($recent_customers as $c): ?>
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="font-medium"><?= htmlspecialchars($c['name']) ?></p>
                                <p class="text-sm text-slate-500"><?= htmlspecialchars($c['email'] ?? '') ?></p>
                            </div>
                            <p class="text-emerald-600 font-medium">₹<?= number_format($c['total_spent'] ?? 0, 2) ?></p>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-8 shadow">
                <h3 class="font-semibold text-lg mb-6">Recent Activity</h3>
                <div class="space-y-6">
                    <?php foreach($recent_sales as $s): ?>
                    <div class="flex justify-between">
                        <span class="text-emerald-600">+ ₹<?= number_format($s['amount'], 2) ?></span>
                        <span class="text-sm text-slate-500"><?= htmlspecialchars($s['customer']) ?> • <?= $s['date'] ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="js/app.js"></script>
<script>
    // Trend Chart
    new Chart(document.getElementById('trendChart'), {
        type: 'line',
        data: {
            labels: ['2025-07', '2025-10', '2026-01', '2026-04'],
            datasets: [
                { label: 'Sales', data: [1200, 2500, 1800, 3200], borderColor: '#3b82f6', tension: 0.4 },
                { label: 'Expenses', data: [800, 1100, 950, 1400], borderColor: '#ef4444', tension: 0.4 }
            ]
        },
        options: { plugins: { legend: { position: 'top' } } }
    });

    // Expense Breakdown (Pie)
    new Chart(document.getElementById('expenseBreakdown'), {
        type: 'pie',
        data: {
            labels: ['Rent', 'Marketing', 'Stock', 'Others'],
            datasets: [{ data: [35000, 8500, 15000, 7000], backgroundColor: ['#ef4444', '#f59e0b', '#3b82f6', '#8b5cf6'] }]
        }
    });
</script>
</body>
</html>