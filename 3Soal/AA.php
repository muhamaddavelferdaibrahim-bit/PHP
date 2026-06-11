<html>
    <head>
        <title>AA</title>
    </head>
<body>
    <?php
    class Hotel {
    public $model;

    private const HOTEL = "mewah";

    public static $stokUnit = 0;

    protected static $kategorinya = "UNIT MISKIN";

    public $nama;

    public function __construct($model) {
        $this->model = $model;
        self::$stokUnit++;
    }
    public static function cekUnit($objekKendaraan) {
        return "Unit: " . $objekKendaraan->model . " | Dealer: " . self::HOTEL . " | Status: " . static::$kategorinya;
    }

    public static function totalStok() {
        return "Total stok di dealer: " . self::$stokUnit . " unit";
    }
}

class HotelMewah extends hotel {
    protected static $kategori = "UNIT MEWAH";

    public static function cekUnit($objekKendaraan) {

        return parent::cekUnit($objekKendaraan);
    }
}

// hasil yang benar
echo Hotel::totalStok() . "<br>"; 

$DIA = new hotel("D");
$SAYA = new hotel("S");
$AKU = new HotelMewah("A");

echo HotelMewah::cekUnit($AKU) . "<br>"; 
echo Hotel::totalStok() . "<br>";





?>
</body>
</html>