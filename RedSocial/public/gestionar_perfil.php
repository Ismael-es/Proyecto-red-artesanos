<?php
session_start();
require_once("../logica/conexion.php"); 

if(empty($_SESSION['idUsuario'])){
    header("Location: login.php");
    exit();
}

$conexion = new Conexion();
$id_usuario = $_SESSION['idUsuario'];

$directorio_servidor = "resources/imagenesPerfil/";
$directorio_base_datos = "resources/imagenesPerfil/"; 

$html_fotos_almacenadas = "";

if (!is_dir($directorio_servidor)) {
    mkdir($directorio_servidor, 0755, true); 
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['accion']) && $_POST['accion'] == 'subir') {
        
        if (isset($_FILES['nueva_foto']) && $_FILES['nueva_foto']['error'] == 0) {
            
            $archivo = $_FILES['nueva_foto'];
            $archivo_nombre_temporal = $archivo['tmp_name'];
            $archivo_extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
            $nuevo_nombre_archivo = uniqid('perfil-', true) . '.' . $archivo_extension;
            
            $destino_servidor = $directorio_servidor . $nuevo_nombre_archivo;
            $destino_base_datos = $directorio_base_datos . $nuevo_nombre_archivo;
            
            if (move_uploaded_file($archivo_nombre_temporal, $destino_servidor)) {
                $fecha_actual = date("Y-m-d H:i:s"); 
                
                $sql = "INSERT INTO img_perfil (url_img, fecha, id_usuario) 
                        VALUES ('{$destino_base_datos}', '{$fecha_actual}', {$id_usuario})";
                
                $conexion->ejecutarInstruccion($sql);
            }
        }
    }

    $conexion->cerrar_conexion();
    header("Location: perfilUsuario.php");
    exit();
}

$sql_fotos = "SELECT url_img 
              FROM img_perfil 
              WHERE id_usuario = {$id_usuario} 
              ORDER BY fecha ASC";

$lista_fotos = $conexion->ejecutarConsulta($sql_fotos);

if ($lista_fotos && count($lista_fotos) > 0) {
    foreach ($lista_fotos as $foto) {
        $url_para_html = htmlspecialchars($foto['url_img']);
        
        $html_fotos_almacenadas .= '<div class="col-md-3 mb-3">';
        $html_fotos_almacenadas .= '<img src="' . $url_para_html . '" class="img-fluid">';
        $html_fotos_almacenadas .= '</div>';
    }
} else {
    $html_fotos_almacenadas = "<p>No tienes fotos de perfil almacenadas.</p>";
}

$conexion->cerrar_conexion();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Foto de Perfil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="py-5 bg-dark text-white">
    <div class="container"> 
        <h1 class="h3 mb-4 text-center">Gestionar Fotos de Perfil</h1>
        
         <div class="mb-3">
            <a href="perfilUsuario.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver al Perfil
            </a>
        </div>

        <div class="p-4 mb-4" style="background-color: #343a40;">
            <h2 class="h5">Subir Nueva Foto</h2>
            <form method="POST" action="gestionar_perfil.php" enctype="multipart/form-data">
                <input type="hidden" name="accion" value="subir">
                <div class="mb-3">
                    <input type="file" name="nueva_foto" class="form-control" accept="image/*" required>
                </div>
                <button type="submit" class="btn btn-primary">Subir Foto</button>
            </form>
        </div>

        <h2 class="h4 mb-3">Historial de Fotos</h2>
        <div class="row">
            <?php print $html_fotos_almacenadas; ?>
        </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>