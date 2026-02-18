<html>
<head>
<title>PHP utilizando MySQL Ejemplo 2</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>

<font color="#006699" size="4" face="Verdana, Arial, Helvetica, sans-serif">
<strong>Ejemplo 2. &nbsp;&nbsp;PHP utilizando MySQL</strong><br><br>
</font>
<em><font color="#006699" size="5" face="Verdana, Arial, Helvetica, sans-serif">
<strong> itch ii </strong></font></em><br>
<font color="#999999" size="4" face="Verdana, Arial, Helvetica, sans-serif">
<strong>Consulta  </strong><br><br>
</font>

<?php

   // Intenta la conexión con MySQL
   $link = mysql_connect ("localhost","root","") or die ("No se logro la conexión ...");
   
   echo "contenido variable link" . $link;
   

   // Selecciona la base de datos
   $db = mysql_select_db ('prueba1');
   
    echo "<br> contenido variable db" . $db;
   

   // Realiza la consulta de todos los proveedores
   $strqry = "SELECT * FROM personas;";
   echo "consulta=".$strqry;

   $qry = mysql_query ($strqry);
   
   echo "<br> VALOR DE LA FUNCION MYSQL_QUERY=".$qry;
   
   $i = mysql_num_rows ($qry);

   // Despliega el contenido de la tabla

   $row = 0;
   $r = 0;

   // Tabla para las cabeceras...

   print '<table height="30px" width="65%" border="0" bordercolor="#ffffff" bgcolor="#006699">';
   print '<tr>';
   print '    <td width="10%"><font color="#ffffff" size="2" face="Verdana, Arial, Helvetica,
                  sans-serif">id_persona</font></td>';
   print '    <td width="30%"><font color="#ffffff" size="2" face="Verdana, Arial, Helvetica,
                  sans-serif">Nombre</font></td>';
   print '    <td width="15%"><font color="#ffffff" size="2" face="Verdana, Arial, Helvetica,
                  sans-serif">Apellido</font></td>';
   print '</tr>';
   print '</table>';

   // Ciclo para recuperar los registros y generar código HTML

   while ($r < $i){

         mysql_data_seek ($qry, $r);
         $row = mysql_fetch_object ($qry);
         $r++;

?>
         <!--Código HTML para definir una tabla por cada registro obtenido en la consulta-->
         <table width="65%" border="0" bordercolor="#006600" bgcolor="#ffffff">

         <tr>
            <td width="10%"><font color="#006699" size="2" face="Verdana, Arial, Helvetica,
                sans-serif"><?php print $row->id_persona; ?></font></td>
            <td width="30%"><font color="#006699" size="2" face="Verdana, Arial, Helvetica,
                sans-serif"><?php print $row->nombre; ?></font></td>
            <td width="15%"><font color="#006699" size="2" face="Verdana, Arial, Helvetica,
                sans-serif"><?php print $row->apellido_p; ?></font></td>
         </tr>
         </table>

<?php

   } // Fin del while

?>

   <!-- Tabla informativa -->
   <table width="65%" border="0" bgcolor="#ffffff">
   <tr>
      <br>
         <td width="13%">
            <font color="#ff0000" size="2" face="Verdana, Arial, Helvetica, sans-serif">
            <?php print('&nbsp;&nbsp;'.$i.' registros(es) extraido(s)'); ?></font>
      </td>
   </tr>
   </table><br><br>

<?php

   // Cierra la conexión con MySQL
   mysql_close ($link);

?>

</body>
</html>

