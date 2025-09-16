<?php
if(isset($_GET['nomor'])  && $_GET['tujuan'] && $_GET['kode']  !=''){
    //tampung data kiriman
    $no_surat = $_GET['no_surat'];
    $tujuan = $_GET['tujuan'];
    $nomor= $_GET['nomor'];
    $nkode = $_GET['kode'];
    $no_agenda = $_GET['no_agenda'];

   
    // include file qrlib.php
    include "phpqrcode/qrlib.php";

    //Nama Folder file QR Code kita nantinya akan disimpan
    $tempdir = "./temp/SK/";

    //jika folder belum ada, buat folder 
    if (!file_exists($tempdir)){
        mkdir($tempdir);
    }

    #parameter inputan
    
    $isi_teks = $no_surat;
    $namafile = $nomor.'_'.$tujuan.'_'.$nkode.".png";
    $quality = 'H'; //ada 4 pilihan, L (Low), M(Medium), Q(Good), H(High)
    $ukuran = 5; //batasan 1 paling kecil, 10 paling besar
    $padding = 2;

    QRCode::png($isi_teks,$tempdir.$namafile,$quality,$ukuran,$padding);

    header('location: ./admin.php?page=tsk');

} else    {
    header('location: ./admin.php?page=tsk');
}
?>