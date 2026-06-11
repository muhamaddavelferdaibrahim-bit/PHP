<html>
<head>
    <title>constructor</title>
</head>
<body>
    <?php
    // Membuat kelas Manusia dengan constructor
    class Manusia {
        // Properti kelas
        private string $nama;
        private int $umur;
        private string $jenisKelamin;
        // Constructor untuk menginisialisasi properti saat objek dibuat
        public function __construct($nama, $umur, $jenisKelamin) {
            $this->nama = $nama;
            $this->umur = $umur;
            $this->jenisKelamin = $jenisKelamin;
            echo "objek $this->nama telah dibuat <br>";
        }
        // Method untuk menampilkan informasi manusia
        private function makan() {
            return "mengembalikan string";
        }
        private function jalan() {
            return "mengembalikan string";
        }
        private function belajar() {
            return "mengembalikan string";
        }
        // Destructor untuk membersihkan objek saat tidak digunakan lagi
        public function __destruct() {
            echo "objek $this->nama telah dihancurkan <br>";
        }

    }
    // Membuat objek dari kelas Manusia
    $Tono = new Manusia("Tono", 12, "Laki-laki");
    $Tini = new Manusia("Tini", 12, "Perempuan");
    ?>
</body>
</html>