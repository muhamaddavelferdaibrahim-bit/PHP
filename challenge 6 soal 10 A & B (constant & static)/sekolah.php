<html>
    <head>
        <title>dealer</title>
    </head>
<body>
    <?php
class Siswa {
    public $nama;

    const SEKOLAH = "SMK Wikrama Bogor";

    public static $totalSiswa = 0;
    
    protected static $label = "SISWA UMUM";

    public function __construct($nama) {
        $this->nama = $nama;
        self::$totalSiswa++;
    }

    public static function perkenalan($objekSiswa) {
        return "Halo, nama saya " . $objekSiswa->nama . " dari " . self::SEKOLAH . ". Kategori: " . static::$label;
    }

    public static function tampilkanTotal() {
        return "Total siswa saat ini: " . self::$totalSiswa;
    }
}

class SiswaBerprestasi extends Siswa {

    protected static $label = "SISWA BERPRESTASI";

    public static function perkenalan($objekSiswa, $prestasi = "") {
        return parent::perkenalan($objekSiswa) . ". Prestasi: " . $prestasi;
    }
}

// Hasil
echo Siswa::tampilkanTotal() . "<br>"; 

$andi = new Siswa("Andi");
$budi = new Siswa("Budi");

$putri = new SiswaBerprestasi("Putri");
$PrestasiPutri = "Juara Web Design";

echo Siswa::perkenalan($andi) . "<br>";
echo SiswaBerprestasi::perkenalan($putri, $PrestasiPutri) . "<br>";

echo Siswa::tampilkanTotal() . "<br>";

/* Uji Coba Error
      echo $this->SEKOLAH; 
      Siswa::SEKOLAH = "Sekolah Lain";
    
*/
    ?>
</body>
</html>