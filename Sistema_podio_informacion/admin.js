document.addEventListener('DOMContentLoaded', function () {
    const editButtons = document.querySelectorAll('.edit-btn');
    const modal = document.getElementById('editModal');
    const editInput = document.getElementById('editInput');
    const saveBtn = document.getElementById('saveEdit');
    const cancelBtn = document.getElementById('cancelEdit');

    let currentSection = '';
    let currentField = '';
    let currentElement = null;

    editButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            currentSection = this.dataset.section;
            currentField = this.dataset.field;
            const elementId = this.dataset.target;
            currentElement = document.getElementById(elementId);

            if (!currentElement) return;

            // Cargar texto actual en el modal
            editInput.value = currentElement.innerText;

            // Mostrar modal
            modal.style.display = 'flex';
        });
    });

    // Botón Guardar
    saveBtn.addEventListener('click', function () {
        if (currentElement) {
            const newValue = editInput.value;
            saveContent(currentSection, currentField, newValue, currentElement);
            modal.style.display = 'none';
        }
    });

    // Botón Cancelar
    cancelBtn.addEventListener('click', function () {
        modal.style.display = 'none';
        currentSection = '';
        currentField = '';
        currentElement = null;
    });

    // Cerrar al hacer clic fuera del modal
    modal.addEventListener('click', function (e) {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });
});

function saveContent(section, field, value, element) {
    fetch('index.php?route=content/update', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            seccion: section,
            campo: field,
            valor: value
        })
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                element.innerText = value;
                // Opcional: mostrar una notificación pequeña de éxito
            } else {
                alert('Error al guardar: ' + (data.error || 'Desconocido'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error de conexión.');
        });
}
