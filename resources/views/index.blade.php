<?php
// Database connection
$host = 'localhost';
$dbname = 'money_tracker';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_transaction'])) {
        $description = $_POST['description'];
        $amount = $_POST['amount'];
        $category = $_POST['category'];
        $type = $_POST['type'];
        
        $stmt = $pdo->prepare("INSERT INTO transactions (description, amount, category, type, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$description, $amount, $category, $type]);
        
        header("Location: index.php");
        exit();
    }
}

// Fetch transactions
$transactions = $pdo->query("SELECT * FROM transactions ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

// Calculate totals
$totalIncome = $pdo->query("SELECT SUM(amount) FROM transactions WHERE type = 'income'")->fetchColumn() ?? 0;
$totalExpense = $pdo->query("SELECT SUM(amount) FROM transactions WHERE type = 'expense'")->fetchColumn() ?? 0;
$balance = $totalIncome - $totalExpense;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Money Tracker - PHP & MySQL</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .slide-in { animation: slideIn 0.3s ease-out; }
        @keyframes slideIn {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
    <div class="container mx-auto px-4 py-8 max-w-6xl">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-gray-800 mb-2">💰 Money Tracker</h1>
            <p class="text-gray-600">Kelola keuangan Anda dengan PHP & MySQL</p>
        </div>

        <!-- Balance Card -->
        <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
            <div class="text-center">
                <h2 class="text-lg font-medium text-gray-600 mb-2">Saldo Saat Ini</h2>
                <div class="text-4xl font-bold text-gray-800">Rp <?= number_format($balance, 0, ',', '.') ?></div>
            </div>
            <div class="grid grid-cols-2 gap-4 mt-6">
                <div class="bg-green-50 rounded-xl p-4 text-center">
                    <div class="text-green-600 font-semibold">Pemasukan</div>
                    <div class="text-2xl font-bold text-green-700">Rp <?= number_format($totalIncome, 0, ',', '.') ?></div>
                </div>
                <div class="bg-red-50 rounded-xl p-4 text-center">
                    <div class="text-red-600 font-semibold">Pengeluaran</div>
                    <div class="text-2xl font-bold text-red-700">Rp <?= number_format($totalExpense, 0, ',', '.') ?></div>
                </div>
            </div>
        </div>

        <!-- Add Transaction Form -->
    <form method="POST" action="{{ route('transactions.store') }}" class="space-y-4">
    @csrf
        <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
            <h3 class="text-xl font-semibold text-gray-800 mb-4">Tambah Transaksi Baru</h3>
            <form method="POST" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                        <input type="text" name="description" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                               placeholder="Contoh: Gaji bulanan">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah (Rp)</label>
                        <input type="number" name="amount" required min="1"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                               placeholder="0">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                    <select name="category" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Pilih kategori</option>
                        <option value="Makanan">🍽️ Makanan</option>
                        <option value="Transport">🚗 Transport</option>
                        <option value="Belanja">🛒 Belanja</option>
                        <option value="Hiburan">🎬 Hiburan</option>
                        <option value="Kesehatan">🏥 Kesehatan</option>
                        <option value="Gaji">💼 Gaji</option>
                        <option value="Bonus">🎁 Bonus</option>
                        <option value="Lainnya">📝 Lainnya</option>
                    </select>
                </div>
                <div class="flex gap-4">
                    <button type="submit" name="add_transaction" value="income"
                            class="flex-1 bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-6 rounded-lg">
                        ➕ Tambah Pemasukan
                    </button>
                    <button type="submit" name="add_transaction" value="expense"
                            class="flex-1 bg-red-600 hover:bg-red-700 text-white font-semibold py-3 px-6 rounded-lg">
                        ➖ Tambah Pengeluaran
                    </button>
                </div>
            </form>
        </div>
        </form>

        <!-- Transaction History -->
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <h3 class="text-xl font-semibold text-gray-800 mb-4">Riwayat Transaksi</h3>
            
            <?php if (empty($transactions)): ?>
                <div class="text-center text-gray-500 py-8">
                    Belum ada transaksi. Mulai tambahkan transaksi pertama Anda!
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b">
                                <th class="text-left py-3 px-4">Tanggal</th>
                                <th class="text-left py-3 px-4">Deskripsi</th>
                                <th class="text-left py-3 px-4">Kategori</th>
                                <th class="text-left py-3 px-4">Jumlah</th>
                                <th class="text-left py-3 px-4">Tipe</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transactions as $transaction): ?>
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="py-3 px-4"><?= date('d/m/Y', strtotime($transaction['created_at'])) ?></td>
                                    <td class="py-3 px-4"><?= htmlspecialchars($transaction['description']) ?></td>
                                    <td class="py-3 px-4"><?= htmlspecialchars($transaction['category']) ?></td>
                                    <td class="py-3 px-4 font-semibold <?= $transaction['type'] === 'income' ? 'text-green-600' : 'text-red-600' ?>">
                                        Rp <?= number_format($transaction['amount'], 0, ',', '.') ?>
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold <?= $transaction['type'] === 'income' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                                            <?= ucfirst($transaction['type']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
            <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                <h4 class="font-semibold text-gray-800 mb-2">Total Transaksi</h4>
                <p class="text-3xl font-bold text-blue-600"><?= count($transactions) ?></p>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                <h4 class="font-semibold text-gray-800 mb-2">Kategori Aktif</h4>
                <p class="text-3xl font-bold text-purple-600">
                    <?= count(array_unique(array_column($transactions, 'category'))) ?>
                </p>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                <h4 class="font-semibold text-gray-800 mb-2">Rata-rata Transaksi</h4>
                <p class="text-3xl font-bold text-green-600">
                    Rp <?= count($transactions) > 0 ? number_format(array_sum(array_column($transactions, 'amount')) / count($transactions), 0, ',', '.') : 0 ?>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
