<?php
   include("conec.php");
   $conexion=Conectarse();
  
   echo "borrando el registro: ";
      
   $var_id=$_GET["id"];
  echo " valor de la variable enviada id: ".$var_id;
  $consulta="delete from personas where id_persona = ".$var_id;
  
  echo "<br>". $consulta;
  echo "<br";
  
  
 $resultado = mysqli_query( $conexion, $consulta ) ;
 
 echo 'valor de resultado'.$resultado;
   
   echo "valor de funcion mysql_query ". $resultado."<br>";
   
   if ($resultado==1) {
	   echo " registro borrado exitosamente..";
	   	   }
		else {
			
			echo " funcion fallida checar sintaxis y/o conexion servidor";
			}   
  
  
   header("Location: eliminareg.php");
?>
