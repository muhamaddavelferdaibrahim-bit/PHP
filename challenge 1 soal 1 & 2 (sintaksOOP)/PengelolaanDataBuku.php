<html>
<head>
    <title>Example</title>
</head>
<body>
    <?php
    class Buku {
        public $judul;
        public $penulis;
    
    public function tampilkanDetail(){
        return "Judul buku: $this->judul, Penulis: $this->penulis";
    }
    }
$laskarPelangi = new Buku();
$laskarPelangi->judul = "Laskar Pelangi";
$laskarPelangi->penulis = "Andrea Hirata";
echo $laskarPelangi->tampilkanDetail();

    ?>
</body>
</html>