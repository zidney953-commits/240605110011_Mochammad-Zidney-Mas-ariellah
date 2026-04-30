<?php
function json_out($arr){ header('Content-Type: application/json'); echo json_encode($arr); exit; }
function e($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
function valid_img($field, $required=false){
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        if ($required) json_out(['status'=>'error','message'=>'File gambar wajib diupload']);
        return null;
    }
    if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) json_out(['status'=>'error','message'=>'Upload gagal']);
    if ($_FILES[$field]['size'] > 2 * 1024 * 1024) json_out(['status'=>'error','message'=>'Ukuran file maksimal 2 MB']);
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($_FILES[$field]['tmp_name']);
    $exts = ['image/jpeg'=>'jpg','image/png'=>'png','image/gif'=>'gif','image/webp'=>'webp'];
    if (!isset($exts[$mime])) json_out(['status'=>'error','message'=>'File harus berupa gambar JPG, PNG, GIF, atau WEBP']);
    return ['tmp'=>$_FILES[$field]['tmp_name'],'ext'=>$exts[$mime]];
}
function save_img($field,$dir,$required=false){
    $img = valid_img($field,$required);
    if (!$img) return null;
    $name = uniqid('img_', true) . '.' . $img['ext'];
    if (!move_uploaded_file($img['tmp'], __DIR__ . "/$dir/" . $name)) json_out(['status'=>'error','message'=>'Gagal menyimpan file']);
    return $name;
}
function tanggal_indo(){
    date_default_timezone_set('Asia/Jakarta');
    $hari=['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    $bulan=[1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
    $now=new DateTime();
    return $hari[$now->format('w')].', '.$now->format('j').' '.$bulan[(int)$now->format('n')].' '.$now->format('Y').' | '.$now->format('H:i');
}
?>
