<?php

require_once("RedSocial/logica/conexion.php");

$conexion = new Conexion();
$directorio = "uploads/";
if(!is_dir($directorio)){
    mkdir($directorio, 0755, true);
}

if($_SERVER["REQUEST_METHOD"]==="POST"){
    $tituloAlbum=trim($_POST['albumTitle']);
    $albumID=$conexion->ejecutarInstruccion("insert into albums(titulo) values ('{$tituloAlbum}')");


    $files=$_FILES['albumImages'];
    $fileContador=count($files['name']);

    for($i=0;$i<$fileContador;$i++){
        $fileNombre=$files['name'][$i];
        $fileTempNombre=$files['tmp_name'][$i];
        $fileExtension=strtolower(pathinfo($fileNombre, PATHINFO_EXTENSION));
        $nuevoFileName=uniqid('img-',true). '.'.$fileExtension;
        $destination=$directorio.$nuevoFileName;
        move_uploaded_file($fileTempNombre,$destination);
        $conexion->ejecutarInstruccion("insert into imagenes(album_id, nombre_archivo) values ({$albumID},'{$nuevoFileName}')");
    }
}

$conexion->cerrar_conexion();
header('Location: CrearAlbum.html');
exit();