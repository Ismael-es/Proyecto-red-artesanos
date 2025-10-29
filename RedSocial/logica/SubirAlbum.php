<?php
session_start(); 

require_once("conexion.php");
require("claseUsuario.php"); 

include "../controller/galeriaImagenes.php";
include "../controller/solicitarSeguimiento.php";


if(empty($_SESSION['idUsuario'])){

    header("Location: ../public/login.php");
    exit();

}
$conexion = new Conexion();
$directorio = "uploads/";
if(!is_dir($directorio)){
    mkdir($directorio, 0755, true);
}

if($_SERVER["REQUEST_METHOD"]==="POST"){
    
    $id = $_SESSION['idUsuario'];
    $tituloAlbum = trim($_POST['albumTitle']);
    
    $albumID = $conexion->ejecutarInstruccion("INSERT INTO album(titulo, id_usuario) VALUES ('{$tituloAlbum}', '{$id}')");

    if ($albumID) { 
        $files = $_FILES['albumImages'];
        $fileContador = count($files['name']);

        for($i = 0; $i < $fileContador; $i++){
            $fileNombre = $files['name'][$i];
            $fileTempNombre = $files['tmp_name'][$i];
            $fileExtension = strtolower(pathinfo($fileNombre, PATHINFO_EXTENSION));
            $nuevoFileName = uniqid('img-', true) . '.' . $fileExtension;
            $destination = $directorio . $nuevoFileName;
            $visibilidad = (int)$_POST["visibilidad"];
            $titulo = "Sin"; 
            
            if (move_uploaded_file($fileTempNombre, $destination)) {
                $conexion->ejecutarInstruccion(
                    "INSERT INTO imagen(id_album, url_imagen, privacidad, id_usuario, titulo) 
                     VALUES ({$albumID}, '{$destination}', {$visibilidad}, {$id}, '{$titulo}')"
                );
            }
        }
    } else {
        print("Error al crear album");
    }
}

$conexion->cerrar_conexion();
exit();
?>
