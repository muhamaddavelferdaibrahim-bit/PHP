<html>
<head>
    <title>Example</title>
</head>
<body>
    <?php
    Class produk {
    public $namaBarang;
    public $harga;

    public function formatHarga() {
        return " adalah : {$this->namaBarang} Dengan harga Rp : {$this->harga}";
    }
}

$laptop = new produk();
$laptop->namaBarang = "Pongo";
$laptop->harga = 300000000;
echo $laptop->formatHarga();

$mouse = new produk();
$mouse->namaBarang = "Inphic";
$mouse->harga = 1500000;
echo $mouse->formatHarga();
?>
</body>
</html>