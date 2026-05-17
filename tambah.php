<?php
require 'functions.php';

if (isset($_POST["submit"])) {
    if (tambah($_POST) > 0) {
        echo "<script>
                alert('Data berhasil ditambahkan!');
                document.location.href ='index.php';
              </script>";
    } else {
        echo "<script>
                alert('Insert Gagal!');
                document location.href ='index.php';
              </script>";
    }  
}
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data </title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gradient-to-br from-gray-100 via-gray-200 to-gray-300 min-h-screen flex items-center justify-center">

<div class="w-full max-w-xl">

    <form action="" method="post" enctype="multipart/form-data"
          class="bg-white/70 backdrop-blur-xl border border-white/40 shadow-2xl rounded-3xl p-8">

        <h2 class="text-3xl font-bold mb-6 text-gray-800 text-center">
             Tambah Data Rekreasi
        </h2>

        <ul class="space-y-5">

            <li>
                <label for="nickname" class="block text-sm font-semibold text-gray-700 mb-1">Nama:</label>
                <input type="text" name="nickname" id="nickname"
                    class="w-full px-4 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-400 outline-none">
            </li>

            <li>
                <label for="peran" class="block text-sm font-semibold text-gray-700 mb-1">peran:</label>
                <input type="text" name="peran" id="peran"
                    class="w-full px-4 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-400 outline-none">
            </li>

            <li>
                <label for="team" class="block text-sm font-semibold text-gray-700 mb-1">team:</label>
                <input type="text" name="team" id="team"
                    class="w-full px-4 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-400 outline-none">
            </li>

            <li>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Gambar:</label>
                <input type="file" name="gambar"
                    class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 
                           file:rounded-lg file:border-0 file:text-white 
                           file:bg-blue-600 hover:file:bg-blue-700">
            </li>

            <li>
                <button type="submit" name="submit"
                    class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 
                           hover:scale-105 text-white py-3 rounded-xl font-semibold 
                           shadow-lg transition duration-300">
                    Tambahkan Data
                </button>
            </li>

        </ul>

    </form>

</div>

</body>
</html>