document.addEventListener('DOMContentLoaded', function () {

    const btnGenerar = document.getElementById('btnGenerar');
    const toastEl    = document.getElementById('toastEstado');
    const toastMsg   = document.getElementById('toastMsg');
    const toastObj   = new bootstrap.Toast(toastEl, { delay: 4000 });

    if (btnGenerar) {
        btnGenerar.addEventListener('click', function () {
            btnGenerar.disabled = true;
            btnGenerar.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Generando...';

            fetch('./backend/generar_estado.php')
                .then(function (res) {
                    if (!res.ok) throw new Error('Error HTTP ' + res.status);
                    return res.json();
                })
                .then(function (data) {
                    toastEl.classList.toggle('text-bg-success', data.success);
                    toastEl.classList.toggle('text-bg-danger',  !data.success);
                    toastMsg.textContent = data.message || 'Operación completada.';
                    toastObj.show();
                })
                .catch(function (err) {
                    toastEl.classList.remove('text-bg-success');
                    toastEl.classList.add('text-bg-danger');
                    toastMsg.textContent = 'Error al conectar con el servidor.';
                    toastObj.show();
                    console.error(err);
                })
                .finally(function () {
                    btnGenerar.disabled = false;
                    btnGenerar.innerHTML = '<i class="bi bi-file-earmark-text me-2"></i>Generar estado_cuenta.txt';
                });
        });
    }

    const frmTransaccion = document.getElementById('frmTransaccion');
    const msgError       = document.getElementById('msgErrorTransaccion');
    const btnGuardar     = document.getElementById('btnGuardarTransaccion');

    if (frmTransaccion) {
        frmTransaccion.addEventListener('submit', function (e) {
            e.preventDefault();
            msgError.textContent = '';
            btnGuardar.disabled  = true;
            btnGuardar.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Guardando...';

            const formData = new FormData(frmTransaccion);

            fetch('./backend/registrar_transaccion.php', {
                method: 'POST',
                body:   formData,
            })
                .then(function (res) {
                    if (!res.ok) throw new Error('Error HTTP ' + res.status);
                    return res.json();
                })
                .then(function (data) {
                    if (data.success) {
                        window.location.reload();
                    } else {
                        msgError.textContent = data.message || 'No se pudo registrar la transacción.';
                    }
                })
                .catch(function (err) {
                    msgError.textContent = 'Error al conectar con el servidor.';
                    console.error(err);
                })
                .finally(function () {
                    btnGuardar.disabled  = false;
                    btnGuardar.innerHTML = '<i class="bi bi-check-circle me-2"></i>Guardar';
                });
        });
    }
});

