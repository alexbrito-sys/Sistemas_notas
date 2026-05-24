// Cargar las notas al iniciar la página
document.addEventListener('DOMContentLoaded', cargarNotas);

// Función para enviar los datos al backend (PHP) - Guardar nota
document.getElementById('notaForm').addEventListener('submit', function(e) {
    e.preventDefault(); // Evitar que la página recargue

    const formData = new FormData(this);

    fetch('api.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.status === 'success') {
            alert('Nota guardada correctamente');
            this.reset(); // Limpiar formulario
            cargarNotas(); // Recargar la tabla
        } else {
            alert('Error al guardar la nota');
        }
    })
    .catch(error => console.error('Error:', error));
});

// Función para obtener los datos del backend (PHP) e imprimirlos en la tabla
function cargarNotas() {
    fetch('api.php')
    .then(response => response.json())
    .then(data => {
        const tbody = document.getElementById('tablaNotas');
        tbody.innerHTML = ''; // Limpiar tabla antes de actualizar

        data.forEach(item => {
            const row = `
                <tr>
                    <td>${item.id}</td>
                    <td>${item.alumno}</td>
                    <td>${item.materia}</td>
                    <td><strong>${item.nota}</strong></td>
                    <td>
                        <button class="btn-delete" onclick="eliminarNota(${item.id})">Eliminar</button>
                    </td>
                </tr>
            `;
            tbody.innerHTML += row;
        });
    })
    .catch(error => console.error('Error:', error));
}

// Función para eliminar una nota por su ID
function eliminarNota(id) {
    if (confirm('¿Estás seguro de que deseas eliminar esta nota?')) {
        const formData = new FormData();
        formData.append('action', 'delete');
        formData.append('id', id);

        fetch('api.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                alert('Nota eliminada correctamente');
                cargarNotas(); // Recargar la tabla para mostrar los cambios
            } else {
                alert('Error al eliminar la nota');
            }
        })
        .catch(error => console.error('Error:', error));
    }
}