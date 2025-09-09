<?php
// function.php - Kalkulator lucu imut

function hitung($angka1, $angka2, $operator) {
    switch ($operator) {
        case '+':
            return $angka1 + $angka2;
        case '-':
            return $angka1 - $angka2;
        case '*':
            return $angka1 * $angka2;
        case '/':
            return $angka2 != 0 ? $angka1 / $angka2 : "❌ Tidak bisa dibagi 0!";
        default:
            return "⚠ Operator tidak valid!";
    }
}

$hasil = "";
if (isset($_POST['hitung'])) {
    $angka1 = $_POST['angka1'];
    $angka2 = $_POST['angka2'];
    $operator = $_POST['operator'];

    $hasil = hitung($angka1, $angka2, $operator);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Lucu</title>
    <style>
        body {
            font-family: 'Comic Sans MS', cursive, sans-serif;
            background: #ffeedd;
            text-align: center;
            margin: 0;
            padding: 0;
        }

        .kalkulator {
            margin: 60px auto;
            padding: 25px;
            width: 320px;
            background: #fffaf0;
            border: 4px dashed #ffb6c1;
            border-radius: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
        }

        h2 {
            color: #ff69b4;
            margin-bottom: 20px;
            font-size: 24px;
        }

        input, select {
            padding: 12px;
            margin: 8px 0;
            border: 2px solid #87cefa;
            border-radius: 15px;
            width: 90%;
            font-size: 16px;
            outline: none;
            text-align: center;
            background: #f0f8ff;
        }

        input:focus, select:focus {
            border-color: #ffb6c1;
            background: #fff0f5;
        }

        button {
            background: #87ceeb;
            border: none;
            padding: 12px 20px;
            border-radius: 20px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
            transition: 0.2s;
        }

        button:hover {
            background: #ffb6c1;
            color: white;
        }

        .hasil {
            margin-top: 20px;
            font-size: 18px;
            color: #ff4500;
            font-weight: bold;
            background: #fff0f5;
            padding: 10px;
            border-radius: 15px;
            border: 2px dotted #ff69b4;
        }
    </style>
</head>
<body>
    <div class="kalkulator">
        <h2>💖 Kalkulator Lucu 💖</h2>
        <form method="post">
            <input type="number" name="angka1" placeholder="🌸 Angka pertama" required>
            <br>
            <select name="operator" required>
                <option value="+">➕ Tambah</option>
                <option value="-">➖ Kurang</option>
                <option value="*">✖ Kali</option>
                <option value="/">➗ Bagi</option>
            </select>
            <br>
            <input type="number" name="angka2" placeholder="🌼 Angka kedua" required>
            <br>
            <button type="submit" name="hitung">✨ Hitung Yuk ✨</button>
        </form>

        <?php if ($hasil !== ""): ?>
            <div class="hasil">🎉 Hasilnya adalah: <?= $hasil ?> 🎉</div>
        <?php endif; ?>
    </div>
</body>
</html>