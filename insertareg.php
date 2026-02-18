<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
   "http://www.w3.org/TR/html4/loose.dtd">
<html>

<head>
  <title></title>
</head>

<body>

<h1>Ejemplo de uso de bases de datos con PHP y MySQL</h1>

<form action="agregar.php" method="post">
<TABLE>
<tr>
   <td>Nombre:</td>
   <td><input type="text" name="nombre" size="20" maxlength="30"></td>
</tr>
<tr>
   <td>Direccion:</td>
   <td><input type="text" name="direccion" size="20" maxlength="30"></td>
</tr>
<tr>
   <td>Telefono:</td>
   <td><input type="text" name="telefono" size="20" maxlength="30"></td>
</tr>
<tr>
   <td>Email:</td>
   <td><input type="text" name="email" size="20" maxlength="30"></td>
</tr>
<tr>
   <td>Imagen:</td>
   <td><input type="text" name="imagen" size="20" maxlength="30"></td>
</tr>
</TABLE>
<input type="submit" name="accion" value="Grabar">
</FORM>
<hr>
<?php
   include("conec.php");
   $link=Conectarse();
   $query="select * from tablacurso";
   
   echo " string query= ".$query;
   
   $result=mysql_query($query,$link);
?>
 <table border="1" cellspacing="1" cellpadding="1">
      <tr>
         <td>&nbsp;Nombre</td>
         <td>&nbsp;Dirección&nbsp;</td>
         <td>&nbsp;Telefono&nbsp;</td>
         <td>&nbsp;Email&nbsp;</td>
         <td>&nbsp;Imagen&nbsp;</td>
       </tr>
<?php
   while($row = mysql_fetch_array($result)) {
	   
echo "<tr><td>".$row["nombre"]."</td>";
echo "<td>".$row["direccion"]."</td>";
echo "<td>".$row["telefono"]."</td>";
echo "<td>".$row["email"]."</td>";
//echo "<td>".$row["imagen"]."</td></tr>";
echo "<td><IMG SRC=imagenes/" .$row["imagen"]." WIDTH=100 HEIGHT=55 BORDER=2 ALIGN=TOP ></td> </tr>";


	   	   
//printf("<tr><td> &nbsp;%s </td><td> &nbsp;%s&nbsp; </td><td> &nbsp;%s&nbsp; </td><td> &nbsp;%s&nbsp; </td><td> &nbsp; <imgsrc=%s> &nbsp; </td></tr>", $row["nombre"], $row["direccion"], $row["telefono"], $row["email"], $row["imagen"]);
   }
   mysql_free_result($result);
?>
</table>

</body>

</html>
