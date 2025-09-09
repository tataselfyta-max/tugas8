<?php
// eval.php

$result = "";
if (isset($_POST['expression'])) {
    $expression = $_POST['expression'];

    // Untuk keamanan, kita hanya izinkan angka, operator, dan titik desimal
    if (preg_match('/^[0-9+\-.*\/() ]+$/', $expression)) {
        try {
            // Gunakan eval dengan hati-hati
            // Tambahkan return agar hasil bisa ditangkap
            $result = eval("return ($expression);");
        } catch (Throwable $e) {
            $result = "Error!";
        }
    } else {
        $result = "Ekspresi tidak valid!";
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
            background: #e3f2fd;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .calculator {
            background: #ffffff;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            text-align: center;
            width: 280px;
        }
        input[type="text"] {
            width: 90%;
            height: 40px;
            font-size: 18px;
            margin-bottom: 15px;
            text-align: right;
            padding: 5px;
            border-radius: 8px;
            border: 1px solid #90caf9;
        }
        .buttons {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
        }
        button {
            height: 50px;
            font-size: 18px;
            border: none;
            border-radius: 10px;
            background: #64b5f6;
            color: white;
            cursor: pointer;
            transition: 0.2s;
        }
        button:hover {
            background: #42a5f5;
        }
        .equal {
            grid-column: span 2;
            background: #1976d2;
        }
        .equal:hover {
            background: #0d47a1;
        }
    </style>
    <script>
        function insert(val) {
            document.getElementById("expression").value += val;
        }
        function clearInput() {
            document.getElementById("expression").value = "";
        }
    </script>
</head>
<body>
    <div class="calculator">
        <h2>Kalkulator</h2>
        <form method="post">
            <input type="text" id="expression" name="expression" value="<?php echo isset($_POST['expression']) ? htmlspecialchars($_POST['expression']) : ''; ?>">
            <div class="buttons">
                <button type="button" onclick="insert('7')">7</button>
                <button type="button" onclick="insert('8')">8</button>
                <button type="button" onclick="insert('9')">9</button>
                <button type="button" onclick="insert('/')">÷</button>

                <button type="button" onclick="insert('4')">4</button>
                <button type="button" onclick="insert('5')">5</button>
                <button type="button" onclick="insert('6')">6</button>
                <button type="button" onclick="insert('*')">×</button>

                <button type="button" onclick="insert('1')">1</button>
                <button type="button" onclick="insert('2')">2</button>
                <button type="button" onclick="insert('3')">3</button>
                <button type="button" onclick="insert('-')">-</button>

                <button type="button" onclick="insert('0')">0</button>
                <button type="button" onclick="insert('.')">.</button>
                <button type="button" onclick="clearInput()">C</button>
                <button type="button" onclick="insert('+')">+</button>

                <button type="submit" class="equal">=</button>
            </div>
        </form>
        <h3>Hasil: <?php echo $result; ?></h3>
    </div>
</body>
</html>