<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pesanan</title>
    <style>
        .box {
            border: 1px solid black;
            padding: 10px 20px;
            width: 500px;
            display: block;
            margin: 10% auto;
        }
    </style>
</head>
<body>
    <div class="box">
        <h1 style="text-align: center">Daftar Pesanan</h1>
        <?php 
        $pesanan = [
            //array multidimensi : $pesanan[0]["nama"]
            [
                "nama" => "Nasi Goreng",
                "Kategori" => "Makanan",
                "Jumlah" => 2
            ],
            [
                "nama"=> "Pisang Goreng",
                "Kategori" => "Makanan",
                "Jumlah" => 2
            ],
                        [
                "nama"=> "Teh Jeruk",
                "Kategori" => "Minuman",
                "Jumlah" => 1
            ]
        ];

        echo "<col>";
        foreach ($pesanan as $index => $value) {
            echo "<li>" . $value['nama'] . " Jumlah : <br>" . ($value["Jumlah"] ?? '-') . "<br>" .
            ($value['Kategori'] == "Makanan" ? "Siapkan <span style='color: green'>Piring</span>" 
            : "Siapkan <span style='color: red'>Gelas</span>") . " <li>";
        }
        echo "</ol>";
        ?>
        <button style="display: block; margin: auto;" onclick="showprompt()">Pesan Sekarang</button>
        </div>
        <script>
            function showprompt() {
                prompt("Masukan Nama Pembeli: ")
            }
        </script>
    </div>
</body>
</html>