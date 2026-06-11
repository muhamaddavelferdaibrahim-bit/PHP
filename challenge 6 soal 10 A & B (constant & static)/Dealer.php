<html>
<head>
<title>dealer</title>
</head>
<body>
    <?php
class Kendaraan {
    public $model;

    private const DEALER = "Indo Jaya Motor";

    public static $stokUnit = 0;

    protected static $kategori = "UNIT REGULER";

    public function __construct($model) {
        $this->model = $model;
        self::$stokUnit++;
    }

    public static function cekUnit($objekKendaraan) {
        return "Unit: " . $objekKendaraan->model . " | Dealer: " . self::DEALER . " | Status: " . static::$kategori;
    }

    public static function totalStok() {
        return "Total stok di dealer: " . self::$stokUnit . " unit";
    }
}

class MobilMewah extends Kendaraan {
    protected static $kategori = "UNIT PREMIUM LIFESTYLE";

    public static function cekUnit($objekKendaraan) {

        return parent::cekUnit($objekKendaraan) . " (Garansi 10 Tahun)";
    }
}

// hasil yang benar
echo Kendaraan::totalStok() . "<br>"; 

$avanza = new Kendaraan("Avanza");
$brio = new Kendaraan("Brio");
$ferrari = new MobilMewah("Ferrari");

echo MobilMewah::cekUnit($ferrari) . "<br>"; 
echo Kendaraan::totalStok() . "<br>";

/* error code
     echo $avanza->DEALER; 
     Kendaraan::DEALER = "Dealer Lain"; 
*/
    ?>
</body>
</html>