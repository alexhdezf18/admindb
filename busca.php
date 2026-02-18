<html>
<body>
<?php
   include("conec.php");
   $link=Conectarse();
   $b= $_POST["nombre"];
   echo "valor de la variable nombre asignado a b  ". $b,"<br>";
   //$Sql="select * from tablacurso where nombre like '%."$_POST["nombre"]."%'"; //linea original

   //$Sql="select * from tablacurso where nombre like '%.$_POST["nombre"].%'";

     $Sql="select * from personas where nombre like '".$b."%'";
     echo $Sql;

   $result=mysqli_query($link,$Sql);
?>
<table border="1" cellspacing="1" cellpadding="1">
<tr>
<tr>
<th>Identificacion</th>
<th>Nombre</th>
<th>Apellido paterno</th>
<th>Apellido materno</th>
<th> edad</th>
<th> peso</th>
<th> talla</th>
    
</tr>
<form name="form1" method="post" action="modifica.php">
<?php
   while($row = mysqli_fetch_array($result))
   {  echo  $row["nombre"]."<br>";
     $nom=$row["nombre"];
	  echo  $nom ."<br>";
	echo "<tr><td><INPUT TYPE='text' NAME='id' SIZE='40' MAXLENGTH='60' value=". $row["id_persona"] .">  </td>"; 
	echo "<td><INPUT TYPE='text' NAME='nom' SIZE='40' MAXLENGTH='60' value=". $nom .">  </td>";
	echo "<td><INPUT TYPE='text' NAME='ap' SIZE='20' MAXLENGTH='30' value=". $row["apellido_p"] ." ></td>";
	echo "<td><INPUT TYPE='text' NAME='am' SIZE='20' MAXLENGTH='30' value=". $row["apellido_m"] ." ></td>";      
	echo "<td><INPUT TYPE='text' NAME='edad' SIZE='20' MAXLENGTH='30' value=". $row["edad"] ." ></td>";
	echo "<td><INPUT TYPE='text' NAME='peso' SIZE='20' MAXLENGTH='30' value=". $row["peso"] ." ></td>";
        echo "<td><INPUT TYPE='text' NAME='talla' SIZE='20' MAXLENGTH='30' value=". $row["talla"] ." ></td></tr>";
	   
//printf("<tr><td><INPUT TYPE='text' NAME='nombre' SIZE='20' MAXLENGTH='30' value='%s'></td><td>&nbsp;<INPUT TYPE='text' NAME='direccion' SIZE='20' MAXLENGTH='30' value='%s'>&nbsp;</td><td>&nbsp;<INPUT TYPE='text' NAME='telefono' SIZE='20' MAXLENGTH='30' value='%s'>&nbsp;</td><td>&nbsp;<INPUT TYPE='text' NAME='email' SIZE='20' MAXLENGTH='30' value='%s'>&nbsp;</td><td>&nbsp;<INPUT TYPE='text' NAME='imagen' SIZE='20' MAXLENGTH='30' value='%s'>&nbsp;</td></tr>", $row["nombre"],$row["direccion"],$row["telefono"],$row["email"],$row["imagen"]);
   }
   mysqli_free_result($result);

echo"</table>"; 

?>


   <input type="submit" name="accion" value="Guardar">
</form>
</body>
</html>

