<?php require 'koneksi.php'; require 'functions.php';
$id=(int)($_POST['id']??0); $nama=trim($_POST['nama_kategori']??''); $ket=trim($_POST['keterangan']??''); if(!$id||!$nama) json_out(['status'=>'error','message'=>'Data tidak lengkap']);
$st=mysqli_prepare($koneksi,"UPDATE kategori_artikel SET nama_kategori=?, keterangan=? WHERE id=?"); mysqli_stmt_bind_param($st,'ssi',$nama,$ket,$id);
if(mysqli_stmt_execute($st)) json_out(['status'=>'success','message'=>'Kategori berhasil diupdate']); json_out(['status'=>'error','message'=>'Gagal update']);
?>
