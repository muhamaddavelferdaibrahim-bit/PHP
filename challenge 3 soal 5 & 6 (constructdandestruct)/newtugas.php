<html>
<head>
    <title>tugas constructor</title>
</head>
<body>
    <?php
    class produk {
        private $nama;
        private $jenis;
        private $harga;
        public function __construct($nama, $jenis, $harga) {
            $this->nama = $nama;
            $this->jenis = $jenis;
            $this->harga = $harga;

            echo "Produk: $this->nama, Jenis: $this->jenis, Harga: Rp $this->harga <br>";
        }
        public function __destruct() {
            echo "objek \"$this->nama\" telah dihancurkan dari memori <br>";
        }
    }
    $produk1 = new produk("indomie", "makanan", 3000);
    $produk2 = new produk("teh", "minuman", 5000);
    echo "<hr>";
    
    ?> 
</body>
</html>