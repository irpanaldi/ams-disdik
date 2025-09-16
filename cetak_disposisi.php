<?php
    //cek session
    if(empty($_SESSION['admin'])){
        $_SESSION['err'] = '<strong>ERROR!</strong> Anda harus login terlebih dahulu.';
        header("Location: ./");
        die();
    } else {

        echo '
        <style type="text/css">
            table {
                background: #fff;
                padding: 5px;
            }
            tr, td {
                border: table-cell;
                border: 1px  solid #444;
                width: 200px;
                word-wrap: break-word;

            }
                img {
                    height: 100px;
                    width: 100px;
                }
                               
            
            tr,td {
                vertical-align: top!important;
            }
            #right {
                border-right: none !important;
                
            }
            #left {
                border-left: none !important;
                width: 70%;
               
            }
            .isi {
                height: 300px!important;
            }
            .isi2 {
                height: 150px!important;
            }
            .isi3 {
                height: 0px!important;
                font-weight: bold;
                
            }
            .disp {
                text-align: center;
                padding: 1.5rem 0;
                margin-bottom: .5rem;
            }
            .logodisp {
                float: center;
                position: relative;
                width: 110px;
                height: 110px;
                margin: 0 0 0 1rem;
              
               
            }

           
            #lead {
                width: auto;
                position: relative;
                margin: 25px 0 0 75%;
            }

            .lead {
                font-weight: bold;
                text-decoration: underline;
                margin-bottom: -10px;
            }

            #lead2 {    
                width: auto;
                position: relative;
                margin: 25px -200px 0 75%;
            }

            .lead2 {
                font-weight: bold;
                text-decoration: underline;
                margin-bottom: -10px;
            }

            #lead3 {
                width: auto;
                margin-top: 50px;
                margin-bottom: 0px;
            }

            #lead4 {
                width: auto;
                position: relative;
                margin: -150px 0 0 75%;
            }

            .lead4 {
                font-weight: bold;
                text-decoration: underline;
            }

            .tgh {
                text-align: center;
            }

            #nama {
                font-size: 2.1rem;
                margin-bottom: -1rem;
            }

            #alamat {
                font-size: 16px;
            }

            .up {
                text-transform: uppercase;
                margin: 0;
                line-height: 2.2rem;
                font-size: 1.5rem;
            }

            .status {
                margin: 0;
                font-size: 1.3rem;
                margin-bottom: .3rem;
                margin-bottom: -135px;
            }

            .status2 {
                margin: 0;
                font-size: 1.3rem;
                margin-bottom: .3rem;
            }

            #lbr {
                font-size: 20px;
                font-weight: bold;
            }

            .separator {
                border-bottom: 2px solid #616161;
                margin: -1.3rem 0 1.5rem;
            }
     
              /** Kode CSS Numbering untuk Metode A, B, dan C**/
              ol.a {
                list-style-position: outside;
                padding: 0px 0px 0px 0px;
                margin-left:370px;
                margin-right:50px;
                margin-top:-17px;
                margin-bottom:-1px;
                line-height:-20px;
                font-weight: normal;
              }
              ol.b {
                list-style-position: outside;
                padding: 0px 0px 0px 0px;
                margin-left:378px;
                margin-right:50px;
                margin-top:-20px;
                margin-bottom:-1px;
                line-height:-20px;
              }
              ol.c {
                  list-style-position: outside;
                  padding: 0px 0 0px 0px;
                  margin-left:20px;
                  margin-right:10px;
                  margin-top:-2px;
                  line-height:20px;
                  font-size:15px
              }
              ol.d {
                list-style-position: outside;
                padding: 0px 0px 0px 0px;
                margin-left:60px;
                margin-right:10px;
                margin-top:-22px;
                margin-bottom:-1px;
                line-height:-20px;
                
            }
              

            .padd {
                margin-left:5px;
            }
           
            
            
            @media print{
                body {
                    width: 215mm;
                    height: 330mm;
                        // margin: 0cm 0cm 0cm 9cm;
                        padding: 0;
                    font-size: 12px;
                    color: #212121;
                }
                nav {
                    display: none;
                }
                table {
                    width: 100%;
                    font-size: 12px;
                    color: #212121;
                }

               
                tr, td {
                    border: table-cell;
                    border: 1px  solid #444;
                    padding: 4px!important;
                    

                }
                tr,td {
                    vertical-align: top!important;
                    
                }
                #lbr {
                    font-size: 20px;
                }
                .isi {
                    height: 350px!important;
                    font-size: 14px;
                }
                .isi2 {
                    height: 50px!important;
                    font-size: 14px;
                }
                .isi3 {
                    
                    height: 0px!important;
                    font-weight: bold;
                    font-size: 14px;
                }


                .btspjg {
                    width: 55%;
                    font-size: 14px;
                    color: #212121;
                   
                }

                .btspjg2 {
                    width: 95%;
                    font-size: 12px;
                    color: #212121;
                   
                }
                
                
                .tgh {
                    text-align: center;
                }
                .disp {
                    text-align: center;
                    margin: -.5rem 0;
                }
                .logodisp {
                    
                    float: center;
                    position: relative;
                    width: 60px;
                    height: 60px;
                    margin: .5rem 0 0 .5rem;
                    margin-top: -7px;
                    
                } 
                
                .logodisp2 {
                    
                    float: center;
                    position: relative;
                    width: 60px;
                    height: 60px;
                    margin: .5rem 0 0 .5rem;
                    margin-top: 20px;
                    
                }
                #lead {
                    width: auto;
                    position: relative;
                    margin: 15px 0 0 75%;
                    font-size: 12px;
                }
                .lead {
                    font-weight: bold;
                    text-decoration: underline;
                    margin-bottom: -10px;
                  
                }

                #lead2 {
                    width: auto;
                    position: relative;
                    margin: 20px 0px 0 100%;
                    margin-left: 600px;
                    margin-bottom: 50px;   
                    
                }
                .lead2 {
                    font-weight: bold;
                    text-decoration: underline;
                    margin-bottom: -10px;                              
                }

                #lead3 {
                    width: auto;
                    margin-top: 20px;
                    margin-bottom: 0px;
                }
    
                #lead4 {
                    width: auto;
                    position: relative;
                    margin: -80px 0 0 75%;
                }
    
                .lead4 {
                    font-weight: bold;
                    text-decoration: underline;
                }
    

                #nama {
                    font-size: 15px!important;
                    font-weight: bold;
                    text-transform: uppercase;
                    margin: -20px 0 -30px 0;
                }
                .up {
                    font-size: 14px!important;
                    font-weight: normal;
                    margin-top: -9px;
                }
                .status {
                    font-size: 14px!important;
                    font-weight: bold;
                    margin-top: -.2rem;
                    margin-bottom: -150px;
                }
                .status2 {
                    font-size: 14px!important;
                    font-weight: bold;
                    margin-top: -.2rem;
                    
                    
                }
                #alamat {
                    margin-top: -2px;
                    font-size: 13px;
                   
                }

                #alamat2 {
                
                    font-size: 13px;
                   
                }
                #lbr {
                    font-size: 17px;
                    font-weight: bold;
                }
                .separator {
                    border-bottom: 2px solid #616161;
                    margin: -1.7rem 0 1rem;
                }
                
                /** Kode CSS Numbering untuk Metode A, B, dan C**/
                ol.a {
                  list-style-position: outside;
                  padding: 0px 0px 0px 0px;
                  margin-left:203px;
                  margin-right:50px;
                  margin-top:-25px;
                  margin-bottom:-1px;
                  line-height:-20px;
                  font-weight: normal;
                  font-size: 14px;
                }
                ol.b {
                  list-style-position: outside;
                  padding: 0px 0px 0px 0px;
                  margin-left:212px;
                  margin-right:50px;
                  margin-top:-20px;
                  margin-bottom:-1px;
                  line-height:-20px;
                  font-size: 14px;
                }
                ol.c {
                    list-style-position: outside;
                    padding: 0px 0 0px 0px;
                    margin-left:24px;
                    margin-right:10px;
                    margin-top:-2px;
                    line-height:18px;
                    font-size:13px
                }
                ol.d {
                  list-style-position: outside;
                  padding: 0px 0px 0px 0px;
                  margin-left:60px;
                  margin-right:10px;
                  margin-top:-21px;
                  margin-bottom:-1px;
                  line-height:-20px;
                  font-size: 14px;
                  
              }
                
              
            .padd {
                margin-left:7px;
            }

            img {
                height: 80px;
                width: 80px;
            }

            #right {
                font-size: 14px;
            }

            #left {
                font-size: 14px;
            }

            }
        </style>

        <body onload="window.print()">

        
        <!-- Container START -->
            <div id="colres">
                <div class="disp">';
                    $query2 = mysqli_query($config, "SELECT institusi, nama, status, alamat, logo FROM tbl_instansi");
                    list($institusi, $nama, $status, $alamat, $logo) = mysqli_fetch_array($query2);
                        


                        $id_surat = mysqli_real_escape_string($config, $_REQUEST['id_surat']);
                        // $id_disposisi = mysqli_real_escape_string($config, $_REQUEST['id_disposisi']);
                        $query = mysqli_query($config, "SELECT * FROM tbl_surat_masuk WHERE id_surat='$id_surat'");
        
                        if(mysqli_num_rows($query) > 0){
                        $no = 0;
                        while($row = mysqli_fetch_array($query)){
        
                          
                        echo '

                        
                             <tr>
                             <td><img class="logodisp" src="./upload/'.$logo.'"/></td>
                             <td> <h6 class="up">'.$institusi.'</h6><tr>
                             <td> <h5 class="up" id="nama">'.$nama.'</h5><br/></td>
                              <td><span id="alamat">'.$alamat.'</span></td>
                              <td><h6 class="status">'.$status.'</h6>
                              <div id="lead2"> <td> <img src="./temp/'.$row['no_agenda'].'_'.$row['asal_surat'].'_'.$row['tgl_surat'].'.png"</td>
                               </div>
                            </tr> 
                              ';
                    

                    echo '
                </div>
                <div class="separator"></div>';

               

                echo '
                    <table class="bordered" id="tbl">
                        <tbody>
                               
                            <tr>
                                <td class="tgh" id="lbr" colspan="6">LEMBAR DISPOSISI</td>
                                
                            </tr>

                            <tr>
                                <td id="right" colspan="2"><strong>Surat dari</strong>    : '.$row['asal_surat'].'</td>
                                
                                <td id="right" colspan="4"><strong>Diterima Tanggal</strong>    : '.indoDate($row['tgl_diterima']).'</td>
                                
                            </tr>

                            <tr>
                                <td id="right" colspan="2"><strong>Nomor Surat</strong>    : '.$row['no_surat'].' </td>
                               
                                <td id="right" colspan="4"><strong>No. Agenda</strong>    : '.$row['no_agenda'].'</td>
                                
                            </tr>
                           
                            <tr>
                                <td id="right" colspan="2"><strong>Tanggal Surat</strong>    : '.indoDate($row['tgl_surat']).'</td>
                              ';
                    
                
                           
                
                            $query3 = mysqli_query($config, "SELECT * FROM tbl_disposisi JOIN tbl_surat_masuk ON tbl_disposisi.id_surat = tbl_surat_masuk.id_surat WHERE tbl_disposisi.id_surat='$id_surat'");

                            if(mysqli_num_rows($query3) > 0){
                                $no = 0;
                                $row = mysqli_fetch_array($query3);{
                                echo '                                  
                                <td id="right" colspan="4"><strong>Sifat</strong>    : '.$row['sifat'].'</td>
                        </tr>
                            
                            <tr>
                            <td id="right" class="isi3" colspan="6"> <div class="btspjg"> <strong>Perihal :</strong><ol class="d">  '.$row['isi'].'</ol> </div></td> 
                        </tr>
                      
                            <tr class="isi">
                                <td>
                                    <strong>Isi Disposisi :</strong><br/>'.$row['isi_disposisi'].'

                                    <div style="height: 70px; width: 350px;"></div>
                    
                                    <div style="height: 25px;"></div>
                                </td>
                                <td colspan="4" ><div class="padd"><strong>Diteruskan Kepada  :</strong></div>
                              <ol class="c">        
                                    <li>Sekretaris </li>
                                <li>Kepala Bidang Pembinaan SMA </li>
                                <li>Kepala Bidang Pembinaan SMK </li>
                                <li>Kepala Bidang Pembinaan PK/LK, Bahasa dan Sastra Daerah</li>
                                <li>Kepala Bidang Pendidikan dan Tenaga Kependidikan, Fasilitas PAUD, Dikdas, Dikti, dan Dikmas</li>
                                <li>Kepala UPT Pelayanan Teknologi Informasi dan Komunikasi Pendidikan</li>
                                <li>Koordinator Pengawas, Arsiparis dan Pustakawan</li>
                                <li>Kepala Cabang Dinas Pendidikan Wilayah  </li>
                                <li>Kasubag Program</li>
                                <li>Kasubag Umum, Kepegawaian dan Hukum</li>
                                <li>Kasubag Keuangan</li>
                                <li>dan lain-lain </li>
                                            </ol>
                                        </td>
                                </tr>

                                <tr class="isi2"><td colspan="5" > <strong>Catatan</strong> :<br/> '.$row['catatan'].'
                                         
                                    </td> 
                                </tr>';
                                }
                            } else {
                                echo '
                                <td id="right" colspan="4"><strong>Sifat</strong>    : </td>
                                </tr>
                                    
                                    <tr>
                                    <td id="right" class="isi3" colspan="6"> <div class="btspjg"> <strong>Perihal :</strong><ol class="d">  '.$row['isi'].'</ol> </div></td> 
                                </tr>
                              
                                    <tr class="isi">
                                        <td>
                                            <strong>Isi Disposisi :</strong><br/>
        
                                            <div style="height: 70px; width: 350px;"></div>
                            
                                            <div style="height: 25px;"></div>
                                        </td>
                                        <td colspan="4" ><div class="padd"><strong>Diteruskan Kepada  :</strong></div>
                                      <ol class="c">        
                                            <li>Sekretaris </li>
                                        <li>Kepala Bidang Pembinaan SMA </li>
                                        <li>Kepala Bidang Pembinaan SMK </li>
                                        <li>Kepala Bidang Pembinaan PK/LK, Bahasa dan Sastra Daerah</li>
                                        <li>Kepala Bidang Pendidikan dan Tenaga Kependidikan, Fasilitas PAUD, Dikdas, Dikti, dan Dikmas</li>
                                        <li>Kepala UPT Pelayanan Teknologi Informasi dan Komunikasi Pendidikan</li>
                                        <li>Koordinator Pengawas, Arsiparis dan Pustakawan</li>
                                        <li>Kepala Cabang Dinas Pendidikan Wilayah  </li>
                                        <li>Kasubag Program</li>
                                        <li>Kasubag Umum, Kepegawaian dan Hukum</li>
                                        <li>Kasubag Keuangan</li>
                                        <li>dan lain-lain </li>
                                                    </ol>
                                                </td>
                                        </tr>
        
                                        <tr class="isi2"><td colspan="5" > <strong>Catatan</strong> :<br/>                                
                                            </td> 
                                        </tr>';
                                        }
                        } echo '
                        
                </tbody>
            </table>



 '; 
                        // BATAS SURAT KE 2

 echo'
            <div id="colres">
            <div class="disp">';
                $query2 = mysqli_query($config, "SELECT institusi, nama, status, alamat, logo FROM tbl_instansi");
                list($institusi, $nama, $status, $alamat, $logo) = mysqli_fetch_array($query2);

                $id_surat = mysqli_real_escape_string($config, $_REQUEST['id_surat']);
                $query = mysqli_query($config, "SELECT * FROM tbl_surat_masuk WHERE id_surat='$id_surat'");


                if(mysqli_num_rows($query) > 0){
                    $no = 0;
                    while($row = mysqli_fetch_array($query)){
                        $query3 = mysqli_query($config, "SELECT * FROM tbl_disposisi JOIN tbl_surat_masuk ON tbl_disposisi.id_surat = tbl_surat_masuk.id_surat WHERE tbl_disposisi.id_surat='$id_surat'");

                        
                    echo '<tr>
                    <td><img class="logodisp2" src="./upload/'.$logo.'"/></td>
                    <td> <h6 class="up">'.$institusi.'</h6><tr>
                    <td> <h5 class="up" id="nama">'.$nama.'</h5><br/></td>
                     <td><span id="alamat2">'.$alamat.'</span></td>
                     <td><h6 class="status">'.$status.'</h6>
                     <div id="lead2"> <td> <img src="./temp/'.$row['no_agenda'].'_'.$row['asal_surat'].'_'.$row['tgl_surat'].'.png"</td>
                      </div>
                   </tr> ';
                    

                echo '
            </div>
            <div class="separator"></div>';

            

         

                if(mysqli_num_rows($query3) > 0){
                    $no = 0;
                    $row = mysqli_fetch_array($query3);{
            echo '
                <table class="bordered" id="tbl">
                    <tbody>

                    <tr>
                    <td class="tgh" id="lbr" colspan="5">SURAT MASUK</td>
                </tr>
                <tr>
                    <td id="right"><strong>Surat dari</strong></td>
                    <td id="left" colspan="2">: '.$row['asal_surat'].'</td>
                </tr>
                <tr>
                    <td id="right"><strong>Nomor Surat</strong></td>
                    <td id="left" colspan="2">: '.$row['no_surat'].'</td>
                </tr>
                <tr><td id="right"><strong>Tanggal Surat</strong></td>
                    <td id="left" colspan="2">: '.indoDate($row['tgl_surat']).'</td>
                </tr>

                <tr>
                <td colspan="5" class="isi3"><strong>Perihal </strong><ol class="a">: </ol> <div class="btspjg2"><ol class="b"> '.$row['isi'].'</ol></div></td>                                            
                </tr>
                
                 <tr>
                    <td id="right"><strong>Diterima Tanggal</strong></td>
                    <td id="left" colspan="4" style="border-right: none;">: '.indoDate($row['tgl_diterima']).'</td>
                  
                </tr>
                <tr>
                    <td id="right" width="18%"><strong>No. Agenda</strong></td>
                    <td id="left" colspan="4" style="border-right: none;" width="57%">: '.$row['no_agenda'].'</td>
                    
                </tr>
                                        
               
                <tr>
                    <td id="right"><strong>Sifat</strong></td>
                    <td id="left" colspan="2">: '.$row['sifat'].'</td>                         

                </tr>
                        ';
                        
                        
                        
                        // <tr>
                        // <td id="left" colspan="5" class="isi3"><div class="btspjg2"><strong>Perihal :</strong> <ol class="d"> '.$row['isi'].'</ol></div></td>                                            
                        // </tr>
                    
                        
                        
                    echo '
                    
            </tbody>
        </table>

        
        <div id="lead">
        <p>Makassar, '.indoDate($row['tgl_diterima']).'</p>
        <p>Yang Menerima,</p>
        <div style="height: 50px;"></div>
        <p>.................................</p>
        
        ';

        
        // $query = mysqli_query($config, "SELECT kepsek, nip FROM tbl_instansi");
        // list($kepsek,$nip) = mysqli_fetch_array($query);
        // if(!empty($kepsek)){
        //     echo '<p class="lead">'.$kepsek.'</p>';
        // } else {
        //     echo '<p class="lead">H. Riza Fachri, S.Kom.</p>';
        // }
        // if(!empty($nip)){
        //     echo '<p>NIP. '.$nip.'</p>';
        // } else {
        //     echo '<p>NIP. -</p>';
        // }
                }
            }
            
            // KALAU BELUM DI ISI DISPOSISI
                else {

                    echo '
                    <table class="bordered" id="tbl">
                    <tbody>

                    <tr>
                    <td class="tgh" id="lbr" colspan="5">SURAT MASUK</td>
                </tr>
                <tr>
                    <td id="right"><strong>Surat dari</strong></td>
                    <td id="left" colspan="2">: '.$row['asal_surat'].'</td>
                </tr>
                <tr>
                    <td id="right"><strong>Nomor Surat</strong></td>
                    <td id="left" colspan="2">: '.$row['no_surat'].'</td>
                </tr>
                <tr><td id="right"><strong>Tanggal Surat</strong></td>
                    <td id="left" colspan="2">: '.indoDate($row['tgl_surat']).'</td>
                </tr>

                <tr>
                <td colspan="5" class="isi3"><strong>Perihal </strong><ol class="a">: </ol> <div class="btspjg2"><ol class="b"> '.$row['isi'].'</ol></div></td>                                            
                </tr>
                
                 <tr>
                    <td id="right"><strong>Diterima Tanggal</strong></td>
                    <td id="left" colspan="4" style="border-right: none;">: '.indoDate($row['tgl_diterima']).'</td>
                  
                </tr>
                <tr>
                    <td id="right" width="18%"><strong>No. Agenda</strong></td>
                    <td id="left" colspan="4" style="border-right: none;" width="57%">: '.$row['no_agenda'].'</td>
                    
                </tr>
                                        
               
                <tr>
                    <td id="right"><strong>Sifat</strong></td>
                    <td id="left" colspan="2">: </td>                         

                </tr>
                        ';
                        
                        
                        
                        // <tr>
                        // <td id="left" colspan="5" class="isi3"><div class="btspjg2"><strong>Perihal :</strong> <ol class="d"> '.$row['isi'].'</ol></div></td>                                            
                        // </tr>
                    
                        
                        
                    echo '
                    
            </tbody>
        </table>

        <div id="lead">
        <p>Makassar, '.indoDate($row['tgl_diterima']).'</p>
        <p>Yang Menerima,</p>
        <div style="height: 50px;"></div>
        <p>.................................</p>';
                }
            }        
             
        echo '
    </div>
</div>
<div class="jarak2"></div>

    <!-- Container END -->
   
    </body>';

    
            }
        }
    }
    
?>
