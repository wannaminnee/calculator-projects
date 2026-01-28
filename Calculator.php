<?php
    // Logic PHP untuk menghitung
    $result = '0';
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $expression = $_POST['expression'] ?? '';
        // Filter input agar aman
        $expression = preg_replace('/[^0-9+\-\/\*\(\)\.]/', '', $expression);
        
        try {
            $result = eval("return $expression;");
        } catch (Exception $e) {
            $result = 'Error';
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="Calc.png">
    <title>Calculator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            overflow-x: hidden;
            position: relative;
            background: linear-gradient(-45deg,rgb(238, 82, 82),rgb(177, 60, 231),rgb(35, 213, 85),rgb(35, 118, 213));
            background-size: 700% 700%;
            animation: gradient 15s ease infinite;
        }

        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .shape {
            position: absolute;
            border-radius: 50%;
            opacity: 0.3;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            animation: float 6s ease-in-out infinite;
        }

        .shape:nth-child(1) {
            width: 120px;
            height: 120px;
            top: 10%;
            left: 20%;
            background: #ffffff33;
            animation-delay: 0s;
        }

        .shape:nth-child(2) {
            width: 200px;
            height: 200px;
            top: 55%;
            left: 70%;
            background: #ffffff22;
            animation-delay: 2s;
        }

        .shape:nth-child(3) {
            width: 100px;
            height: 100px;
            top: 70%;
            left: 25%;
            background: #ffffff22;
            animation-delay: 4s;
        }

        .shape:nth-child(4) {
            width: 120px;
            height: 120px;
            top: 20%;
            right: 20%;
            background: #ffffff33;
            animation-delay: 0s;
        }

        .shape:nth-child(5) {
            width: 200px;
            height: 200px;
            top: 35%;
            left: 10%;
            background: #ffffff22;
            animation-delay: 2s;
        }

        .shape:nth-child(6) {
            width: 100px;
            height: 100px;
            top: 38%;
            left: 85%;
            background: #ffffff22;
            animation-delay: 4s;
        }

        @keyframes float {
            0% {
                transform: translateY(0px) scale(1);
                box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            }
            50% {
                transform: translateY(-30px) scale(1.05);
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            }
            100% {
                transform: translateY(0px) scale(1);
                box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            }
        }

        .calculator {
            width: 100%;
            max-width: 360px;
            padding: 20px;
            border-radius: 20px;
            backdrop-filter: blur(15px);
            background: rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            color: white;
        }

        .calculator-screen {
            height: 80px;
            font-size: 2rem;
            border-radius: 15px;
            text-align: right;
            padding: 10px;
            margin-bottom: 20px;
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
            border: none;
        }

        .btn {
            font-size: 1.5rem;
            border: none;
            border-radius: 15px;
        }

        .btn:hover {
            background: rgba(255, 255, 255, 0.2);
        }
    </style>
</head>

<body>
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="shape"></div>  
    <div class="calculator text-center">
        <form method="POST" onsubmit="prepareSubmit()">
            <!-- Ini untuk tampilan -->
            <input type="text" id="display" class="calculator-screen form-control mb-3" value="<?php echo htmlspecialchars($result); ?>" readonly>

            <!-- Ini untuk mengirim ke server -->
            <input type="hidden" name="expression" id="expression">

            <div class="row g-2">
                <div class="col-3"><button type="button" class="btn btn-danger w-100" onclick="clearResult()">C</button></div>
                <div class="col-3"><button type="button" class="btn btn-secondary w-100" onclick="appendValue('(')">(</button></div>
                <div class="col-3"><button type="button" class="btn btn-secondary w-100" onclick="appendValue(')')">)</button></div>
                <div class="col-3"><button type="button" class="btn btn-warning w-100" onclick="appendValue('/')">÷</button></div>

                <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="appendValue('7')">7</button></div>
                <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="appendValue('8')">8</button></div>
                <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="appendValue('9')">9</button></div>
                <div class="col-3"><button type="button" class="btn btn-warning w-100" onclick="appendValue('*')">×</button></div>

                <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="appendValue('4')">4</button></div>
                <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="appendValue('5')">5</button></div>
                <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="appendValue('6')">6</button></div>
                <div class="col-3"><button type="button" class="btn btn-warning w-100" onclick="appendValue('-')">−</button></div>

                <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="appendValue('1')">1</button></div>
                <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="appendValue('2')">2</button></div>
                <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="appendValue('3')">3</button></div>
                <div class="col-3"><button type="button" class="btn btn-warning w-100" onclick="appendValue('+')">+</button></div>

                <div class="col-6"><button type="button" class="btn btn-light w-100" onclick="appendValue('0')">0</button></div>
                <div class="col-3"><button type="button" class="btn btn-light w-100" onclick="appendValue('.')">.</button></div>
                <div class="col-3"><button type="submit" class="btn btn-success w-100">=</button></div>
            </div>
        </form>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JavaScript handling -->
    <script>
        function appendValue(val) {
            let display = document.getElementById('display');
            if (display.value == '0' || display.value == 'Error') {
                display.value = val;
            } else {
                display.value += val;
            }
        }

        // Menghapus jawaban ke default
        function clearResult() {
            document.getElementById('display').value = '0';
        }

        // Saat form submit, copy isi display ke hidden input expression
        function prepareSubmit() {
            document.getElementById('expression').value = document.getElementById('display').value;
        }
    </script>
</body>
</html>