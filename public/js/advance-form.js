const status = document.getElementById('estado');

if (status) {
    const startField = document.getElementById('start-field');
    const endField = document.getElementById('end-field');
    const justificationField = document.getElementById('justification-field');
    const start = document.getElementById('inicio');
    const end = document.getElementById('fin');
    const justification = document.getElementById('justificacion');
    const source = document.getElementById('fuente');

    function updateFields() {
        const state = status.value;
        startField.hidden = !['En ejecución', 'Finalizada'].includes(state);
        endField.hidden = state !== 'Finalizada';
        justificationField.hidden = state !== 'No realizada';
        start.required = ['En ejecución', 'Finalizada'].includes(state);
        end.required = state === 'Finalizada';
        justification.required = state === 'No realizada';
        source.required = state !== 'No realizada';
    }

    status.addEventListener('change', updateFields);
    updateFields();
}
