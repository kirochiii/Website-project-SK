<?php
include('config.php');
include('MenuAdmin.php');

//Setkan ID produk secara auto increment
$sql = "SELECT IDproduk FROM produk";
$data = mysqli_query($con, $sql);
$total = mysqli_num_rows($data);
$no = 1000 + $total +1;
?>

<html>
<link rel="stylesheet" href="borang.css">
<link rel="stylesheet" href="button.css">

<style>
	input[type="text"] {
		width: 200px;
		padding: 5px;
		margin: 5px;
	} 
</style>

<h3 class="daftar">BORANG DAFTAR PRODUK</h3>
<form class="daftar" action="daftarProduk_insert.php" method="post">
<table>
	<tr>
		<td>ID Produk</td>
		<td><label><?php echo $no; ?></label>
			<input type="text" value="<?php echo $no;?>" name="IDproduk" hidden></td>
	</tr>
	<tr>
		<td>Nama Produk</td>
		<td><input type="text" name="namaProduk"></td>
	</tr>
	<tr>
		<td>Harga</td>
		<td><input type="text" name="harga"></td>
	</tr>
	<tr>
		<td>Ciri1</td>
		<td><input type="text" name="ciri1"></td>
	</tr>
	<tr>
		<td>Ciri2</td>
		<td><input type="text" name="ciri2"></td>
	</tr>
	<tr>
		<td>Ciri3</td>
		<td><input type="text" name="ciri3"></td>
	</tr>
	<tr>
		<td>ID Kriteria</td>
		<td><select name="IDkriteria">
			<?php
			$sql = mysqli_query($con, "SELECT * from kriteria");
			while ($kriteria = mysqli_fetch_array($sql)) {
				echo"<option hidden selected>--Pilih--</option>";
				echo "<option value = '$kriteria[IDkriteria]'>$kriteria[namaKriteria]</option>";
			}
			?>
		</select>
		</td>
	</tr>
	<tr>
		<td>Gambar</td>
		<td><input type="file" name="gambar" accept=".jpeg,.jpg,.png" required></td>
	</tr>

</table>
<button class="tambah" type="submit" name="submit">TAMBAH</button>
</form>
</html>