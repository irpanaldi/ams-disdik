<?php
  
  //cek session
  if(empty($_SESSION['admin'])){
      $_SESSION['err'] = '<center>Anda harus login terlebih dahulu!</center>';
      header("Location: ./");
      die();
  } else {

?>



<style type="text/css">

.jarak {
margin-top: 50px;
margin-bottom: -180px;
}

.judul-bold{
font-weight: bold;

}


.jarak-kiri-input{
    margin: 0;
  position: absolute;
  top: 70%;
  left: 51%;
  -ms-transform: translate(-50%, -50%);
  transform: translate(-50%, -50%);
}

.besar-huruf {
    font-size: 12px;
}


.besar-huruf {
    font-size: 12px;
}

</style>




<html>
<head>



<!-- <link rel="stylesheet" href="./asset/css/materialize.min.css"> -->
<!-- <link rel="stylesheet" href="./asset/css/materialize.css"> -->

<script src="./validasi/js/instascan.min.js"> </script>
<script src="./validasi/js/jquery.min.js"> </script>



 

<body>


             <!-- SHOW DAFTAR AGENDA -->
                    <!-- Row Start -->
                    <div class="row">
                        <!-- Secondary Nav START -->
                        <div class="col s12">
                            <div class="z-depth-1">
                                <nav class="secondary-nav">
                                    <div class="nav-wrapper red accent-2">
                                        <div class="col 12">
                                            <ul class="left">
                                                <li class="waves-effect waves-light"><a href="?page=val" class="judul"><i class="material-icons">settings_overscan</i> Scan QR Code<a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </nav>
                            </div>
                        </div>
                        <!-- Secondary Nav END -->
                    </div>


<!-- AREA VIDEO -->
<div class="center">
<video id="preview" width="380" height="300"> </video>
</div>
            <!-- BATAS AREA VIDEO -->
            
        <div class="row">
                    <!-- Secondary Nav START -->
                    <div class="jarak-kiri-input">
                        <div class="center col s12">
                            
                                
                                   
                                    <div class="col s11 hide-on-med-and-down">
                                        <form name="formQRCode" method="post" action="?page=tsm" onSubmit="return validateForm()">
                                            
                                            
                                                <input id="result" type="search" class="black-text col s12" name="cari" placeholder="" required readonly></i>
                                               
                                                
                                                <button type="submit" name="submit" class="btn-large blue waves-effect waves-light">VALIDASI SURAT <i class="material-icons">visibility</i></button>
                            

                                        <div>
                                        <small class="red-text">*Scan QR Code dipojok kanan atas Surat Masuk</small>
                                        </div>
                                        </form>
                                   
                                    
                                </div>
                           
                        </div>
                    </div>
                    <!-- Secondary Nav END -->
                </div>


</body>


<script type="text/javascript" src="./validasi/js/jquery.js"></script>
<script type="text/javascript" src="./validasi/js/qrcodelib.js"></script>
<script type="text/javascript">  

// VALIDASI
function validateForm() {
            if (document.forms["formQRCode"]["result"].value == "") {
                alert("Silahkan scan terlebih dahulu!");
                document.forms["formQRCode"]["result"].focus();
                return false;
            }
        }


// INSTASCAN
var scanner = new Instascan.Scanner({ video: document.getElementById('preview'), scanPeriod: 5, mirror: false });
    scanner.addListener('scan',function(content){
       console.log(content);
     
        document.getElementById("result").value = content; // Pass the scanned content value to an input field
    
        
    });

    

    Instascan.Camera.getCameras().then(function (cameras){
        if(cameras.length>0){
            scanner.start(cameras[0]);
            $('select').on('change',function(){
                if($(this).val()==1){
                    if(cameras[0]!=""){ 
                        scanner.start(cameras[0]);
                    }else{
                        alert('No Front camera found!');
                    }
                }else if($(this).val()==2){
                    if(cameras[1]!=""){
                        scanner.start(cameras[1]);
                    }else{
                        alert('No Back camera found!');
                    }
                }
            });
        }else{
            console.error('No cameras found.');
            alert('No cameras found.');
        }
    }).catch(function(e){
        console.error(e);
        alert(e);
    });



</script>
<?php
    
} 
?>
</html>