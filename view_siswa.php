<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        /* ====GLOBAL STYLE==== */
        body {
            background-color: #f8f8f8;
        }

        div.container {
            width: 960px
            padding: 10px 50px 50px;
            background-color: white;
            margin: 20px auto;
            box-shadow: 1px 0px 10px, -1px 0px 10px;
        }

        h1 {
            text-align: center;
            font-family: Cambria, "Times New Roman", serif;
            clear: both;
        }

        /* =====TABLE===== */
        table {
            border-collapse: collapse;
            border-spacing: 0;
            border: 1px black solid;
            width: 100%
        }

        th,
        td {
            padding: 8px 15px;
            border: 1px black solid;
        }

        tr:nth-child(2n+3) {
            background-color: #f2f2f2:
        }
    </style>    
</head>

<body>
    <div class="container">
        <h1>Data Siswa</h1>
        <table border="1">
            <tr>
               <th>nis</th>
               <th>nama</th>
               <th>tempat lahir</th>
               <th>tanggal lahir</th>
               <th>kelas</th>
               <th>jurusan</th>
               <th>nilai</th>
            </tr>
            <?php
            foreach ($isiTabelSiswa as $data) {
                //koncversi date MySQL (yyyy-mm-dd) menjadi dd-mm-yyyy
                $tanggal_php = strtotime($data["tanggal_lahir"]);
                $tanggal = date("d - m - Y", $tanggal_php);

                echo "<tr";
                echo "<td>$data[nis]</td>";
                echo "<td>$data[nama]</td>";
                echo "<td>$data[tanggal_lahir]</td>";
                echo "<td>$tanggal</td>";
                echo "<td>$data[kelas]</td>";
                echo "<td>$data[jurusan]</td>";
                echo "<td>$data[nilai]</td>";
                echo "</tr";
            }
            ?>
        </table>
    </div>
</body>

</html>