<?php
session_start();
require_once("../logica/conexion.php"); 

if(empty($_SESSION['idUsuario'])){
    header("Location: login.php");
    exit();
}

$conexion = new Conexion();
$id_usuario = $_SESSION['idUsuario'];
$html_fotos = "";

if (isset($_POST['accion']) && $_POST['accion'] == 'guardar_cambios') {
    
    $titulos = $_POST['titulos']; 
    $privacidades = $_POST['privacidades']; 

    foreach ($titulos as $id_foto => $titulo) {
        $privacidad = (int)$privacidades[$id_foto];
        
        $sql = "UPDATE imagen 
                SET titulo = '{$titulo}', privacidad = {$privacidad} 
                WHERE id_imagen = {$id_foto} AND id_usuario = {$id_usuario}";
        
        $conexion->ejecutarInstruccion($sql);
    }
    
    $conexion->cerrar_conexion();
    
    header("Location: perfilUsuario.php");
    exit();
}

if (!isset($_GET['fotos_ids'])) {
    print "Error: No se especificaron fotos para editar.";
    $conexion->cerrar_conexion();
    exit();
}

$ids_recibidos = $_GET['fotos_ids']; 

$sql = "SELECT id_imagen, url_imagen, titulo, privacidad 
        FROM imagen 
        WHERE id_imagen IN ({$ids_recibidos}) AND id_usuario = {$id_usuario}";

$resultado = $conexion->ejecutarConsulta($sql);

if ($resultado && count($resultado) > 0) {
    foreach ($resultado as $foto) {
        
        $url_imagen_completa = htmlspecialchars($foto['url_imagen']);
   

        $titulo_foto = htmlspecialchars($foto['titulo']);
        $id_imagen = $foto['id_imagen'];

        $selected_publico = ($foto['privacidad'] == 1) ? 'selected' : '';
        $selected_privado = ($foto['privacidad'] == 2) ? 'selected' : '';

        $html_fotos .= '
        <div class="col-md-4">
            <div class="card foto-card p-3">
                
                <img src="' . $url_imagen_completa . '" class="foto-preview mb-2">
                
                <div class="mb-2">
                    <label class="form-label form-label-sm">Título:</label>
                    <input type="text" class="form-control" 
                           name="titulos[' . $id_imagen . ']" 
                           value="' . $titulo_foto . '">
                </div>
                
                <div>
                    <label class="form-label form-label-sm">Visibilidad:</label>
                    <select class="form-select" name="privacidades[' . $id_imagen . ']">
                        <option value="1" ' . $selected_publico . '>Público</option>
                        <option value="2" ' . $selected_privado . '>Privado</option>
                    </select>
                </div>
            </div>
        </div>';
    }
} else {
    $html_fotos = "<p class='text-white text-center'>No se encontraron fotos para editar.</p>";
}

$conexion->cerrar_conexion();
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Títulos de Fotos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #212529; }
        .foto-card { 
            background-color: #343a40; 
            border-color: #495057; 
            margin-bottom: 1rem;
        }
        .foto-preview {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: .25rem;
        }
    </style>
</head>
<body class="py-5">
    <div class="container">
        <h1 class="h3 mb-4 text-center text-white">Editar Fotos del Álbum</h1>

        <form action="editarfoto.php" method="POST">
            <input type="hidden" name="accion" value="guardar_cambios">
            
            <div class="row">
                <?php
                print $html_fotos;
                ?>
            </div>

            <div class="text-center mt-3">
                <button type="submit" class="btn btn-primary btn-lg">Guardar Todos los Cambios</button>
            </div>
        </form>
    </div>
</body>
</html>