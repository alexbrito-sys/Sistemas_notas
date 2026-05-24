<?php
// api.php
header('Content-Type: application/json');

$servername = "localhost";
$username = "root"; // Usuario por defecto en XAMPP
$password = "";     // Contraseña por defecto (vacía)
$dbname = "sistema_notas";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die(json_encode(["error" => "Conexión fallida: " . $conn->connect_error]));
}

// Procesar peticiones POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // CASO ELIMINAR NOTA
    if (isset($_POST['action']) && $_POST['action'] === 'delete') {
        $id = $_POST['id'];

        $stmt = $conn->prepare("DELETE FROM notas WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Nota eliminada correctamente"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Error al eliminar la nota"]);
        }
        $stmt->close();
    } 
    // CASO GUARDAR NUEVA NOTA
    else {
        $alumno = $_POST['alumno'];
        $materia = $_POST['materia'];
        $nota = $_POST['nota'];

        $stmt = $conn->prepare("INSERT INTO notas (alumno, materia, nota) VALUES (?, ?, ?)");
        $stmt->bind_param("ssd", $alumno, $materia, $nota);

        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Nota guardada correctamente"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Error al guardar la nota"]);
        }
        $stmt->close();
    }
} 
// Obtener todas las notas (GET)
elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $sql = "SELECT * FROM notas ORDER BY id DESC";
    $result = $conn->query($sql);
    
    $notas = array();
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $notas[] = $row;
        }
    }
    echo json_encode($notas);
}

$conn->close();
?>