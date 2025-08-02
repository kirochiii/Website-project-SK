<?php
include('config.php');
include('pengesahan.php');

	//dapatkan idproduk daripada pilihan produk yang dibuat
	$idproduk = $_GET['idproduk'];
	$idpengguna = $_SESSION['user'];

	//dapatkan maklumat produk daripada XAMPP
	$sql = "SELECT * FROM produk WHERE IDproduk = '$idproduk'";
	$query = mysqli_query($con,$sql);
	while ($row = mysqli_fetch_array($query)){
		$IDkriteria = $row['IDkriteria'];
	}

	//set tarikh
	date_default_timezone_set("Asia/Kuala_Lumpur");
	$tarikh = date('d/m/y');

//MASUKKAN DATA DALAM JADUAL PILIHAN DALAM XAMPP

	$sql = "INSERT INTO pilihan
			VALUES('$idpengguna','$idproduk','$IDkriteria','$tarikh')";
	#LAKSANA ARAHAN SQL
	$query = mysqli_query($con,$sql);
	#MESEJ JIKA BERJAYA
	if($query){
		echo "<script>alert('Pilihan anda telah disimpan');
				window.location='pengguna_pilih.php'</script>";
	}else{
		echo "<script>alert('Pilihan anda gagal disimpan.')</script>";
	}
?>