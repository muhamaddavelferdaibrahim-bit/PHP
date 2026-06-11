<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manusia</title>
</head>
<body>
     <?php
class Manusia {
   
    public $nama;
    public $jenisKelamin;
    public $umur;

  
    public function makan() {
        return "Nama $this->nama sedang makan nasi padang.";
    }

    public function jalan() {
        return "Nama $this->nama yang berumur $this->umur tahun sedang berjalan santai.";
    }

    public function belajar() {
        return "Nama $this->nama yang berumur $this->umur tahun sedang belajar PHP.";
    }
}

$Tono = new Manusia();
$Tono->nama = "Tono";
$Tono->jenisKelamin = "Laki-laki";
$Tono->umur = 7;
echo $Tono->jalan(); 

echo "<br>";

$Tini = new Manusia();
$Tini->nama = "Tini";
$Tini->jenisKelamin = "Perempuan";
$Tini->umur = 7;
echo $Tini->makan();

echo "<br>";
$iqbal = new Manusia();
$iqbal->nama = "Iqbal";
$iqbal->jenisKelamin = "Laki-laki";
$iqbal->umur = 20;
echo $iqbal->jalan();


    ?>
</body>
</html>