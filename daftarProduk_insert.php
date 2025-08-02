<?php
include ('config.php');

//terima data dari daftarProduk.php
if(isset ($_POST['submit'])){
	$IDproduk = $_POST["IDproduk"];
	$namaProduk = $_POST["namaProduk"];
	$harga = $_POST["harga"];
	$ciri1 = $_POST["ciri1"];
	$ciri2 = $_POST["ciri2"];
	$ciri3 = $_POST["ciri3"];
	$IDkriteria = $_POST["IDkriteria"];
	$gambar =  $_POST["gambar"];

	$sql = "INSERT INTO produk (IDproduk,namaProduk,harga,ciri1,ciri2,ciri3,gambar,IDkriteria)
	VALUES ('$IDproduk', '$namaProduk', '$harga', '$ciri1', '$ciri2', '$ciri3', '$gambar', '$IDkriteria')";

$result = mysqli_query($con,$sql);
if($result){
	echo "<script>alert('Maklumat Produk berjaya disimpan');
	window.location = 'senarai_produk.php'</script>";
}else{
	echo "<script>alert('Maklumat Produk gagal disimpan');
	window.location = 'MenuAdmin.php'</script>";
	}
}
?>