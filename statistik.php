<?php
include 'config.php';
include 'MenuAdmin.php';
?>

<html>
<link rel="stylesheet" href="senarai.css">
<body>
<center><h2>STATISTIK PILIHAN PENGGUNA</h2></center>

	<center>
		<table width="80%" border="1" align="center">
			<!--PAPAR MAKLUMAT PRODUK-->
			<tr>
				<th>BIL</th>
				<th>NAMA PRODUK</th>
				<th>HARGA</th>
				<th>GAMBAR</th>
				<th>BILANGAN</th>
			</tr>
			<?php
			$no = 1;
			$sql = "SELECT t2.namaProduk, COUNT(t1.IDpengguna) AS kira,
				t2.harga, t2.gambar FROM pilihan as t1
				INNER JOIN produk AS t2 ON t1.IDproduk = t2.IDproduk
				GROUP BY t1.IDproduk
				ORDER BY COUNT(t1.IDpengguna) DESC";
			$query = mysqli_query($con,$sql);
			while ($result = mysqli_fetch_array($query)) {
				?>
				<tr>
					<td><?php echo $no; ?></td>
					<td><?php echo $result['namaProduk']; ?></td>
					<td>RM<?php echo $result['harga']; ?></td>
					<td width="200px">
						<img src="gambar/<?php echo $result['gambar']; ?>"
							width="auto" height="120px"></td>
					<td><?php echo $result['kira']; ?></td>
				</tr>
				<?php
				$no++;
				}
				?>
				<tr>
					<td colspan="5" align="5">
					<font style="'font-size: 10px">*Senarai Tamat*<br />
					Jumlah pilihan:
					<?php echo $no-1; ?>
				</font>
				<p><button onclick="javascript:window.print()">Cetak</button></p>
					</td>
				</tr>		
		</table>
	</center>
</body>
</html>