<?php

include "../logica/claseImagenes.php";



$claseImagen=new ContenidoImagen();

$imagenesAlbum=$claseImagen->getCantidadImagenesAlbum(1);

$imagenesTotal=$claseImagen->getTotalImagenes(1);



if(isset($_GET['album'])){
    $idAlbum=(int)$_GET['album'];

    $albumContenido=$claseImagen->getImagenesAlbum($idAlbum,1,$estado);

}



$datos=$claseImagen->getImagenesEstado(1,$estado);


unset($claseImagen);


?>