<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Los 10 primeros numeros primos</title>
</head>
<body>
    <h1>Los 10 primeros numeros primos</h1>

    <?php
    $primos = [];
    $numero = 2;

    while (count($primos) < 10) {
        $esPrimo = true;

        for ($divisor = 2; $divisor * $divisor <= $numero; $divisor++) {
            if ($numero % $divisor === 0) {
                $esPrimo = false;
                break;
            }
        }

        if ($esPrimo) {
            $primos[] = $numero;
        }

        $numero++;
    }

    echo implode(", ", $primos);
    ?>
</body>
</html>
