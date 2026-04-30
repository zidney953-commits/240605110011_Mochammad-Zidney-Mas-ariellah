<?php require 'koneksi.php'; require 'functions.php';
$id=(int)($_POST['id']??0); $idp=(int)($_POST['id_penulis']??0); $idk=(int)($_POST['id_kategori']??0); $judul=trim($_POST['judul']??''); $isi=trim($_POST['isi']??'');
if(!$id||!$idp||!$idk||!$judul||!$isi) json_out(['status'=>'error','message'=>'Data tidak lengkap']);
$old=mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT gambar FROM artikel WHERE id=$id")); $gambar=save_img('gambar','uploads_artikel',false);
if($gambar && $old && file_exists(__DIR__.'/uploads_artikel/'.$old['gambar'])) unlink(__DIR__.'/uploads_artikel/'.$old['gambar']);
$st=mysqli_prepare($koneksi,"UPDATE artikel SET id_penulis=?, id_kategori=?, judul=?, isi=?, gambar=COALESCE(?,gambar) WHERE id=?"); mysqli_stmt_bind_param($st,'iisssi',$idp,$idk,$judul,$isi,$gambar,$id);
if(mysqli_stmt_execute($st)) json_out(['status'=>'success','message'=>'Artikel berhasil diupdate']); json_out(['status'=>'error','message'=>'Gagal update artikel']);
?>
