<?php require 'koneksi.php'; require 'functions.php';
$sql="SELECT a.*, CONCAT(p.nama_depan,' ',p.nama_belakang) nama_penulis, k.nama_kategori FROM artikel a JOIN penulis p ON a.id_penulis=p.id JOIN kategori_artikel k ON a.id_kategori=k.id ORDER BY a.id DESC";
$q=mysqli_query($koneksi,$sql); $data=[]; while($r=mysqli_fetch_assoc($q)) $data[]=$r; json_out(['status'=>'success','data'=>$data]);
?>
