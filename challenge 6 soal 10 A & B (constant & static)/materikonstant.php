<html>
<head>
    <title>materi</title>
</head>
<body>
    <?php
    class Siswa {
    public $nama;

    public const SEKOLAH = "SMK Wikrama Bogor";

    public static $totalSiswa = 0;

    protected static $label = "SISWA UMUM";

    public function __construct($nama) {
        $this->nama = $nama;
        self::$totalSiswa++;
    }
    public static function perkenalan($objekSiswa) {
        return " halo, nama saya " . $objekSiswa->nama . " dari " . self::SEKOLAH . " | kategori: " . static::$label;
    }
    public function perkenalanObjek() {
        return "<br>halo, nama saya $this->nama dari  " . self::SEKOLAH;
    }

    public static function tampilkanTotal() {
        return "total siswa saat ini : " . self::$totalSiswa;
    }
}

class SiswaBerprestasi extends Siswa {
    public $prestasi;

    protected static $label = "SISWA BERPRESTASI";

    public function __construct($nama, $prestasi) {
        parent:: __construct($nama);
        $this->prestasi = $prestasi;
    }
    public static function perkenalan($objekSiswa) {
        $identitasDasar = parent::perkenalan($objekSiswa);

        return $identitasDasar . " | prestasi " . $objekSiswa->prestasi;
    }
}

$putri = new SiswaBerprestasi("putri", "juara web design");
echo SiswaBerprestasi::perkenalan($putri);

/*echo Siswa::tampilkanTotal() . "<br>";

$siswa1 =new siswa("andi");
$siswa2 =new siswa("budi");
$siswa3 =new siswa("joko");

echo Siswa::tampilkanTotal();

$siswa_1 = new siswa("putri");
echo $siswa_1->perkenalan();
*/
    ?>
</body>
</html>
