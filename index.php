<?php
require 'functions.php';

// Ambil semua data siswa
$mpl= query("SELECT * FROM mpl ORDER BY id DESC");

// searching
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
    <title>pemain mpl s17</title>
</head>

<body class="bg-gradient-to-br from-gray-100 via-gray-200 to-gray-300 min-h-screen">
<div class="container mx-auto pt-12 px-6">
    
  <nav class="bg-gradient-to-r from-black via-red-900 to-black shadow-lg border-b border-red-500 mb-8">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        
        <!-- LOGO / TITLE -->
        <h1 class="text-2xl font-bold text-white tracking-wide">
             Daftar Pemain MLBB
        </h1>

        <!-- MENU -->
        <div class="flex items-center gap-6">
            <a href="home.html" class="text-white hover:text-red-400 transition">Home</a>
            <a href="#" class="text-white hover:text-red-400 transition">Pemain</a>
            <a href="#" class="text-white hover:text-red-400 transition">Tim</a>
        </div>

        <!-- SEARCH -->
        <form method="GET" class="flex items-center gap-2 bg-white/10 backdrop-blur-md px-3 py-2 rounded-xl border border-white/20">
            <input 
                type="text" 
                name="keyword" 
                placeholder="Cari pemain..."
                class="px-3 py-1 rounded-md bg-transparent text-white placeholder-gray-300 outline-none w-40"
            >

            <button 
                type="submit"
                class="bg-red-600 hover:bg-red-700 text-white px-4 py-1 rounded-md transition shadow-md"
            >
                Cari
            </button>
        </form>
        </div>
    </div>


<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3">

<?php $i = 1; ?>
<?php foreach($mpl as $row) : ?>

    <div class="w-50 bg-white/80 backdrop-blur-lg border border-white/40 rounded-2xl shadow-xl overflow-hidden hover:scale-105 transition duration-300">

        <!-- Gambar -->
        <img src="img/<?= $row["gambar"]; ?>" 
             class="w-full h-48 object-cover">

        <!-- Isi -->
        <div class=" p-4">

            <!-- Nama -->
            <h2 class="text-xl font-bold text-gray-800 mb-1">
                <?= $row["nickname"]; ?>
            </h2>

            <!-- Lokasi -->
            <p class="text-sm text-gray-500 mb-2">
                📍 <?= $row["peran"]; ?>
            </p>

            <!-- Deskripsi -->
            <p class="text-gray-600 text-sm mb-3 line-clamp-3">
                <?= $row["team"]; ?>
            </p>

        </div>

    </div>

<?php endforeach; ?>

</div>