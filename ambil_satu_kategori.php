<?php require 'koneksi.php'; require 'functions.php';
$id=(int)($_GET['id']??0); $st=mysqli_prepare($koneksi,"SELECT * FROM kategori_artikel WHERE id=?"); mysqli_stmt_bind_param($st,'i',$id); mysqli_stmt_execute($st); json_out(['status'=>'success','data'=>mysqli_fetch_assoc(mysqli_stmt_get_result($st))]);
?>
