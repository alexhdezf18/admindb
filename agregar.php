<?php

include("conec.php");
   $link=Conectarse();

$nom=$_POST["nombre"];
$dir=$_POST["direccion"];
$tel=$_POST["telefono"];
$email=$_POST["email"];
$imagen=$_POST["imagen"];
echo" los datos enviados son: ";
echo $nom."  ".$dir."  ".$tel."  ",$email."  ".$imagen."<br>";
$q="insert into tablacurso (nombre,direccion,telefono,email,imagen)
   values 
		('".$nom."','".$dir."','".$tel."','".$email."','".$imagen."')" ;
	echo	"valor de la variable q= ".$q;
	echo "<br>";	  
  $mysqlq = mysql_query($q,$link);
  echo "valor de la variable funcion mysql_query: " .$mysqlq;
     if ($mysqlq==1) {
		   echo " query realizado correctamente";   
   }else {
	   echo " query sin realizar  verificar query";
	   }
    header("Location: insertareg.php");
?>
