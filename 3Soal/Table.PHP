<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Table</title>
    <style>
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px 0;
            font-family: Arial, sans-serif;
        }
        th, td {
            border: 1px solid #333;
            padding: 12px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <table border="1">
        <thead>
            <tr>
                <th>No.</th>
                <th>NIS</th>
                <th>Nama</th>
                <th>Jurusan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Data disusun per baris (Setiap array adalah satu baris data mahasiswa)
            $mahasiswa = [
                ["1", "12510846", "Blue", "pplg"],
                ["2", "12510934", "Red", "dkv"],
                ["3", "12569869", "White", "Tjkt"]
            ];

            // Looping untuk mencetak 3 baris data
            foreach ($mahasiswa as $row) {
                echo "<tr>";
                // Looping untuk mencetak 4 kolom (No, ID, Nama, Jurusan)
                foreach ($row as $data) {
                    echo "<td>$data</td>";
                }
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
    </div>
</body>
</html>