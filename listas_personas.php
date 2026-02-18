<?php 

   include("conec.php");
   $link=Conectarse();

function fpersonal()
{

   $link=Conectarse();

	$Sql="select * from personas";
     echo $Sql;

   $res_personal=mysqli_query($link,$Sql);
	$id=0;
	
	if(!$row = mysqli_fetch_array($res_personal))
		$opciones = "<option value='0'> -- No hay personas registrados para el depto. -- </option>";
	else
	{	
		$opciones = "<option value='0'> -- Seleccione una persona -- </option>";
		$s = ($id == $row["id_persona"])?" selected":"";
			$opciones.= '<option value="'.$row["nombre"].'" '.$s.'>'.$row["nombre"].'</option>';
  	while ($row = mysqli_fetch_array($res_personal))
		{
    	$s = ($id == $row["id_persona"])?" selected":"";
			$opciones.= '<option value="'.$row["nombre"].'" '.$s.'>'.$row["nombre"].'</option>';
			
		} 
	}
	return $opciones;
}


?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>SII :: Listas de Asistencia</title>

<script type="text/javascript" >

function abrir_documento(pagina, vtipo, vperiodo, vmateria, vgrupo)
{
	formulario = document.enviar_docto;
	formulario.action = pagina;
	formulario.tipo.value = vtipo;
	formulario.periodo.value = vperiodo;
	formulario.materia.value = vmateria;
	formulario.grupo.value = vgrupo;
	formulario.submit();
}

function valida_datos()
{
	formulario = document.consulta_personal;
	if(formulario.nombre.value == "0")
	{
		alert("Seleccione una persona");
		formulario.nombre.focus();
		return false;
	}
	else {
	
		formulario.submit();
	
	}
	
		

}	
</script>	
</head>

<body>
<form name="enviar_docto" method="get" target="_blank">
	<input name="id" type="hidden" />
	<input name="nombre" type="hidden" />
</form>

<h2 align="center"> listado de personal </h2>

<form name="consulta_personal" action="busca.php" method="post">
	<table align="center">
		<tr>
			<th align="left"> Personas: </th>
			<td>
				<select name="nombre"> <?php echo fpersonal(); ?> </select>
			</td>
		</tr>
	</table>
	<br />
	<div align="center"> 
		<input type="button" name="aceptar" value="Aceptar" class="boton" onClick="valida_datos();"> 
		&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		<input type="button" name="salir" value="Cancelar" class="boton" onClick="javascript:window.location = '<?php echo "bienvenida.php"?>'"> 
	</div>
</form>	
</body>
</html>
