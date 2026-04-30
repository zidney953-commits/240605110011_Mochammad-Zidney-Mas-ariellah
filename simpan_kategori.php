<?php require 'koneksi.php'; require 'functions.php';
$nama=trim($_POST['nama_kategori']??''); $ket=trim($_POST['keterangan']??''); if(!$nama) json_out(['status'=>'error','message'=>'Nama kategori wajib diisi']);
$st=mysqli_prepare($koneksi,"INSERT INTO kategori_artikel(nama_kategori,keterangan) VALUES(?,?)"); mysqli_stmt_bind_param($st,'ss',$nama,$ket);
if(mysqli_stmt_execute($st)) json_out(['status'=>'success','message'=>'Kategori berhasil ditambah']); json_out(['status'=>'error','message'=>'Gagal: nama kategori mungkin sudah ada']);
?>
