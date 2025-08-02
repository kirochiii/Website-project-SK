 <?php
require('config.php');
include('MenuAdmin.php');

//dapatkan ID Kriteria yang hendak dipadam
$id = $_GET['IDkriteria'];

//Padam Kriteria dalam XAMPP
$padam = mysqli_query($con, "DELETE FROM kriteria WHERE IDkriteria = '$id'");

//papar mesej jika rekod berjaya dipadam
echo "<script>alert('Hapus Kriteria berjaya');
			window.location = 'senaraiKriteria.php'</script>";
?>