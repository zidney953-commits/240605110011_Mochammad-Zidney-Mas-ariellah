<?php require 'koneksi.php'; require 'functions.php';
$id=(int)($_POST['id']??0); $cek=mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT COUNT(*) c FROM artikel WHERE id_kategori=$id")); if($cek['c']>0) json_out(['status'=>'error','message'=>'Kategori masih memiliki artikel, tidak dapat dihapus']);
$st=mysqli_prepare($koneksi,"DELETE FROM kategori_artikel WHERE id=?"); mysqli_stmt_bind_param($st,'i',$id); if(mysqli_stmt_execute($st)) json_out(['status'=>'success','message'=>'Kategori berhasil dihapus']); json_out(['status'=>'error','message'=>'Gagal hapus']);
?>
