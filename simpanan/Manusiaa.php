<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manusia</title>
</head>
<body>
     <?php
class Diriku {
   
    private $nama;
    private $jurusan;
    private $umur;

    public function setNama($nama) {
        $this->nama = $nama;
    }
    public function getNama() {
        return $this->nama;
    }
    public function setJurusan($jurusan) {  
        $this->jurusan = $jurusan;
    }
    public function getJurusan() {
        return $this->jurusan;
    }
    public function setUmur($umur) {
        $this->umur = $umur;
    }
    public function getUmur() {
    return $this->umur;
    }
}
$diriku = new Diriku();
$diriku->setNama("Davel");
$diriku->setJurusan("PPLG");
$diriku->setUmur(16);
echo "Nama: " . $diriku->getNama();
echo "<br>";
echo "Jurusan: " . $diriku->getJurusan();
echo "<br>";
echo "Umur: " . $diriku->getUmur();
?>
</body>
</html>