<?php
session_start(); 

include '../logica/conexion.php'; 

if(!$_SESSION['idUsuario']){

header("Location:login.php");
exit();
}

$db = new Conexion(); 
$conexion = $db->getConexion(); 
 
$id_usuario_actual = $_SESSION['idUsuario'];

$mensaje = ""; 

if (!$conexion) {
    die("Error fatal: No se pudo establecer la conexión a la base de datos."); 
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    extract($_POST); 

    $sql_update = "UPDATE usuario SET 
                        nombre = '$nombre', 
                        apellido = '$apellido', 
                        email = '$email', 
                        interes = '$interes', 
                        antecedentes = '$antecedentes'";

    if (!empty($nueva_contraseña)) { 
        $hash_contraseña = password_hash($nueva_contraseña, PASSWORD_DEFAULT);
        $sql_update .= ", contraseña = '$hash_contraseña'"; 
    }

    $sql_update .= " WHERE id_usuario = $id_usuario"; 

    $resultado_update = mysqli_query($conexion, $sql_update);

    if ($resultado_update) {
        $mensaje = '<p style="color:green; font-weight:bold;">¡Perfil actualizado con éxito!</p>';
    } else {
        $mensaje = '<p style="color:red; font-weight:bold;">Error al actualizar el perfil: ' . mysqli_error($conexion) . '</p>';
    }
}

$sql_select = "SELECT id_usuario, nombre, apellido, email, interes, antecedentes FROM usuario WHERE id_usuario = $id_usuario_actual";

$resultado_select = mysqli_query($conexion, $sql_select);

$usuario = null;
if ($resultado_select) { 
    if (mysqli_num_rows($resultado_select) > 0) {
        $usuario = mysqli_fetch_assoc($resultado_select); 
    } else {
        die("Error: Usuario no encontrado."); 
    }
} else {
    die("Error al buscar el usuario: " . mysqli_error($conexion));
}

$db->cerrar_conexion(); 

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Perfil</title>
</head>
<body>

    <div class="container"> 
        <h2>Mi Perfil</h2>
        <p>Aquí puedes ver y actualizar tus datos personales.</p>
        
        <?php echo $mensaje; ?>

        <form action="perfil.php" method="POST"> 
        
            <input type="hidden" name="id_usuario" value="<?php echo htmlspecialchars($usuario['id_usuario']); ?>">

            <div class="form-group"> 
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($usuario['nombre'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="apellido">Apellido:</label>
                <input type="text" id="apellido" name="apellido" value="<?php echo htmlspecialchars($usuario['apellido'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($usuario['email'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="interes">Intereses:</label>
                <textarea id="interes" name="interes"><?php echo htmlspecialchars($usuario['interes'] ?? ''); ?></textarea>
            </div>

            <div class="form-group">
                <label for="antecedentes">Antecedentes:</label>
                <textarea id="antecedentes" name="antecedentes"><?php echo htmlspecialchars($usuario['antecedentes'] ?? ''); ?></textarea>
            </div>
            
            <hr>

            <div class="form-group">
                <label for="nueva_contraseña">Nueva Contraseña:</label>
                <input type="password" id="nueva_contraseña" name="nueva_contraseña" placeholder="Dejar en blanco para no cambiar">
            </div>

            <button type="submit" class="btn-submit">Actualizar Perfil</button> 
            <a href="gestionar_perfil.php" class="btn-submit">Editar foto de usuario</a>
            
        </form>
    </div>

</body>
</html>