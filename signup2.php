<html>

<link rel="stylesheet" href="borang.css">
<link rel="stylesheet" href="button.css">

<style>
h3{
      font-family:verdana;
      font-size: 12px;
      font-weight: bold;
      text-align: center;
      color: white;
    }
    body{
      background-image: url(wall.jpg);
    }

    input[type="text"] {
        width: 200px;
        padding: 5px;
        margin: 5px;
    }
</style>
<body>
  <h3 class="daftar">DAFTAR PENGGUNA</h3>
  <form class="daftar" action="signup_proses.php" method="post">
    <table>
      <tr>
        <td>ID Pengguna</td>
        <td><input type="text" name="IDpengguna" placeholder="4 digit tanpa '-'"

        maxlength="5" size="25" required autofocus
        pattern="[0-9]{4}"
        oninvalid="this.setCustomValidity('Sila masukkan 4 digit')"
        oninput="this.setCustomValidity('')"/></td>
        
      </tr>
      <tr>
        <td>Nama Pengguna</td>
        <td><input type="text" name="nama" placeholder="Nama (Huruf besar)" width="100"></td>
      </tr>
      <tr>
        <td>Kata Laluan</td>
        <td><input type="password" name="passwd" placeholder="max:8 char"></td>
      </tr>
      <tr>
        <td>No Telefon</td>
        <td><input type="text" name="telefon"></td>
      </tr>
    </table>
    <input type="hidden" type="text" name="status" value="USER"><br>
    <button class="signup" type="submit">Daftar</button>
    <button class="padam" type="button" onclick="window.location='login.php'">Batal</button>
  </form>
</body>
</html>