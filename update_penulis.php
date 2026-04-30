<?php require 'koneksi.php'; require 'functions.php';
$id=(int)($_POST['id']??0); $nd=trim($_POST['nama_depan']??''); $nb=trim($_POST['nama_belakang']??''); $un=trim($_POST['user_name']??''); $pw=$_POST['password']??'';
if(!$id||!$nd||!$nb||!$un) json_out(['status'=>'error','message'=>'Data tidak lengkap']);
$old=mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT foto FROM penulis WHERE id=$id")); $foto=save_img('foto','uploads_penulis',false);
if($foto && $old && $old['foto']!='default.png' && file_exists(__DIR__.'/uploads_penulis/'.$old['foto'])) unlink(__DIR__.'/uploads_penulis/'.$old['foto']);
if($pw){ $hash=password_hash($pw,PASSWORD_BCRYPT); $st=mysqli_prepare($koneksi,"UPDATE penulis SET nama_depan=?,nama_belakang=?,user_name=?,password=?,foto=COALESCE(?,foto) WHERE id=?"); mysqli_stmt_bind_param($st,'sssssi',$nd,$nb,$un,$hash,$foto,$id); }
else { $st=mysqli_prepare($koneksi,"UPDATE penulis SET nama_depan=?,nama_belakang=?,user_name=?,foto=COALESCE(?,foto) WHERE id=?"); mysqli_stmt_bind_param($st,'ssssi',$nd,$nb,$un,$foto,$id); }
if(mysqli_stmt_execute($st)) json_out(['status'=>'success','message'=>'Penulis berhasil diupdate']);
json_out(['status'=>'error','message'=>'Gagal update']);
?>
