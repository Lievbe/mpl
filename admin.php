<?php
require 'functions.php';

// ambil semua data
$mpl = query("SELECT * FROM mpl ORDER BY id DESC");

// total data
$total = count($mpl);

// chart (berdasarkan role)
$dataChart = query("
    SELECT peran, COUNT(*) as jumlah 
    FROM mpl 
    GROUP BY peran
");

$chartData = [];
foreach($dataChart as $d){
    $chartData[] = [
        "peran" => $d['peran'],
        "jumlah" => (int)$d['jumlah']
    ];
}

// search
if(isset($_GET['keyword']) && $_GET['keyword'] != ''){
    $mpl = cari($_GET['keyword']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<title>Admin Panel</title>
</head>

<body class="bg-gradient-to-br from-gray-100 via-gray-200 to-gray-300 min-h-screen">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <div class="w-64 bg-white shadow-lg p-6 hidden md:block">
        <h2 class="text-2xl font-bold mb-8 text-blue-600">Admin Panel</h2>

        <nav class="flex flex-col gap-3">
            <a href="admin.php" class="bg-blue-100 text-blue-600 px-4 py-2 rounded-lg font-semibold">
                Dashboard
            </a>

            <a href="tambah.php" class="hover:bg-gray-100 px-4 py-2 rounded-lg">
                + Tambah Data
            </a>

            <a href="index.php" class="hover:bg-gray-100 px-4 py-2 rounded-lg">
                User View
            </a>
        </nav>
    </div>

    <!-- CONTENT -->
    <div class="flex-1 p-6">

        <!-- HEADER -->
        <div class="bg-white/70 backdrop-blur-xl border border-white/40 shadow-2xl rounded-3xl p-8 mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-4">
                Admin MPL Dashboard
            </h1>

            <!-- SEARCH -->
            <form method="GET" class="flex gap-3">
                <input type="text" name="keyword" placeholder="Cari pemain..."
                    class="px-4 py-2 border rounded-lg w-64">
                <button type="submit"
                    class="bg-blue-500 text-white px-4 py-2 rounded-lg">
                    Cari
                </button>
            </form>
        </div>

        <!-- STATS -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

            <div class="bg-white p-6 rounded-2xl shadow">
                <p class="text-gray-500 text-sm">Total Player</p>
                <h2 class="text-3xl font-bold text-blue-600"><?= $total; ?></h2>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow">
                <p class="text-gray-500 text-sm">Data Ditampilkan</p>
                <h2 class="text-3xl font-bold text-green-600"><?= count($mpl); ?></h2>
            </div>

            <div class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white p-6 rounded-2xl shadow">
                <p class="text-sm">Aksi Cepat</p>
                <a href="tambah.php" class="block mt-2 bg-white text-blue-600 px-4 py-2 rounded-lg text-center">
                    + Tambah Data
                </a>
            </div>

        </div>

        <!-- CARD -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">

        <?php foreach($mpl as $row): ?>
            <div class="bg-white/80 backdrop-blur-lg border border-white/40 rounded-2xl shadow-xl overflow-hidden hover:scale-105 transition">

                <!-- Gambar -->
                <img src="img/<?= $row["gambar"]; ?>" class="w-full h-48 object-cover">

                <!-- Isi -->
                <div class="p-4">
                    <h2 class="text-xl font-bold text-gray-800">
                        <?= $row["nickname"]; ?>
                    </h2>

                    <p class="text-sm text-gray-500 mb-2">
                        🎮 <?= $row["peran"]; ?>
                    </p>

                    <p class="text-gray-600 text-sm mb-3">
                        <?= $row["team"]; ?>
                    </p>

                    <!-- Tombol -->
                    <div class="flex gap-2">
                        <a href="edit.php?id=<?= $row['id']; ?>"
                        class="flex-1 text-center bg-yellow-400 hover:bg-yellow-500 text-white py-2 rounded-lg text-sm">
                            Edit
                        </a>

                        <a href="hapus.php?id=<?= $row['id']; ?>"
                        onclick="return confirm('Yakin hapus?')"
                        class="flex-1 text-center bg-red-500 hover:bg-red-600 text-white py-2 rounded-lg text-sm">
                            Hapus
                        </a>
                    </div>
                </div>

            </div>
        <?php endforeach; ?>

        </div>

    </div>

</div>

</body>
</html>