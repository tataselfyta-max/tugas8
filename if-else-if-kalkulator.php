<?php
$hasil = "";
$angka1 = "";
$angka2 = "";
$operator = "";

if (isset($_POST['hitung'])) {
    $angka1 = $_POST['angka1'];
    $angka2 = $_POST['angka2'];
    $operator = $_POST['operator'];

    if ($operator == "+") {
        $hasil = $angka1 + $angka2;
    } elseif ($operator == "-") {
        $hasil = $angka1 - $angka2;
    } elseif ($operator == "*") {
        $hasil = $angka1 * $angka2;
    } elseif ($operator == "/") {
        if ($angka2 != 0) {
            $hasil = $angka1 / $angka2;
        } else {
            $hasil = "Error (÷0)";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator If ElseIf</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #e0f7fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .calculator {
            background: #0288d1;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
            width: 300px;
        }
        .display {
            background: #fff;
            height: 60px;
            border-radius: 10px;
            margin-bottom: 15px;
            text-align: right;
            padding: 15px;
            font-size: 22px;
            font-weight: bold;
            color: #0288d1;
            overflow: hidden;
        }
        .buttons {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }
        button {
            padding: 20px;
            font-size: 18px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            background: #4fc3f7;
            color: #fff;
            font-weight: bold;
            transition: 0.2s;
        }
        button:hover {
            background: #0277bd;
            transform: scale(1.05);
        }
        .operator {
            background: #ff7043;
        }
        .operator:hover {
            background: #e64a19;
        }
        .equal {
            background: #66bb6a;
            grid-column: span 2;
        }
        .equal:hover {
            background: #388e3c;
        }
        .clear {
            background: #ef5350;
            grid-column: span 2;
        }
        .clear:hover {
            background: #c62828;
        }
    </style>
</head>
<body>
    <div class="calculator">
        <form method="post">
            <div class="display">
                <?php 
                if ($hasil !== "") {
                    echo $hasil;
                } elseif ($angka1 !== "" && $operator !== "" && $angka2 !== "") {
                    echo $angka1 . " " . $operator . " " . $angka2;
                } else {
                    echo "0";
                }
                ?>
            </div>
            <input type="hidden" name="angka1" id="angka1" value="<?= $angka1 ?>">
            <input type="hidden" name="angka2" id="angka2" value="<?= $angka2 ?>">
            <input type="hidden" name="operator" id="operator" value="<?= $operator ?>">

            <div class="buttons">
                <button type="button" onclick="addNumber('7')">7</button>
                <button type="button" onclick="addNumber('8')">8</button>
                <button type="button" onclick="addNumber('9')">9</button>
                <button type="button" class="operator" onclick="setOperator('/')">÷</button>

                <button type="button" onclick="addNumber('4')">4</button>
                <button type="button" onclick="addNumber('5')">5</button>
                <button type="button" onclick="addNumber('6')">6</button>
                <button type="button" class="operator" onclick="setOperator('*')">×</button>

                <button type="button" onclick="addNumber('1')">1</button>
                <button type="button" onclick="addNumber('2')">2</button>
                <button type="button" onclick="addNumber('3')">3</button>
                <button type="button" class="operator" onclick="setOperator('-')">−</button>

                <button type="button" onclick="addNumber('0')">0</button>
                <button type="button" onclick="addNumber('.')">.</button>
                <button type="button" class="operator" onclick="setOperator('+')">+</button>

                <button type="submit" name="hitung" class="equal">=</button>
                <button type="button" class="clear" onclick="clearCalc()">C</button>
            </div>
        </form>
    </div>

    <script>
        let angka1 = document.getElementById("angka1");
        let angka2 = document.getElementById("angka2");
        let operator = document.getElementById("operator");

        function addNumber(num) {
            if (operator.value === "") {
                angka1.value += num;
            } else {
                angka2.value += num;
            }
            document.querySelector(".display").innerText = angka1.value + " " + operator.value + " " + angka2.value;
        }

        function setOperator(op) {
            if (angka1.value !== "") {
                operator.value = op;
                document.querySelector(".display").innerText = angka1.value + " " + operator.value;
            }
        }

        function clearCalc() {
            angka1.value = "";
            angka2.value = "";
            operator.value = "";
            document.querySelector(".display").innerText = "0";
        }
    </script>
</body>
</html>