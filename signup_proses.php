<?php
include('config.php');

if(isset($_POST['IDpengguna'])){
    $IDPengguna = $_POST["IDpengguna"];
    $nama = $_POST["nama"];
    $kataLaluan = $_POST["passwd"];
    $telefon = $_POST["telefon"];
    $status = $_POST["status"];
    
    $sql = "INSERT INTO pengguna(IDpengguna,namaPengguna,noTel,kataLaluan,status)
            VALUES ('$IDPengguna','$nama','$telefon','$kataLaluan','$status')";
    $result = mysqli_query($con, $sql);

    if ($result){
    	echo "<script>alert('Berjaya Signup');
    	          window.location = 'login.php'</script>";
    }
    else{
    	echo"<script>alert('Gagal signup');
    	           window.location = 'utama.php'</script>";
    }
}
?>