<?php require 'koneksi.php'; require 'functions.php';
$idp=(int)($_POST['id_penulis']??0); $idk=(int)($_POST['id_kategori']??0); $judul=trim($_POST['judul']??''); $isi=trim($_POST['isi']??'');
if(!$idp||!$idk||!$judul||!$isi) json_out(['status'=>'error','message'=>'Semua field wajib diisi']);
$gambar=save_img('gambar','uploads_artikel',true); $tgl=tanggal_indo();
$st=mysqli_prepare($koneksi,"INSERT INTO artikel(id_penulis,id_kategori,judul,isi,gambar,hari_tanggal) VALUES(?,?,?,?,?,?)"); mysqli_stmt_bind_param($st,'iissss',$idp,$idk,$judul,$isi,$gambar,$tgl);
if(mysqli_stmt_execute($st)) json_out(['status'=>'success','message'=>'Artikel berhasil ditambah']); json_out(['status'=>'error','message'=>'Gagal simpan artikel']);
?>
