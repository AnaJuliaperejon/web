<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calculadora PHP</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 80vh;
            background: #f3f3f3;
        }
        .calc-container {
            background: rgb(253, 253, 253);
            padding: 22px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            width: 270px;
            height: 320px;
        }
        .display {
            width: 92%;
            height: 50px;
            margin-bottom: 8px;
            font-size: 22px;
            text-align: right;
            padding: 10px;
            border: 1px solid #f3f2f2;
            border-radius: 8px;
            background: #eeeded;
        }
        .buttons {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 6px;
        }

        button {
            padding: 15px;
            font-size: 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            background: #eeeded;
        }
        button:active {
            background: #e2e2e2;
        }

        .equal {
        
            background: #c7a6ec;
            color: white;
        }
        .equal:active {
            background: #ac88d4;
        }
    </style>
</head>
<body>
<div class="calc-container">
    <form action="controller.php" method="post" id="calcForm">
        <input type="text" id="display" class="display" readonly>

        <!-- campos ocultos que serão enviados -->
        <input type="hidden" name="num1" id="num1">
        <input type="hidden" name="num2" id="num2">
        <input type="hidden" name="operacao" id="operacao">

        <div class="buttons">
            <button type="button" onclick="appendNumber('7')">7</button>
            <button type="button" onclick="appendNumber('8')">8</button>
            <button type="button" onclick="appendNumber('9')">9</button>
            <button type="button" onclick="setOperation('dividir')">÷</button>

            <button type="button" onclick="appendNumber('4')">4</button>
            <button type="button" onclick="appendNumber('5')">5</button>
            <button type="button" onclick="appendNumber('6')">6</button>
            <button type="button" onclick="setOperation('multiplicar')">×</button>

            <button type="button" onclick="appendNumber('1')">1</button>
            <button type="button" onclick="appendNumber('2')">2</button>
            <button type="button" onclick="appendNumber('3')">3</button>
            <button type="button" onclick="setOperation('subtrair')">−</button>

             <button type="button" onclick="appendNumber('.')">.</button>
            <button type="button" onclick="appendNumber('0')">0</button>
           
            <button type="button" onclick="setOperation('somar')">+</button>
            <button type="submit" class="equal">=</button>
            
        </div>
    </form>
</div>

<script>
    let currentInput = "";
    let firstNumber = "";
    let operation = "";

    function appendNumber(num) {
        currentInput += num;
        document.getElementById("display").value = currentInput;
    }

    function setOperation(op) {
        if (currentInput === "") return;
        firstNumber = currentInput;
        operation = op;
        currentInput = "";
        document.getElementById("display").value = "";
    }

    // Antes de enviar, coloca os valores nos inputs ocultos
    document.getElementById("calcForm").addEventListener("submit", function(e) {
        if (firstNumber === "" || currentInput === "" || operation === "") {
            e.preventDefault();
            alert("Operação incompleta!");
            return;
        }
        document.getElementById("num1").value = firstNumber;
        document.getElementById("num2").value = currentInput;
        document.getElementById("operacao").value = operation;
    });
</script>
</body>
</html>