<?php
$result = "";
if (isset($_POST['hitung'])) {
    $angka1 = $_POST['angka1'];
    $angka2 = $_POST['angka2'];
    $operator = $_POST['operator'];

    switch ($operator) {
        case '+':
            $result = $angka1 + $angka2;
            break;
        case '-':
            $result = $angka1 - $angka2;
            break;
        case '*':
            $result = $angka1 * $angka2;
            break;
        case '/':
            $result = ($angka2 != 0) ? $angka1 / $angka2 : "Tidak bisa dibagi 0!";
            break;
        default:
            $result = "Operator tidak valid";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #89f7fe, #66a6ff);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .calc {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.25);
            text-align: center;
            width: 300px;
            animation: fadeIn 1s ease;
        }
        .calc h2 {
            margin-bottom: 20px;
            color: #1e90ff;
        }
        input[type="number"] {
            width: 90%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 8px;
            border: 2px solid #1e90ff;
            text-align: center;
            font-size: 16px;
        }
        select {
            padding: 10px;
            border-radius: 8px;
            border: 2px solid #1e90ff;
            margin: 10px 0;
            font-size: 16px;
        }
        button {
            background: #1e90ff;
            color: #fff;
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
            margin: 5px;
        }
        button:hover {
            background: #003366;
            transform: scale(1.05);
        }
        .result {
            margin-top: 20px;
            font-size: 18px;
            font-weight: bold;
            color: #003366;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.8); }
            to { opacity: 1; transform: scale(1); }
        }
    </style>
</head>
<body>
    <div class="calc">
        <h2>🧮 Kalkulator</h2>
        <form method="post">
            <input type="number" name="angka1" placeholder="Masukkan angka pertama" required><br>
            <input type="number" name="angka2" placeholder="Masukkan angka kedua" required><br>
            
            <select name="operator" required>
                <option value="+">➕ Tambah</option>
                <option value="-">➖ Kurang</option>
                <option value="*">✖ Kali</option>
                <option value="/">➗ Bagi</option>
            </select><br>
            
            <button type="submit" name="hitung">Hitung</button>
            <button type="reset">Reset</button>
        </form>

        <?php if ($result !== ""): ?>
            <div class="result">
                Hasil: <?= $result ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>