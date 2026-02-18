<html>
<head>
<title>PHP utilizando MySQL Ejemplo 2</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<h1><div align="center">Lectura de la tabla en mac</div></h1>
<br>
<br>

<?php


        $usuario = "root";
	$password = "root";
	$servidor = "localhost";
	$basededatos = "prueba1";
	
	// creación de la conexión a la base de datos con mysql_connect()
	$conexion = mysqli_connect( $servidor, $usuario, $password ) or die ("No se ha podido conectar al servidor de Base de datos");
	
	// Selección del a base de datos a utilizar
	$db = mysqli_select_db( $conexion, $basededatos ) or die ( "Upps! Pues va a ser que no se ha podido conectar a la base de datos" );

	// establecer y realizar consulta. guardamos en variable.
	$consulta = "SELECT * FROM personas";
        
        echo "consultaa realizar".$consulta;
        
	$resultado = mysqli_query( $conexion, $consulta ) or die ( "Algo ha ido mal en la consulta a la base de datos");
	
	// Motrar el resultado de los registro de la base de datos
	// Encabezado de la tabla
	
        ?>
<table align="center">
<tr>
<th>Identificacion</th>
<th>Nombre</th>
<th>Apellido paterno</th>
<th>Apellido materno</th>
<th> edad</th>
<th> peso</th>
<th> talla</th>

</tr>

<?php
        
        
	// Bucle while que recorre cada registro y muestra cada campo en la tabla.
	while ($columna = mysqli_fetch_array( $resultado ))
	{
		echo "<tr>";
		echo "<td>" .$columna['id_persona']."</td><td>". $columna['nombre'] . "</td><td>" . $columna['apellido_p'] . "</td>";
                echo      "<td>" .$columna['apellido_m']."<td>"  ;
		echo "</tr>";
	}
	
	//echo "</table>"; // Fin de la tabla

	// cerrar conexión de base de datos
	mysqli_close( $conexion );
        

// codigo anterior

  

?>


</table>

<div align="center">
<a href="inserta.html">Añadir un nuevo registro</a><br>
<a href="consulta.htm">Actualizar un registro existente</a><br>
<a href="eliminareg.php">Borrar un registro</a><br>
</div>

</body>
</html>

