<?php



    $conexionDB=new Conexion();

    $seguidor=false;
    $estado="";

    $idUsuarioSolicitaSeguir=$_SESSION['idUsuario'];

    $sqlVerSeguimento="SELECT seguimiento.estado,seguimiento.id_usuario_seguido, seguimiento.id_usuario_seguidor FROM seguimiento  WHERE id_usuario_seguidor='$idUsuarioSolicitaSeguir'";

    $verSeguidor=$conexionDB->ejecutarConsulta($sqlVerSeguimento);



    if(!empty($verSeguidor)){

        if($datos[0]['id_usuario']==$verSeguidor[0]['id_usuario_seguido']){
            $seguidor=true;

            $estado= match ((int)$verSeguidor[0]['estado']) { /* el match es como un switch() depende lo que me ingrese va a tomar un valor la variable */
                1 => "pendiente",
                2 => "aceptado",
                3 => "rechazado"
            };

            

        }

}


if(isset($_POST['seguirBoton'])){



    $idUsuarioSeguido=$datos[0]['id_usuario'];
    $idUsuarioSolicitaSeguir=$_SESSION['idUsuario'];

    $sql="INSERT INTO seguimiento (id_usuario_seguido, id_usuario_seguidor) VALUES ('$idUsuarioSeguido','$idUsuarioSolicitaSeguir')";

    $conexionDB->ejecutarInstruccion($sql);

     $seguidor=true;

   

    $conexionDB->cerrar_conexion();

}


if($estado=="aceptado"){

    $sql="SELECT imagen.url_imagen, imagen.titulo, usuario.nombre,usuario.id_usuario FROM imagen INNER JOIN usuario ON imagen.id_usuario=usuario.id_usuario WHERE imagen.id_usuario=1";


$datos=$conexionDB->ejecutarConsulta($sql);

if(isset($_GET['album'])){

    $id_album=(int)$_GET['album'];

$sqlImagenesDeUnAlbum="SELECT imagen.url_imagen, imagen.titulo FROM imagen INNER JOIN album ON imagen.id_album=album.id_album WHERE imagen.id_album='$id_album'";

    $albumContenido=$conexionDB->ejecutarConsulta($sqlImagenesDeUnAlbum);

}




}else {

    $sql="SELECT imagen.url_imagen, imagen.titulo, usuario.nombre,usuario.id_usuario FROM imagen INNER JOIN usuario ON imagen.id_usuario=usuario.id_usuario WHERE imagen.id_usuario=1 AND imagen.privacidad='publica'";


$datos=$conexionDB->ejecutarConsulta($sql);

 if(isset($_GET['album'])){

    $id_album=(int)$_GET['album'];

    $sqlImagenesDeUnAlbum="SELECT imagen.url_imagen, imagen.titulo FROM imagen INNER JOIN album ON imagen.id_album=album.id_album WHERE imagen.id_album='$id_album' AND imagen.privacidad='publica'";

    $albumContenido=$conexionDB->ejecutarConsulta($sqlImagenesDeUnAlbum);
}


}



$conexionDB->cerrar_conexion();

?>