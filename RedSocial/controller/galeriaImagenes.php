<?php


$conexionDB=new Conexion();




/*consulta de imagenes de albumnes */

$sqlAlbum="SELECT imagen.id_album,album.titulo, COUNT(imagen.id_imagen) AS cantidadImagenes FROM album INNER JOIN imagen ON album.id_album=imagen.id_album WHERE album.id_usuario=1  GROUP BY  album.id_album, album.titulo";

$imagenesAlbum=$conexionDB->ejecutarConsulta($sqlAlbum);

/* cantidad de imagenes en total de la persona */

$sqlImagenes="SELECT  COUNT(imagen.id_imagen) AS cantidadImagenes FROM imagen WHERE imagen.id_usuario=1";

$imagenesTotal=$conexionDB->ejecutarConsulta($sqlImagenes);


/*traer imagenes desde un album para mostrar solo si hace click en determinado album */


if(isset($_GET['album'])){

    $id_album=(int)$_GET['album'];

    $sqlImagenesDeUnAlbum="SELECT imagen.url_imagen, imagen.titulo FROM imagen INNER JOIN album ON imagen.id_album=album.id_album WHERE imagen.id_album='$id_album'";

    $albumContenido=$conexionDB->ejecutarConsulta($sqlImagenesDeUnAlbum);

}
/* dependiendo el estado del seguidor ya sea rechazado/aceptado/pendiente se le va a mostrar u ocultar las imagenes privadas */

if($estado=="aceptado"){

    $sql="SELECT imagen.url_imagen, imagen.titulo, usuario.nombre,usuario.id_usuario FROM imagen INNER JOIN usuario ON imagen.id_usuario=usuario.id_usuario WHERE imagen.id_usuario=1";


$datos=$conexionDB->ejecutarConsulta($sql);

if(isset($_GET['album'])){

    $id_album=(int)$_GET['album'];

$sqlImagenesDeUnAlbum="SELECT imagen.url_imagen, imagen.titulo FROM imagen INNER JOIN album ON imagen.id_album=album.id_album WHERE imagen.id_album='$id_album'";

    $albumContenido=$conexionDB->ejecutarConsulta($sqlImagenesDeUnAlbum);

}




}else {

    $sql="SELECT imagen.url_imagen, imagen.titulo, usuario.nombre,usuario.id_usuario FROM imagen INNER JOIN usuario ON imagen.id_usuario=usuario.id_usuario WHERE imagen.id_usuario=1 AND imagen.privacidad=1";


$datos=$conexionDB->ejecutarConsulta($sql);

 if(isset($_GET['album'])){

    $id_album=(int)$_GET['album'];

    $sqlImagenesDeUnAlbum="SELECT imagen.url_imagen, imagen.titulo FROM imagen INNER JOIN album ON imagen.id_album=album.id_album WHERE imagen.id_album='$id_album' AND imagen.privacidad=1";

    $albumContenido=$conexionDB->ejecutarConsulta($sqlImagenesDeUnAlbum);
}


}



$conexionDB->cerrar_conexion();




?>