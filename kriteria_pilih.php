<?php
include('config.php');
include('MenuPengguna.php');

//dapatkan id login dari sesi login
$idpengguna = $_SESSION['user'];

//dapatkan data kriteria daripda XAMPP
if(isset($_POST['idkriteria'])){
	$idkriteria = $_POST['idkriteria'];
	$sql = "SELECT * FROM produk JOIN kriteria ON produk.IDkriteria =kriteria.IDkriteria 
	WHERE produk.IDkriteria = $idkriteria";
	$data =mysqli_query($con, $sql);

	//semak sama ada pelajar sudah jawab atau belum
	if(mysqli_num_rows($data) >0){
		echo "<script>alert('Senarai produk pilihan anda ditemui.');
		window.location = 'carianPengguna.php?IDkriteria=$idkriteria'</script>";
	}
	else{
		echo "<script>alert('Senarai pilihan produk tiada dalam senarai.');
		window.location = 'idkriteria_pilih.php'</script>";
	}
}
?>

<html>
<link rel="stylesheet" href="borang.css">
<link rel="stylesheet" href="button.css">
<h3 class="carian">SILA PILIH KRITERIA</h3>

<form class="carian" method="post">
	<center>
		<table>
			<tr>
				<td>kriteria</td>
				<td><td><select class="kriteria" name="idkriteria">
                <?php
                $sql = "SELECT * FROM kriteria";
                $query = mysqli_query($con, $sql);
                while($row = mysqli_fetch_array($query)){
                	echo"<option value='$row[IDkriteria]'>$row[namaKriteria]</option>";
                }
                ?>
                </select>
				</td>
				</tr>
		</table>
		<button class="tambah" type="submit">Cari</button>
	</center>
	</form>
	</html>