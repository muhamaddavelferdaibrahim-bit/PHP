<html>
<head>
    <title>Encapsulation</title>
</head>
<body>
    <?php
    class Manusia {
    private $saldoBank;

    public function __construct($saldoAwal) {
        $this->saldoBank = $saldoAwal;
    }

    public function getSaldo() {
        return "Saldo saat ini: Rp " . $this->saldoBank;
    }

    public function setSetorTunai($jumlahSetoran) {
        $this->saldoBank += $jumlahSetoran;
    }
}

$pakDono = new Manusia(5000);
echo $pakDono->getSaldo() . "<br>"; // 1
$pakDono->setSetorTunai(2000); // 2
echo $pakDono->getSaldo(); // 3
//echo $pakDono->saldoBank(100000); // 4
    ?>
</body>
</html>