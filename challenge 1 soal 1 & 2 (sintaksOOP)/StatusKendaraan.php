<html>
<head>
    <title>Example</title>
</head>
<body>
<?php
    class Mobil {
    public $merek;
    public $status = "Berhenti";
    private $kecepatan;

    public function kilometer($kecepatan) {
        $this->kecepatan = $kecepatan;
    }
    public function checking() {
        return $this->kecepatan == true ? "Mobil $this->merek bawah 50KM" : "Mobil $this->merek diatas 50KM " . $this->status;
    }
}

$toyota = new Mobil();
$toyota->merek = "NMAX";
$toyota->status = "Berjalan";
$toyota->kilometer(false);
echo $toyota->checking();
?>
</body>
</html>
