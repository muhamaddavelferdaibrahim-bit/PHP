<html>
<head>
    <title>human</title>
</head>
<body>
    <?php

class Manusia {
    // 1. Property (Atribut) - Menggunakan private untuk enkapsulasi
    private $nama;
    private $jenisKelamin;
    private $umur;
    private $tanggalLahir;

    // 2. Method (Perilaku)
    public function makan() {
        return "{$this->nama} sedang makan nasi padang.";
    }

    public function jalan() {
        return "{$this->nama} sedang berjalan santai.";
    }

    public function belajar() {
        return "{$this->nama} yang berumur {$this->umur} tahun sedang belajar PHP.";
    }

    // 3. Setter & Getter dengan Validasi

    // Nama
    public function setNama($nama) {
        $this->nama = $nama;
    }
    public function getNama() {
        return $this->nama;
    }

    // Umur dengan validasi desimal dan negatif
    public function setUmur($umur) {
        if (is_float($umur) || $umur < 0) {
            echo "Error: Umur tidak valid!<br>";
        } else {
            $this->umur = $umur;
        }
    }
    public function getUmur() {
        return $this->umur;
    }

    // Jenis Kelamin dengan validasi P/L
    public function setJenisKelamin($jenisKelamin) {
        if ($jenisKelamin == "P" || $jenisKelamin == "L") {
            $this->jenisKelamin = $jenisKelamin;
        } else {
            echo "Error: Jenis kelamin harus antara P/L<br>";
        }
    }
    public function getJenisKelamin() {
        if ($this->jenisKelamin == "P") {
            return "Perempuan";
        } elseif ($this->jenisKelamin == "L") {
            return "Laki-Laki";
        }
    }

    // Tanggal Lahir dengan format khusus
    public function setTanggalLahir($tanggal) {
        $this->tanggalLahir = $tanggal;
    }
    public function getTanggalLahir() {
        // Mengubah "2010-04-23" menjadi "23 April 2010"
        $bulan = [
            "01" => "Januari", "02" => "Februari", "03" => "Maret", "04" => "April",
            "05" => "Mei", "06" => "Juni", "07" => "Juli", "08" => "Agustus",
            "09" => "September", "10" => "Oktober", "11" => "November", "12" => "Desember"
        ];
        
        $split = explode("-", $this->tanggalLahir);
        return $split[2] . " " . $bulan[$split[1]] . " " . $split[0];
    }

    // 4. Method Tambahan: Biodata
    public function biodata() {
        return "
        Nama Lengkap : {$this->getNama()}<br>
        Jenis Kelamin : {$this->getJenisKelamin()}<br>
        Umur : {$this->getUmur()}<br>
        Tanggal Lahir : {$this->getTanggalLahir()}<br>
        ";
    }
}

// --- Instansiasi Objek & Pengujian ---

$tono = new Manusia();

// Uji Coba Validasi Umur
echo "<b>Uji Coba Validasi Umur:</b><br>";
$tono->setUmur(-5);  // Error
$tono->setUmur(5.5); // Error
$tono->setUmur(16);  // Berhasil
echo "<br>";

// Uji Coba Validasi Jenis Kelamin
echo "<b>Uji Coba Validasi Jenis Kelamin:</b><br>";
$tono->setJenisKelamin("SR"); // Error
$tono->setJenisKelamin("L"); // Berhasil
echo "<br>";

// Set data lengkap untuk Tono
$tono->setNama("Tono");
$tono->setTanggalLahir("2010-04-23");

// Tampilkan Biodata
echo "<b>Hasil Biodata:</b><br>";
echo $tono->biodata();

?>
</body>
</html>