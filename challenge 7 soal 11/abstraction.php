<html>
    <head>
        <title>abstract</title>
    </head>
<body>
    <?php
    abstract class MesinATM {

    abstract public function prosesTransaksi();

    public function tampilkanSapaan() {
        echo "<b>Selamat Datang di ATM.<br><p></b>";
    }
}

class TarikTunai extends MesinATM {

    public function prosesTransaksi() {
        echo "Uang sedang disiapkan... Silakan ambil uang Anda.<br>";
    }
}

class CekSaldo extends MesinATM {

    public function prosesTransaksi() {
        echo "Menghubungkan ke database... Saldo Anda adalah Rp 5.000.000.";
    }
}

$tarikTunai = new TarikTunai();
$tarikTunai->tampilkanSapaan();
$tarikTunai->prosesTransaksi();

$cekSaldo = new CekSaldo();
$cekSaldo->prosesTransaksi();
    ?>
</body>
</html>