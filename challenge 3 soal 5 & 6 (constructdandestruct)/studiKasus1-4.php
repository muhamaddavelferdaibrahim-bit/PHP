<html>
<head>
    <title>4 soal</title>
</head>
<body>
    <?php

// Soal 1

    class Welcome {
    private $nama;

    public function __construct($nama) {
        $this->nama = $nama;
        echo "Selamat datang, " . $this->nama . "!" . "<br>";
    }

    public function __destruct() {
        echo "Terima kasih, " . $this->nama . " telah logout." . "<br>";
    }
}

$user = new Welcome("Zeta");

// Soal 2

class Database {
    public function __construct() {
        echo "Koneksi database berhasil dibuat.<br>";
    }

    public function __destruct() {
        echo "Koneksi database ditutup.<br>";
    }
}

$db = new Database();

// Soal 3

class Shopping {
    public function __construct() {
        echo "Keranjang belanja siap digunakan.<br>";
    }

    public function __destruct() {
        echo "Keranjang telah dibersihkan.<br>";
    }
}

$cart = new Shopping();

// soal 4

class File {
    public function __construct() {
        echo "File sedang dibuka...<br>";
    }

    public function __destruct() {
        echo "File berhasil disimpan dan ditutup.<br>";
    }
}

$file = new File();
    ?>
</body>
</html>