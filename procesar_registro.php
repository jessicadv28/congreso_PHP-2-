<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $tel = $_POST['telefono'];
    $inst = $_POST['institucion'];
    $tipo = $_POST['tipo_registro']; 
    
    // --- NUEVA VALIDACIÓN: Verificar si el correo ya existe ---
    $check_sql = "SELECT id FROM usuarios WHERE correo = '$correo'";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (mysqli_num_rows($check_result) > 0) {
        // Si el correo ya está en la BD, mostramos alerta y lo regresamos
        echo "<script>
                alert('Atención: El correo $correo ya está registrado en el sistema. Intenta con uno diferente.');
                window.history.back();
              </script>";
        exit();
    }
    // ----------------------------------------------------------

    $monto = ($tipo == 'participante') ? 500 : 1200;
    
    $archivo_ruta = "";
    $tipo_ponencia = 'ninguno';

    if ($tipo == 'ponente') {
        if(isset($_POST['tipo_ponencia'])) {
            $tipo_ponencia = $_POST['tipo_ponencia'];
        }

        if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] == 0) {
            $target_dir = "uploads/";
            $nombre_archivo_limpio = time() . "_" . basename($_FILES["archivo"]["name"]);
            $archivo_ruta = $target_dir . $nombre_archivo_limpio;
            move_uploaded_file($_FILES["archivo"]["tmp_name"], $archivo_ruta);
        }
    }

    $sql = "INSERT INTO usuarios (nombre, correo, telefono, institucion, tipo_registro, tipo_ponencia, archivo_ruta, monto_pago) 
            VALUES ('$nombre', '$correo', '$tel', '$inst', '$tipo', '$tipo_ponencia', '$archivo_ruta', '$monto')";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['usuario_id'] = mysqli_insert_id($conn);
        $_SESSION['monto'] = $monto;
        $_SESSION['nombre_usuario'] = $nombre;
        
        header("Location: pago.php");
        exit(); 
        
    } else {
        echo "Error al guardar en la base de datos: " . mysqli_error($conn);
    }
    
} else {
    header("Location: registro.php");
    exit();
}
?>