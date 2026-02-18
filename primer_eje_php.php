<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin título</title>
</head>

<body>
<?php
	require_once("fpdf6.php");
	echo" jjjj";

$pdf=new PDF('L','mm','Letter');
$pdf->Open();
// Funciones para margen inferior y pie de página.
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetAutoPageBreak(1,15);
$contar=1;
$pdf->SetFont('Arial','','7');
		$pdf->SetXY($x,$yyy);
		$pdf->Cell(4, $alto,$contar, 1, 2, 'C', 0);

		$pdf->SetXY($x+=4,$yyy);
		$pdf->Cell(18, $alto,$res_datos_residencias->fields('no_de_control'), 1, 2, 'C', 0);

?>
</body>
</html>