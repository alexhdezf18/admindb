<html>
<head>
   <title>Ejemplo de PHP</title>
</head>
<body>
<h1>Ejemplo de uso de bases de datos con PHP y MySQL borrar registros</h1>
<?php
   include("conec.php");
   $conexion=Conectarse();
   
	$consulta = "SELECT * FROM personas";
	$resultado = mysqli_query( $conexion, $consulta ) or die ( "Algo ha ido mal en la consulta a la base de datos");
	
   
   $consulta = "SELECT * FROM personas";
  $resultado = mysqli_query( $conexion, $consulta ) or die ( "Algo ha ido mal en la consulta a la base de datos");
   
   
?>
    <table border="1" cellspacing="1" cellpadding="1">
      <tr>
          <td> id persona</td>
         <td>Nombre</td>
         <td>apellido paterno</td>
         <td>apellido materno</td>
         <td>Edad</td>
         <td>peso</td>
         <td>talla</td>
       </tr>
<?php

  while($row = mysqli_fetch_array($resultado)) {
echo "<tr><td> <a href=\"borra.php?id= ".$row["id_persona"]."\">  ".$row["id_persona"]  ."</td>";
	 echo " <td> ".$row["nombre"]  . "</td>";
         echo " <td> ".$row["apellido_p"]  . "</td>";
         echo " <td> ".$row["apellido_m"]  . "</td>";
	 echo " <td> ".$row["edad"]  . "</td>";
 	echo " <td> ".$row["peso"]  . "</td>";
        echo " <td> ".$row["talla"]  . "</td>";
 	 echo " <td>". "</tr>"; 
         
	 echo "</tr>";
	 
	    } 
      mysqli_free_result($result);
?>
</table>
</body>
</html>

