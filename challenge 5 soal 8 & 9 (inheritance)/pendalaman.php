<html>
<head>
<title>pendalaman</title>
<body>
    <?php
    // inheritance
class User {
    public $nama;

    public function __construct($nama) {
        $this->nama = $nama;
    }

    public function tampilUser() {
        echo "Nama User : " . $this->nama . "<br>";
    }
}
    // admin dan user
class Admin extends User {
    public function role() {
        echo $this->nama . " adalah seorang Admin Hotel.<br>";
    }
}

class Customer extends User {
    public function role() {
        echo $this->nama . " adalah seorang Customer Hotel.<br>";
    }
}
    // Polymorphism
class Kamar {
    public function detailKamar() {
        echo "Detail kamar hotel<br>";
    }
}

class Suite extends Kamar {
    public function detailKamar() {
        echo "Kamar Suite : Tempat tidur king size, jacuzzi, ruang tamu.<br>";
    }
}

class Deluxe extends Kamar {
    public function detailKamar() {
        echo "Kamar Deluxe : Tempat tidur queen size, balkon, TV.<br>";
    }
}

class Standard extends Kamar {
    public function detailKamar() {
        echo "Kamar Standar : Tempat tidur single, kipas angin.<br>";
    }
}

// hasil Inheritance
$admin1 = new Admin("Andi");
$customer1 = new Customer("Budi");

$admin1->role();
$customer1->role();

//Hasil Polymorphism
$kamar1 = new Suite();
$kamar2 = new Deluxe();
$kamar3 = new Standard();

$kamar1->detailKamar();
$kamar2->detailKamar();
$kamar3->detailKamar();
    ?>
</body>
</html?