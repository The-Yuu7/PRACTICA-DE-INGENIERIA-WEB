document.addEventListener('DOMContentLoaded', () => {
    const fiscaliaSelects = document.querySelectorAll('[data-target]');

    fiscaliaSelects.forEach((select) => {
        const targetSelector = select.dataset.target;
        const target = document.querySelector(targetSelector);

        if (!target) {
            return;
        }

        const loadDespachos = async (fiscaliaId) => {
            target.innerHTML = '<option value="">Cargando...</option>';

            if (!fiscaliaId) {
                target.innerHTML = '<option value="">Seleccione una fiscalía</option>';
                return;
            }

            try {
                const response = await fetch(`index.php?controller=despacho&action=getByFiscalia&fiscalia_id=${encodeURIComponent(fiscaliaId)}`);
                const despachos = await response.json();
                const selected = target.dataset.selected || '';

                target.innerHTML = '<option value="">Seleccione</option>';
                despachos.forEach((despacho) => {
                    const option = document.createElement('option');
                    option.value = despacho.id;
                    option.textContent = despacho.nombre;
                    if (String(selected) === String(despacho.id)) {
                        option.selected = true;
                    }
                    target.appendChild(option);
                });
            } catch (error) {
                target.innerHTML = '<option value="">No se pudieron cargar los despachos</option>';
            }
        };

        select.addEventListener('change', () => {
            target.dataset.selected = '';
            loadDespachos(select.value);
        });

        if (select.value) {
            loadDespachos(select.value);
        }
    });

    const btnBuscar = document.getElementById('btnBuscarCarpeta');
    const inputBuscar = document.getElementById('buscarNroCarpeta');
    const resultado = document.getElementById('resultadoCarpeta');
    const carpetaId = document.getElementById('carpetaId');

    if (btnBuscar && inputBuscar && resultado && carpetaId) {
        btnBuscar.addEventListener('click', async () => {
            const numero = inputBuscar.value.trim();

            if (!numero) {
                resultado.className = 'alert alert-warning';
                resultado.textContent = 'Ingrese un número de carpeta para buscar.';
                resultado.classList.remove('d-none');
                return;
            }

            try {
                const response = await fetch(`index.php?controller=prestamo&action=buscarCarpeta&nro_carpeta_fiscal=${encodeURIComponent(numero)}`);
                const carpeta = await response.json();

                if (!carpeta) {
                    carpetaId.value = '';
                    resultado.className = 'alert alert-danger';
                    resultado.textContent = 'No se encontró una carpeta disponible para préstamo con ese número.';
                    resultado.classList.remove('d-none');
                    return;
                }

                carpetaId.value = carpeta.id;
                resultado.className = 'alert alert-success';
                resultado.innerHTML = `<strong>${carpeta.nro_carpeta_fiscal}</strong><br>Imputado: ${carpeta.imputado}<br>Fiscalía: ${carpeta.fiscalia_codigo}<br>Despacho: ${carpeta.despacho_nombre}`;
                resultado.classList.remove('d-none');
            } catch (error) {
                carpetaId.value = '';
                resultado.className = 'alert alert-danger';
                resultado.textContent = 'Ocurrió un error al buscar la carpeta.';
                resultado.classList.remove('d-none');
            }
        });
    }
});
