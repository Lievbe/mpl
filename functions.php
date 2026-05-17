<?php
$conn = mysqli_connect("localhost", "root", "", "mlbb");

// ================= QUERY =================
function query($query) {
    global $conn;

    $result = mysqli_query($conn, $query);

    // debug kalau error
    if(!$result){
        die("Query Error: " . mysqli_error($conn));
    }

    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

// ================= TAMBAH =================
function tambah($data){
    global $conn;

    $nickname = htmlspecialchars($data["nickname"]);
    $peran    = htmlspecialchars($data["peran"]);
    $team     = htmlspecialchars($data["team"]);

    // upload gambar
    $gambar = upload();
    if(!$gambar){
        return false;
    }

    $query = "INSERT INTO mpl 
              VALUES ('', '$nickname', '$peran', '$team', '$gambar')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

// ================= UPLOAD =================
function upload(){
    $namaFile = $_FILES['gambar']['name'];
    $tmp      = $_FILES['gambar']['tmp_name'];
    $error    = $_FILES['gambar']['error'];

    // cek apakah ada gambar
    if($error === 4){
        echo "<script>alert('Pilih gambar dulu!');</script>";
        return false;
    }

    // pindahin file
    move_uploaded_file($tmp, 'img/' . $namaFile);

    return $namaFile;
}

// ================= HAPUS =================
function hapus($id){
    global $conn;

    $data = query("SELECT * FROM mpl WHERE id=$id")[0];

    // hapus file gambar
    if(file_exists('img/' . $data['gambar'])){
        unlink('img/' . $data['gambar']);
    }

    mysqli_query($conn, "DELETE FROM mpl WHERE id = $id");

    return mysqli_affected_rows($conn);
}

// ================= EDIT =================
function edit($data){
    global $conn;

    $id       = $data["id"];
    $nickname = htmlspecialchars($data["nickname"]);
    $peran    = htmlspecialchars($data["peran"]);
    $team     = htmlspecialchars($data["team"]);
    $gambarLama = $data["gambarLama"];

    // cek upload baru atau tidak
    if($_FILES['gambar']['error'] === 4){
        $gambar = $gambarLama;
    } else {
        $gambar = upload();
    }

    $query = "UPDATE mpl SET 
                nickname='$nickname',
                peran='$peran',
                team='$team',
                gambar='$gambar'
              WHERE id=$id";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

// ================= CARI =================
function cari($keyword){
    $keyword = htmlspecialchars($keyword);

    $query = "SELECT * FROM mpl 
              WHERE nickname LIKE '%$keyword%' 
              OR peran LIKE '%$keyword%' 
              OR team LIKE '%$keyword%'
              ORDER BY id DESC";
            

    return query($query);
}
?>