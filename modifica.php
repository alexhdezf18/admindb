<?php
   include("conec.php");
   $link=Conectarse();

$nom=$_POST["nom"];




$Sql="UPDATE personas SET nombre='".$_POST["nom"]."', apellido_p='".$_POST["ap"]."', apellido_m='".$_POST["am"]."', 
edad='".$_POST["edad"]."',peso='".$_POST["peso"]."' WHERE id_persona='".$_POST["id"]."'";

echo $Sql;

 $resultado=mysqli_query($link,$Sql);
 
  
echo "<br> valor del funcion query ". $resultado;  
  
   //header("Location:ejemplo2_mysql_php.php");
?>
