<?php 
require 'functions.php';

$id = $_GET["id"];

// ambil data dari database
$hasil = query("SELECT * FROM mpl WHERE id = $id");

if(count($hasil) == 0){
    echo "Data tidak ditemukan!";
    exit;
}

$mpl = $hasil[0];

// proses edit
if (isset($_POST["submit"])) {
    if (edit($_POST) > 0) {
        echo "<script>
                alert('Data berhasil diganti!');
                document.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>
                alert('Edit gagal!');
                document.location.href = 'index.php';
              </script>";
    } 
} 
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Pemain</title>
</head>
<body>

<h1>Edit Data Pemain</h1>

<form method="post" enctype="multipart/form-data">

    <!-- ID -->
    <input type="hidden" name="id" value="<?php echo $mpl['id']; ?>">

    <!-- GAMBAR LAMA -->
    <input type="hidden" name="gambarLama" value="<?php echo $mpl['gambar']; ?>">

    <p>
        Nama:
        <input type="text" name="nickname" value="<?php echo $mpl['nickname']; ?>">
    </p>

    <p>
        Peran:
        <input type="text" name="peran" value="<?php echo $mpl['peran']; ?>">
    </p>

    <p>
        Team:
        <input type="text" name="team" value="<?php echo $mpl['team']; ?>">
    </p>

    <p>
        Gambar Saat Ini:<br>
        <img src="img/<?php echo $mpl['gambar']; ?>" width="500">
    </p>

    <p>
        Ganti Gambar:
        <input type="file" name="gambar">
    </p>

    <button type="submit" name="submit">Edit Data</button>

</form>

</body>
</html>