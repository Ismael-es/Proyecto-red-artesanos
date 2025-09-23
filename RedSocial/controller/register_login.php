<?php
session_start();

include "../logica/conexion.php";
include "../logica/claseUsuario.php";


if (isset($_POST['enviarRegistro'])) {
    $conexionBD = new Conexion();

    $nombre = htmlspecialchars($_POST['nombre'], ENT_QUOTES, 'UTF-8');
    $gmail = htmlspecialchars($_POST['gmail'], ENT_QUOTES, 'UTF-8');
    $contraseña = password_hash($_POST['contraseña'], PASSWORD_DEFAULT);

    $check_de_mail = $conexionBD->ejecutarConsulta("SELECT `gmail` FROM `usuario` WHERE gmail='$gmail'");

    if ($check_de_mail && count($check_de_mail) > 0) {
        $_SESSION['error_mail'] = "Este email ya ha sido registrado";
        $_SESSION['mostrar_formulario'] = 'registro';
        header("Location: login.php");
        exit;
    } else {
        $usuario = new Usuario($nombre, "", $gmail, $contraseña, "", "");
        $sql = "INSERT INTO `usuario`(`nombre`, `gmail`, `contraseña`) VALUES ('$usuario->nombre','$usuario->gmail','$usuario->contraseña')";
        $conexionBD->ejecutarInstruccion($sql);

        $_SESSION['exito_registro'] = "Te registraste correctamente";
        $_SESSION['mostrar_formulario'] = 'login'; // mostrar login después de registro
        $conexionBD->cerrar_conexion();

        header("Location: login.php");
        exit;
    }
}


if (isset($_POST['enviarLogin'])) {
    $conexionBD = new Conexion();

    $gmail = $_POST['gmailLogin'];
    $contraseña = $_POST['contraseñaLogin'];

    $sql = "SELECT * FROM `usuario` WHERE gmail='$gmail'";
    $datos = $conexionBD->ejecutarConsulta($sql);

    if ($datos && count($datos) > 0) {
        $fila = $datos[0];
        if (password_verify($contraseña, $fila['contraseña'])) {
            $_SESSION['gmail'] = $fila['gmail'];
    
            header("Location:../public/principal.php");
            exit;
        } else {
            $_SESSION['error_login'] = "Email o contraseña incorrectos";
            $_SESSION['mostrar_formulario'] = 'login';
            header("Location:../public/login.php");
            exit;
        }
    } else {
        $_SESSION['error_sesion'] = "No se ha registrado todavía";
        $_SESSION['mostrar_formulario'] = 'login';
        header("Location:../public/login.php");
        exit;
    }

    $conexionBD->cerrar_conexion();
}