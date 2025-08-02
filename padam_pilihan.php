<?php
include('config.php');
include('MenuPengguna.php');
//include('pengesahan.php');

$idpengguna = $_SESSION['user'];
//dapatkan ID produk yang hendak dipadam
$id = $_GET['idproduk'];

//Padam pilihan produk daripada table pilihan dalam XAMPP
$sql = "DELETE FROM pilihan WHERE IDpengguna = '$idpengguna' and IDproduk = '$id'";
$padam = mysqli_query($con, $sql);

if ($padam > 0){
//papar mesej jika rekod berjaya dipadam
	echo "<script>alert('Hapus pilihan berjaya');
			window.location = 'pengguna_pilih.php'</script>";
} else{
echo "<script>alert('Hapus pilihan tidak berjaya');
			window.location = 'pengguna_pilih.php' </script>";
}
?>