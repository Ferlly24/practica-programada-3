<?php
session_start();

if (!isset($_SESSION['transacciones'])) {
    $_SESSION['transacciones'] = [
        ["id" => 1, "descripcion" => "Supermercado",    "monto" => 45000],
        ["id" => 2, "descripcion" => "Gasolina",         "monto" => 30000],
        ["id" => 3, "descripcion" => "Restaurante",      "monto" => 18500],
        ["id" => 4, "descripcion" => "Farmacia",          "monto" => 8200],
        ["id" => 5, "descripcion" => "Ropa y calzado",   "monto" => 52000],
    ];
}

$transacciones = $_SESSION['transacciones'];

function registrarTransaccion($id, $descripcion, $monto) {
    global $transacciones;
    array_push($transacciones, [
        "id"          => $id,
        "descripcion" => $descripcion,
        "monto"       => $monto,
    ]);
    $_SESSION['transacciones'] = $transacciones;
}

function generarEstadoDeCuenta() {
    global $transacciones;

    $montoTotal = 0;
    foreach ($transacciones as $t) {
        $montoTotal += $t["monto"];
    }

    $interes         = $montoTotal * 0.026;
    $montoConInteres = $montoTotal + $interes;
    $cashback        = $montoTotal * 0.001;
    $montoFinal      = $montoConInteres - $cashback;

    return compact("montoTotal", "interes", "montoConInteres", "cashback", "montoFinal");
}

$resumen = generarEstadoDeCuenta();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estado de Cuenta – Tarjeta de Crédito</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>

<div class="dashboard-container">

    <aside class="sidebar p-4 d-flex flex-column">
        <div class="brand mb-4 d-flex align-items-center gap-2">
            <i class="bi bi-credit-card-2-front fs-4"></i>
            <span>Tarjeta de Crédito</span>
        </div>
        <ul class="list-unstyled m-0 flex-grow-1">
            <li class="p-3 mb-2 d-flex align-items-center gap-2 active">
                <i class="bi bi-house-door"></i> Inicio
            </li>
        </ul>
    </aside>

    <main class="d-flex flex-column">

        <header class="toolbar bg-white p-3 d-flex justify-content-between align-items-center">
            <h1 class="m-0 fs-4 fw-bold text-dark">
                <i class="bi bi-wallet2 me-2 text-primary"></i>Estado de Cuenta
            </h1>
            <div class="d-flex align-items-center gap-3">
                <button id="btnGenerar" class="btn btn-primary rounded-3 px-4">
                    <i class="bi bi-file-earmark-text me-2"></i>Generar estado_cuenta.txt
                </button>
            </div>
        </header>

        <div class="p-4 flex-grow-1">

            <div class="row g-4 mb-4">
                <div class="col-sm-6 col-xl-3">
                    <div class="card-custom text-center">
                        <div class="text-muted small mb-1">Monto de contado</div>
                        <div class="fw-bold fs-5 text-dark">₡<?= number_format($resumen["montoTotal"], 2) ?></div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card-custom text-center">
                        <div class="text-muted small mb-1">Interés (2.6%)</div>
                        <div class="fw-bold fs-5 text-danger">₡<?= number_format($resumen["interes"], 2) ?></div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card-custom text-center">
                        <div class="text-muted small mb-1">Cashback (0.1%)</div>
                        <div class="fw-bold fs-5 text-success">-₡<?= number_format($resumen["cashback"], 2) ?></div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card-custom text-center">
                        <div class="text-muted small mb-1">Monto final a pagar</div>
                        <div class="fw-bold fs-5 text-primary">₡<?= number_format($resumen["montoFinal"], 2) ?></div>
                    </div>
                </div>
            </div>

            <div class="row g-4">

                <div class="col-lg-7">
                    <div class="card-custom h-100">
                        <div class="card-title">
                            <i class="bi bi-receipt me-2 text-primary"></i>Transacciones registradas
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Descripción</th>
                                        <th class="text-end">Monto</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($transacciones as $t): ?>
                                    <tr>
                                        <td>
                                            <span class="badge bg-secondary"><?= (int)$t["id"] ?></span>
                                        </td>
                                        <td><?= htmlspecialchars($t["descripcion"]) ?></td>
                                        <td class="text-end fw-semibold">₡<?= number_format($t["monto"], 2) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr class="table-light">
                                        <td colspan="2" class="fw-bold">Total</td>
                                        <td class="text-end fw-bold">₡<?= number_format($resumen["montoTotal"], 2) ?></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card-custom h-100">
                        <div class="card-title">
                            <i class="bi bi-calculator me-2 text-primary"></i>Resumen financiero
                        </div>

                        <div class="summary-row">
                            <span class="label">Monto total de contado</span>
                            <span class="value">₡<?= number_format($resumen["montoTotal"], 2) ?></span>
                        </div>
                        <div class="summary-row">
                            <span class="label">Interés (2.6%)</span>
                            <span class="value text-danger">+ ₡<?= number_format($resumen["interes"], 2) ?></span>
                        </div>
                        <div class="summary-row">
                            <span class="label">Monto con intereses</span>
                            <span class="value">₡<?= number_format($resumen["montoConInteres"], 2) ?></span>
                        </div>
                        <div class="summary-row">
                            <span class="label">Cashback (0.1%)</span>
                            <span class="value text-success">- ₡<?= number_format($resumen["cashback"], 2) ?></span>
                        </div>
                        <div class="summary-row total">
                            <span class="label">MONTO FINAL A PAGAR</span>
                            <span class="value text-primary">₡<?= number_format($resumen["montoFinal"], 2) ?></span>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </main>
</div>

<button class="btn btn-primary btn-flotante" data-bs-toggle="modal" data-bs-target="#modalTransaccion" title="Nueva transacción">+</button>

<div class="modal fade" id="modalTransaccion" tabindex="-1" aria-labelledby="modalTransaccionLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="modalTransaccionLabel">
                    <i class="bi bi-plus-circle me-2 text-primary"></i>Registrar Transacción
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form id="frmTransaccion">
                <div class="modal-body pt-3">
                    <div class="mb-3">
                        <label for="inputDescripcion" class="form-label fw-semibold">Descripción</label>
                        <input type="text" class="form-control" id="inputDescripcion" name="descripcion"
                               placeholder="Ej. Supermercado" maxlength="50" required>
                    </div>
                    <div class="mb-3">
                        <label for="inputMonto" class="form-label fw-semibold">Monto (₡)</label>
                        <input type="number" class="form-control" id="inputMonto" name="monto"
                               placeholder="0.00" min="0.01" step="0.01" required>
                    </div>
                    <small id="msgErrorTransaccion" class="text-danger d-block"></small>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" id="btnGuardarTransaccion" class="btn btn-primary rounded-3 px-4">
                        <i class="bi bi-check-circle me-2"></i>Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="toast-container">
    <div id="toastEstado" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="toastMsg">
                Operación completada.
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Cerrar"></button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="./js/main.js"></script>
</body>
</html>
