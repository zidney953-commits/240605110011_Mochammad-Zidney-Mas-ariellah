<?php require 'koneksi.php'; require 'functions.php';
$q=mysqli_query($koneksi,"SELECT * FROM kategori_artikel ORDER BY id DESC"); $data=[]; while($r=mysqli_fetch_assoc($q)) $data[]=$r; json_out(['status'=>'success','data'=>$data]);
?>
