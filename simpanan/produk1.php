<html>
<head>
    <title>kopi</title>
</head>
<body>
    <?php
    class produk {
        private $nama;
        private $harga;

        public function getNama() {
            return $this->nama;
        }

        public function setNama($nama) {
            $this->nama = $nama;
        }
        public function getHarga() {
            return "Rp " . number_format($this->harga, 0, ',', '.');
        }

        public function setHarga($harga) {
            if ($harga < 0) {
                echo "Harga tidak boleh negatif ! <br>";
            } else {
                $this->harga = $harga;
            }
        }
    }
    $kopi = new produk();

    $kopi->setNama("Kopi Luwak");
    $kopi->setHarga(3000);
    $kopi->setHarga(-50); // Contoh harga negatif

    echo "Nama Produk: " . $kopi->getNama() . "<br>";
    echo "Harga Produk: " . $kopi->getHarga();
    ?>
</body>
</html>