<html>
<head>
    <title>liburan</title>
</head>
<body>
    <?php
    class PaketLiburan {
    protected $tujuan;
    protected $hargaDasar;

    public function __construct($tujuan, $hargaDasar) {
        $this->tujuan = $tujuan;
        $this->hargaDasar = $hargaDasar;
    }

    public function getTujuan() {
        return ucwords($this->tujuan);
    }
}

// Child Class: PaketAlam
class PaketAlam extends PaketLiburan {
    private $biayaAsuransi = 0;

    public function __construct($tujuan, $hargaDasar, $biayaAsuransi) {
        parent::__construct($tujuan, $hargaDasar);
        $this->setAsuransi($biayaAsuransi);
    }
    public function setAsuransi($biaya) {
        if ($biaya < 0 || $biaya > 500000) {
            echo "<b>Biaya asuransi tidak valid!</b><br>";
        } else {
            $this->biayaAsuransi = $biaya;
        }
    }
    
    public function hitungTotal() {
        return $this->hargaDasar + $this->biayaAsuransi;
    }

    public function tampilData() {
        echo "Destinasi: " . $this->getTujuan() . "<br>";
        echo "Harga Dasar: Rp " . number_format($this->hargaDasar, 0, ',', '.') . "<br>";
        echo "Biaya Asuransi: Rp " . number_format($this->biayaAsuransi, 0, ',', '.') . "<br>";
        echo "<b>Total Biaya: Rp " . number_format($this->hitungTotal(), 0, ',', '.') . "</b><hr>";
    }
}
// old class: PaketMewah
class PaketMewah extends PaketLiburan {
    private $levelMewah = 0;

    public function __construct($tujuan, $hargaDasar, $levelMewah) {
        parent::__construct($tujuan, $hargaDasar);
        $this->setLevel($levelMewah);
    }
    public function setLevel($angka) {
        if ($angka < 1 || $angka > 3) {
            echo "<b>Level mewah hanya tersedia 1-3</b><br>";
        } else {
            $this->levelMewah = $angka;
        }
    }

    public function getFasilitas() {
        if ($this->levelMewah == 1) {
            return "Silver Lounge";
        } if ($this->levelMewah == 2) {
            return "Gold Suite";
        } if ($this->levelMewah == 3) {
            return "Diamond Private Butler";
        }
    }

    public function tampilData() {
        echo "Destinasi: " . $this->getTujuan() . "<br>";
        echo "Harga Dasar: Rp " . number_format($this->hargaDasar, 0, ',', '.') . "<br>";
        echo "Level Mewah: " . ($this->levelMewah == 0 ? "Belum diatur" : $this->levelMewah) . "<br>";
        echo "<b>Fasilitas Khusus: " . $this->getFasilitas() . "</b><hr>";
    }
}
// mengambil yang benar
$alam = new PaketAlam("pantai kuta", 1800000, 400000 );
// $alam->setAsuransi(400000); 

$mewah = new PaketMewah("raja ampat", 28000000, 3);
// $mewah->setLevel(3);

$alam->setAsuransi(800000); // Error asuransi
$mewah->setLevel(5);       // Error level
echo "<hr>";

// hasil yang benar
$alam->tampilData();
$mewah->tampilData();
    ?>
</body>
</html>