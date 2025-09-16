<?php
if(isset($_GET['nomor']) && $_GET['asal_surat'] && $_GET['tgl_surat'] !=''){
    //tampung data kiriman
    $no_surat = $_GET['no_surat'];
    $asal_surat = $_GET['asal_surat'];
    $nomor= $_GET['nomor'];
    $tgl_surat = $_GET['tgl_surat'];
   
    // include file qrlib.php
    include "phpqrcode/qrlib.php";

    //Nama Folder file QR Code kita nantinya akan disimpan
    $tempdir = "temp/";

    //jika folder belum ada, buat folder 
    if (!file_exists($tempdir)){
        mkdir($tempdir);
    }

    #parameter inputan
    
    $isi_teks = $no_surat;
    $namafile = $nomor.'_'.$asal_surat.'_'.$tgl_surat.".png";
    $quality = 'H'; //ada 4 pilihan, L (Low), M(Medium), Q(Good), H(High)
    $ukuran = 5; //batasan 1 paling kecil, 10 paling besar
    $padding = 2;

    QRCode::png($isi_teks,$tempdir.$namafile,$quality,$ukuran,$padding);

    header('location: ./admin.php?page=tsm');

} else    {
    header('location: ./admin.php?page=tsm');
}
?>