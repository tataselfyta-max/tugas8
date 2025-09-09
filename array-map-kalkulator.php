<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator array_map</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #e3f2fd;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .calc {
            background: #ffffff;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0px 4px 8px rgba(0,0,0,0.2);
            width: 300px;
            text-align: center;
        }
        input, select, button {
            margin: 8px 0;
            padding: 10px;
            width: 90%;
            border-radius: 8px;
            border: 1px solid #f090f9ff;
            font-size: 16px;
        }
        button {
            background: #f090f9ff;
            color: white;
            cursor: pointer;
            border: none;
        }
        button:hover {
            background: #a0357cff;
        }
        h2 {
            color: #861681ff;
        }
    </style>
</head>
<body>

<div class="calc">
    <h2>Kalkulator array_map</h2>
    <form method="post">
        <input type="number" name="angka1" placeholder="Masukkan Angka 1" required>
        <input type="number" name="angka2" placeholder="Masukkan Angka 2" required>
        <select name="operasi">
            <option value="tambah">+</option>
            <option value="kurang">-</option>
            <option value="kali">×</option>
            <option value="bagi">÷</option>
        </select>
        <button type="submit">Hitung</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $angka1 = $_POST['angka1'];
        $angka2 = $_POST['angka2'];
        $operasi = $_POST['operasi'];

        // masukkan angka ke array
        $data = [$angka1, $angka2];

        // fungsi operasi pakai array_map
        $hasil = array_map(function($a, $b) use ($operasi) {
            switch ($operasi) {
                case "tambah": return $a + $b;
                case "kurang": return $a - $b;
                case "kali": return $a * $b;
                case "bagi": return ($b != 0) ? $a / $b : "Tidak bisa dibagi 0";
            }
        }, [$angka1], [$angka2]); // array_map butuh array

        echo "<h3>Hasil: " . $hasil[0] . "</h3>";
    }
    ?>
</div>

</body>
</html>