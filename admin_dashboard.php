<?php 
include 'config.php';
if(!isset($_SESSION['admin'])) header("Location: admin_login.php");

$res_asistentes = mysqli_query($conn, "SELECT COUNT(*) as total FROM usuarios");
$total = mysqli_fetch_assoc($res_asistentes)['total'];

$usuarios = mysqli_query($conn, "SELECT * FROM usuarios ORDER BY tipo_registro");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        table { width:100%; border-collapse: collapse; margin-top:20px; background: white; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: var(--primary-color); color: white; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Panel de Administración</h1>
        <p>Total de Registrados: <strong><?php echo $total; ?></strong></p>
        <a href="logout.php" class="btn">Cerrar Sesión</a>

        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Tipo</th>
                    <th>Institución</th>
                    <th>Trabajo</th>
                    <th>Archivo</th>
                    <th>Monto</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($usuarios)): ?>
                <tr>
                    <td><?php echo $row['nombre']; ?></td>
                    <td><?php echo $row['correo']; ?></td>
                    <td><?php echo strtoupper($row['tipo_registro']); ?></td>
                    <td><?php echo $row['institucion']; ?></td>
                    <td><?php echo $row['tipo_ponencia']; ?></td>
                    <td>
                        <?php if($row['archivo_ruta']): ?>
                            <a href="<?php echo $row['archivo_ruta']; ?>" target="_blank">Ver Archivo</a>
                        <?php else: ?> - <?php endif; ?>
                    </td>
                    <td>$<?php echo $row['monto_pago']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>