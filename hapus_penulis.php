<?php require 'koneksi.php'; require 'functions.php';
$id=(int)($_POST['id']??0); $cek=mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT COUNT(*) c FROM artikel WHERE id_penulis=$id"));
if($cek['c']>0) json_out(['status'=>'error','message'=>'Penulis masih memiliki artikel, tidak dapat dihapus']);
$old=mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT foto FROM penulis WHERE id=$id")); $st=mysqli_prepare($koneksi,"DELETE FROM penulis WHERE id=?"); mysqli_stmt_bind_param($st,'i',$id);
if(mysqli_stmt_execute($st)){ if($old && $old['foto']!='default.png' && file_exists(__DIR__.'/uploads_penulis/'.$old['foto'])) unlink(__DIR__.'/uploads_penulis/'.$old['foto']); json_out(['status'=>'success','message'=>'Penulis berhasil dihapus']); }
json_out(['status'=>'error','message'=>'Gagal hapus']);
?>
