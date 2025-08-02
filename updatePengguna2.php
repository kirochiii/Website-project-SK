<?php
include('config.php');
include('MenuPengguna.php');
?>

<?php
	if(isset($_POST['update'])){
		$IDpengguna = $_POST['IDpengguna'];
		$nama = $_POST['nama'];
		$telefon = $_POST['telefon'];
		$passwd = $_POST['passwd'];

//KEMASKINI DATA DALAM JADUAL XAMPP
$update = "UPDATE pengguna SET namaPengguna = '$nama', noTel = '$telefon', kataLaluan= '$passwd'
	WHERE IDpengguna = '$IDpengguna'";
$result = mysqli_query($con,$update);

//papar mesej jika rekod berjaya dikemaskini
echo"<script>alert('Kemaskini pengguna berjaya');
			window.location = 'infoPengguna.php'</script>";
}
?>