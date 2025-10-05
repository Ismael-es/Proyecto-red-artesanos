<?php
include "../logica/conexion.php";

$conexionDB=new Conexion();

/* todas las imágenes que se muestran en el perfil son públicas */

$sql="SELECT imagen.url_imagen, imagen.titulo, usuario.nombre,usuario.id_usuario FROM imagen INNER JOIN usuario ON imagen.id_usuario=usuario.id_usuario WHERE imagen.id_usuario=1 AND imagen.privacidad='publica'";


$datos=$conexionDB->ejecutarConsulta($sql);


/*consulta de imagenes de albumnes */

$sqlAlbum="SELECT imagen.id_album,album.titulo, COUNT(imagen.id_imagen) AS cantidadImagenes FROM album INNER JOIN imagen ON album.id_album=imagen.id_album WHERE album.id_usuario=1  GROUP BY  album.id_album, album.titulo";

$imagenesAlbum=$conexionDB->ejecutarConsulta($sqlAlbum);


/*traer imagenes desde un album para mostrar solo si hace click en determinado album*/


if(isset($_GET['album'])){

    $id_album=(int)$_GET['album'];

    $sqlImagenesDeUnAlbum="SELECT imagen.url_imagen, imagen.titulo FROM imagen INNER JOIN album ON imagen.id_album=album.id_album WHERE imagen.id_album='$id_album'";

    $albumContenido=$conexionDB->ejecutarConsulta($sqlImagenesDeUnAlbum);

}




$conexionDB->cerrar_conexion();




?>