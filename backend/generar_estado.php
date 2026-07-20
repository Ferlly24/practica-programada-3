<?php
session_start();
header('Content-Type: application/json');

if (isset($_SESSION['transacciones']) && !empty($_SESSION['transacciones'])) {
    $transacciones = $_SESSION['transacciones'];
} else {
    $transacciones = [
        ["id" => 1, "descripcion" => "Supermercado", "monto" => 45000],
        ["id" => 2, "descripcion" => "Gasolina", "monto" => 30000],
        ["id" => 3, "descripcion" => "Restaurante", "monto" => 18500],
        ["id" => 4, "descripcion" => "Farmacia", "monto" => 8200],
        ["id" => 5, "descripcion" => "Ropa y calzado", "monto" => 52000],
    ];
}

function generarEstadoDeCuenta() {
    global $transacciones;

    $montoTotal = 0;
    $lineas     = [];
    $lineas[] = "          ESTADO DE CUENTA                   ";
    $lineas[] = "          Tarjeta de Crédito                 ";
    $lineas[] = "==============================================";
    $lineas[] = sprintf("%-5s %-25s %13s", "ID", "Descripción", "Monto");
    $lineas[] = "----------------------------------------------";

    foreach ($transacciones as $t) {
        $montoTotal += $t["monto"];
        $lineas[] = sprintf("%-5s %-25s %13s",
            $t["id"],
            $t["descripcion"],
            "₡" . number_format($t["monto"], 2)
        );
    }

    $interes         = $montoTotal * 0.026;
    $montoConInteres = $montoTotal + $interes;
    $cashback        = $montoTotal * 0.001;
    $montoFinal      = $montoConInteres - $cashback;

    $lineas[] = "==============================================";
    $lineas[] = "Monto total de contado: ₡" . number_format($montoTotal, 2);
    $lineas[] = "Interés (2.6%): ₡" . number_format($interes, 2);
    $lineas[] = "Monto total con intereses: ₡" . number_format($montoConInteres, 2);
    $lineas[] = "Cashback (0.1%): -₡" . number_format($cashback, 2);
    $lineas[] = "----------------------------------------------";
    $lineas[] = "MONTO FINAL A PAGAR: ₡" . number_format($montoFinal, 2);

    $ruta = dirname(__DIR__) . "/estado_cuenta.txt";
    $ok   = file_put_contents($ruta, implode("\n", $lineas));

    if ($ok === false) {
        echo json_encode(["success" => false, "message" => "No se pudo escribir el archivo."]);
        exit;
    }

    echo json_encode([
        "success" => true,
        "message" => "Estado de cuenta generado correctamente en estado_cuenta.txt",
        "data"    => [
            "montoTotal"      => $montoTotal,
            "interes"         => $interes,
            "montoConInteres" => $montoConInteres,
            "cashback"        => $cashback,
            "montoFinal"      => $montoFinal,
        ],
    ]);
}

generarEstadoDeCuenta();
