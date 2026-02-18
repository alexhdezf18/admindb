<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
   "http://www.w3.org/TR/html4/loose.dtd">
<html>

<head>
  <title></title>
</head>

<body>

<?php

include("conec.php");

   $conexion=Conectarse();
   
$nom=$_POST["nombre"];
$ape=$_POST["apaterno"]; 
$ama=$_POST["amaterno"]; 
$edad=$_POST["edad"];
$peso=$_POST["peso"];
$talla=$_POST["talla"];

$consulta= "insert into personas (nombre,apellido_p,apellido_m,edad,peso,talla) "
       . "values ('".$nom."','".$ape."','".$ama."','".$edad."','".$peso."','".$talla."')";
echo $consulta ."<br>";

//$consulta=proce_insertar

//$consulta= "call insertar_persona('".$nom."','".$ape."','".$ama."',".$edad.",".$peso.",".$talla.")";
//echo $consulta ."<br>";

  $resultado = mysqli_query( $conexion, $consulta );

echo "valor de funcion mysqil_query== ". $resultado."<br>";
   
   if ($resultado==1) {
	   echo " registro insertado exitosamente..<br>";
	   	   }
		else {
			
			echo " funcion fallida checar sintaxis y/o conexion servidor ahora<br>";
			}   
  
  


echo "<div align='center'>";
echo "<a href='ejemplo2_mysql_php.php'>Regresar</a><br>";
echo "</div>";

?>

</body>

</html>
