<?php require 'koneksi.php'; require 'functions.php';
$id=(int)($_GET['id']??0); $st=mysqli_prepare($koneksi,"SELECT id,nama_depan,nama_belakang,user_name,foto FROM penulis WHERE id=?"); mysqli_stmt_bind_param($st,'i',$id); mysqli_stmt_execute($st); $res=mysqli_stmt_get_result($st);
json_out(['status'=>'success','data'=>mysqli_fetch_assoc($res)]);
?>
