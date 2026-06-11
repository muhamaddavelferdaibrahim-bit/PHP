<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jurusan</title>
</head>
<body>
      <?php
Class Jurusan {
    public $Nama;
    public $Jurusan;
    public $Warna;
    public function informasi() {
        return "namanya adalah  $this->Nama dan Jurusannya adalah  $this->Jurusan dan menggunakan seragam $this->Warna ";
    }
}
$davel = new Jurusan();
$davel->Nama = "Davel";
$davel->Jurusan = "PPLG";
$davel->Warna = "Biru";
echo $davel->informasi();
echo "<br>";

$farhan = new Jurusan();
$farhan->Nama = "Farhan";
$farhan->Jurusan = "DKV";
$farhan->Warna = "Merah";
echo $farhan->informasi();
echo "<br>";
?>
</body>
</html>