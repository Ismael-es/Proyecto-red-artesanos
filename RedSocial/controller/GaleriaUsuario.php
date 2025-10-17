<?php

include "../logica/claseImagenes.php";
$claseImagen=new ContenidoImagen();

$idUsuario=$_SESSION['idUsuario'];

$imagenesAlbum=$claseImagen->getCantidadImagenesAlbum($idUsuario);

$imagenesTotal=$claseImagen->getTotalImagenes($idUsuario);



if(isset($_GET['album'])){
    $idAlbum=(int)$_GET['album'];

    $albumContenido=$claseImagen->getImagenesAlbum($idAlbum,$idUsuario);

}



$datos=$claseImagen->getImagenesEstado($idUsuario);



unset($claseImagen);

?>