(function () {
    document.addEventListener('DOMContentLoaded', function ()
    {
        function toggleAll(checked)
        {
            document.querySelectorAll('input[type="checkbox"]').forEach(function (checkbox) {
                checkbox.checked = checked;
            });
        }

        document.querySelectorAll('input[data-type]').forEach(function (input) {

            // Marcar como "modificado manualmente" si cambia por tipeo directo
            input.addEventListener('input', function ()
            {
                const tipo = this.dataset.type; // 'className' o 'objectName'
                const ref = this.dataset.ref;   // Ej: 'Caja'
                const newValue = this.value;

                // Marcar este input como modificado manualmente
                this.dataset.unsynced = "1";

                document.querySelectorAll(`input[data-type="${tipo}"][data-ref="${ref}"]`).forEach(function (targetInput) {
                    if (targetInput !== input && !targetInput.dataset.unsynced) {
                        targetInput.value = newValue;
                    }
                });
            });
        });

        // Global
        window.toggleAll = toggleAll;
    });
})();