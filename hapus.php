<?php
require 'functions.php';

$id = $_GET["id"]; // ambil id dari URL

if(hapus($id) > 0){
    echo "<script>
            alert('Data berhasil dihapus!');
            document.location.href ='index.php';
          </script>";
} else {
    echo "<script>
            alert('Data dihapus!');
            document.location.href ='index.php';
          </script>";
}
