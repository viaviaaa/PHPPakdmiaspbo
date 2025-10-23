<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Form Biodata Sederhana</title>
</head>
<body>
  <h2>Form Biodata</h2>
  <form action="" method="post">
    
    Nama: <input type="text" name="nama"><br><br>
    Kelas: <input type="text" name="kelas"><br><br>
    Sekolah: <input type="text" name="sekolah"><br><br>
    Alamat: <input type="text" name="alamat"><br><br>
    Hobi: <input type="text" name="hobi"><br><br>
    <input type="submit" value="Kirim">
  </form>
</body>
<script>
  <?php
$nama = $_POST['nama'];
$kelas = $_POST['kelas'];
$sekolah = $_POST['sekolah'];
$alamat = $_POST['alamat'];
$hobi = $_POST['hobi'];

echo "<h2>Hasil Biodata</h2>";
echo "Nama: $nama <br>";
echo "Kelas: $kelas <br>";
echo "Sekolah: $sekolah <br>";
echo "Alamat: $alamat <br>";
echo "Hobi: $hobi <br>";
?>

</script>
</html>