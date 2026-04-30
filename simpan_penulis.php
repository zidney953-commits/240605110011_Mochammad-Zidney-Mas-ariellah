<?php require 'koneksi.php'; require 'functions.php';
$nd=trim($_POST['nama_depan']??''); $nb=trim($_POST['nama_belakang']??''); $un=trim($_POST['user_name']??''); $pw=$_POST['password']??'';
if(!$nd||!$nb||!$un||!$pw) json_out(['status'=>'error','message'=>'Semua field wajib diisi']);
$foto=save_img('foto','uploads_penulis',false) ?: 'default.png'; $hash=password_hash($pw,PASSWORD_BCRYPT);
$st=mysqli_prepare($koneksi,"INSERT INTO penulis(nama_depan,nama_belakang,user_name,password,foto) VALUES(?,?,?,?,?)"); mysqli_stmt_bind_param($st,'sssss',$nd,$nb,$un,$hash,$foto);
if(mysqli_stmt_execute($st)) json_out(['status'=>'success','message'=>'Penulis berhasil ditambah']);
json_out(['status'=>'error','message'=>'Gagal: username mungkin sudah dipakai']);
?>
