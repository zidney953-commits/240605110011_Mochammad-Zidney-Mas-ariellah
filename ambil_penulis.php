<?php require 'koneksi.php'; require 'functions.php';
$q=mysqli_query($koneksi,"SELECT * FROM penulis ORDER BY id DESC"); $data=[];
while($r=mysqli_fetch_assoc($q)){ $r['foto']=$r['foto'] ?: 'default.png'; $data[]=$r; }
json_out(['status'=>'success','data'=>$data]);
?>
