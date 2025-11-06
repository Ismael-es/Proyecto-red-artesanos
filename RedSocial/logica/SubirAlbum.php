<?php
session_start(); 

require_once("conexion.php");

if(empty($_SESSION['idUsuario'])){
    header("Location: ../public/login.php");
    exit();
}

$conexion = new Conexion(); 

$directorio_fisico = "../public/uploads/"; 
$directorio_url = "uploads/"; 

if(!is_dir($directorio_fisico)){
    mkdir($directorio_fisico, 0755, true);
}

if($_SERVER["REQUEST_METHOD"]==="POST"){
    
    $id = $_SESSION['idUsuario'];
    $tituloAlbum = trim($_POST['albumTitle']);
    $opcionTitulo = $_POST['opcionTitulo'];
    
    $sql_album = "INSERT INTO album(titulo, id_usuario) VALUES ('{$tituloAlbum}', '{$id}')";
    $albumID = $conexion->ejecutarInstruccion($sql_album);

    if ($albumID) { 
        $files = $_FILES['albumImages'];
        $fileContador = count($files['name']);
        
        $ids_fotos_nuevas = array(); 

        for($i = 0; $i < $fileContador; $i++){
            $fileNombre = $files['name'][$i];
            $fileTempNombre = $files['tmp_name'][$i];
            $fileExtension = strtolower(pathinfo($fileNombre, PATHINFO_EXTENSION));
            $nuevoFileName = uniqid('img-', true) . '.' . $fileExtension;
            
            $destination_fisico = $directorio_fisico . $nuevoFileName;
            $destination_url = $directorio_url . $nuevoFileName;

            $visibilidad = (int)$_POST["visibilidad"];
            
            $titulo = "";
            if ($opcionTitulo == "album") {
                $titulo = $tituloAlbum;
            } elseif ($opcionTitulo == "numerar") {
                $titulo = ($i + 1);
            } else {
                $titulo = "Foto " . ($i + 1); 
            }
            
            if (move_uploaded_file($fileTempNombre, $destination_fisico)) {
                
                $sql_imagen = "INSERT INTO imagen(id_album, url_imagen, privacidad, id_usuario, titulo) 
                             VALUES ({$albumID}, '{$destination_url}', {$visibilidad}, {$id}, '{$titulo}')";
                
                $fotoID = $conexion->ejecutarInstruccion($sql_imagen); 
                
                if($fotoID){
                    $ids_fotos_nuevas[] = $fotoID;
                }
            }
        }
        
        $conexion->cerrar_conexion();

        if ($opcionTitulo == "editar" && count($ids_fotos_nuevas) > 0) {
            $ids_url = implode(",", $ids_fotos_nuevas);
            header("Location: ../public/editarfoto.php?fotos_ids=" . $ids_url);
            exit();
        } else {
            header("Location: ../public/perfilUsuario.php");
            exit();
        }

    } else {
        print("Error al crear album");
    }
}

$conexion->cerrar_conexion();
exit();
?>