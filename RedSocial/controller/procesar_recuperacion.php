<?php
session_start();

if(isset($_POST['verificarCodigo'])){
    $codigoIngresado = $_POST['codigoVerificacion'];
    
    // Verificar que el código existe y no ha expirado
    if(!isset($_SESSION['codigo_recuperacion'])){
        $_SESSION['error_codigo'] = "Sesión expirada. Solicita un nuevo código.";
        header("Location: recuperar_contraseña.php");
        exit();
    }
    
    if(time() > $_SESSION['codigo_expiracion']){
        $_SESSION['error_codigo'] = "El código ha expirado. Solicita uno nuevo.";
        unset($_SESSION['codigo_recuperacion']);
        header("Location: recuperar_contraseña.php");
        exit();
    }
    
    if($codigoIngresado === $_SESSION['codigo_recuperacion']){
        $_SESSION['paso_recuperacion'] = 'nueva_contraseña';
        $_SESSION['codigo_verificado'] = true;
        unset($_SESSION['codigo_recuperacion']); // Eliminar código usado
        header("Location: recuperar_contraseña.php");
        exit();
    } else {
        $_SESSION['error_codigo'] = "Código incorrecto. Intenta nuevamente.";
        $_SESSION['paso_recuperacion'] = 'verificar';
        header("Location: recuperar_contraseña.php");
        exit();
    }
}

// Aquí agregar lógica para cambiar contraseña...
?>