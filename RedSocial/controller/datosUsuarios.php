<?php
/* aca se van a traer todos los datos del perfil del usuario nombre,apellido, antecedentes...etc */
$conexionDB=new Conexion();

$sql="SELECT usuario.nombre, usuario.apellido, usuario.interes,usuario.antecedentes FROM usuario WHERE usuario.id_usuario=1";

$datosUsuario=$conexionDB->ejecutarConsulta($sql);





$conexionDB->cerrar_conexion();



?>