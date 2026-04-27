<?php
// Solo incluimos config (que ya trae la sesión) y la librería FPDF
include('config.php');
require('fpdf.php');

if(!isset($_SESSION['usuario_id'])) {
    die("Error: No hay datos para generar el recibo.");
}

$id_usuario = $_SESSION['usuario_id'];

// Consultamos los datos
$query = "SELECT * FROM usuarios WHERE id = $id_usuario";
$resultado = mysqli_query($conn, $query);
$usuario = mysqli_fetch_assoc($resultado);

// Generamos el PDF Básico
$pdf = new FPDF();
$pdf->AddPage();

$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'COMPROBANTE DE REGISTRO', 0, 1, 'C');
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, 'Congreso Internacional de Tecnologia y Sistemas 2026', 0, 1, 'C');
$pdf->Ln(10);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(40, 10, 'Nombre:', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, utf8_decode($usuario['nombre']), 0, 1);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(40, 10, 'Correo:', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, utf8_decode($usuario['correo']), 0, 1);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(40, 10, 'Institucion:', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, utf8_decode($usuario['institucion']), 0, 1);

$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, 'TOTAL PAGADO: $' . $usuario['monto_pago'] . ' MXN', 1, 1, 'C');

$pdf->Output('D', 'Recibo_Congreso.pdf'); 
?>