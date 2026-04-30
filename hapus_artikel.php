<?php require 'koneksi.php'; require 'functions.php';
$id=(int)($_POST['id']??0); $old=mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT gambar FROM artikel WHERE id=$id")); $st=mysqli_prepare($koneksi,"DELETE FROM artikel WHERE id=?"); mysqli_stmt_bind_param($st,'i',$id);
if(mysqli_stmt_execute($st)){ if($old && file_exists(__DIR__.'/uploads_artikel/'.$old['gambar'])) unlink(__DIR__.'/uploads_artikel/'.$old['gambar']); json_out(['status'=>'success','message'=>'Artikel berhasil dihapus']); } json_out(['status'=>'error','message'=>'Gagal hapus']);
?>
