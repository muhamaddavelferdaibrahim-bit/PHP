<html>
<head>
    <title>latihan 3</title>
</head>
<body>
<?php
    class Siswa {
    // Properti dengan hak akses private
    private $nama;
    private $kelas;
    private $nilai;

    // Setter untuk Nama (tambahan agar lengkap)
    public function setNama($nama) {
        $this->nama = $nama;
    }

    // Method Setter untuk Kelas dengan validasi
    public function setKelas($kelas) {
        if ($kelas >= 10 && $kelas <= 12) {
            $this->kelas = $kelas;
        } else {
            echo "Error: Kelas harus antara 10/11/12 <br>";
        }
    }

    // Method Setter untuk Nilai dengan validasi
    public function setNilai($nilai) {
        if ($nilai >= 0 && $nilai <= 100) {
            $this->nilai = $nilai;
        } else {
            echo "Error: Nilai harus antara 0 - 100 <br>";
        }
    }

    // Method Getter untuk Nama (Format Ucwords)
    public function getNama() {
        return ucwords ($this->nama);
    }

    // Method Getter untuk Kelas (Konversi ke Romawi)
    public function getKelas() {
        if ($this->kelas == 10) return "X";
        if ($this->kelas == 11) return "XI";
        if ($this->kelas == 12) return "XII";
        return $this->kelas;
    }

    // Getter untuk Nilai
    public function getNilai() {
        return $this->nilai;
    }

    // Method untuk menampilkan data lengkap
    public function tampilData() {
        echo "Nama : " . $this->getNama() . "<br>";
        echo "Kelas : " . $this->getKelas() . "<br>";
        echo "Nilai : " . $this->getNilai() . "<br>";
    }
}

// Hasilnya

$siswa1 = new Siswa();

// 1. Memasukkan data yang valid
echo "<b>Input Data Valid:</b><br>";
$siswa1->setNama("putri cendani");
$siswa1->setKelas(10);
$siswa1->setNilai(85);
$siswa1->tampilData();

echo "<br>";

// 2. Uji Coba Validasi (Input Salah)
echo "<b>Uji Coba Validasi Salah:</b><br>";

// Coba nilai salah (120)
$siswa1->setNilai(120); 

// Coba kelas salah (13)
$siswa1->setKelas(13);
?>
</body>
</html>