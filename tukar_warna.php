<!DOCTYPE html>
<html>
<head>
	<title></title>
	<script type="text/javascript">
		function tukarWarna(color){
			document.getElementsByTagName('Body')[0].style.backgroundColor = color.value;
		}
	</script>
</head>
<center>
<body>
	<select size="" onchange='tukarWarna(this);'>
		<option value="select">Pilih warna</option>
		<option value="ffffff">Putih</option>
		<option value="#cb982c">Kuning Gelap</option>
		<option value="#a09b91">Kelabu terang</option>
		<option value="#e6cdba">Merah Jambu</option>
	</select>
</body>
</center>
</html>