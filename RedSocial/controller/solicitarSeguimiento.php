<?php

include "../logica/conexion.php";

    $conexionDB=new Conexion();

    $seguidor=false;
    $estado="";

    $idUsuarioSolicitaSeguir=$_SESSION['idUsuario'];
    
    /* todas las imágenes que se muestran en el perfil son públicas */
    
    $sqlVerSeguimento="SELECT seguimiento.estado,seguimiento.id_usuario_seguido, seguimiento.id_usuario_seguidor FROM seguimiento  WHERE id_usuario_seguidor='$idUsuarioSolicitaSeguir'";

    $verSeguidor=$conexionDB->ejecutarConsulta($sqlVerSeguimento);

    $sql="SELECT imagen.url_imagen, imagen.titulo, usuario.nombre,usuario.id_usuario FROM imagen INNER JOIN usuario ON imagen.id_usuario=usuario.id_usuario WHERE imagen.id_usuario=1 AND imagen.privacidad='publica'";


    $datos=$conexionDB->ejecutarConsulta($sql);



    if(!empty($verSeguidor)){

        if($datos[0]['id_usuario']==$verSeguidor[0]['id_usuario_seguido']){
            $seguidor=true;

            $estado= match ((int)$verSeguidor[0]['estado']) { /* el match es como un switch() depende lo que me ingrese va a tomar un valor la variable */
                1 => "pendiente",
                2 => "aceptado",
                3 => "rechazado"
            };

            

        }

}


if(isset($_POST['seguirBoton'])){



    $idUsuarioSeguido=$datos[0]['id_usuario'];
    $idUsuarioSolicitaSeguir=$_SESSION['idUsuario'];

    $sql="INSERT INTO seguimiento (id_usuario_seguido, id_usuario_seguidor) VALUES ('$idUsuarioSeguido','$idUsuarioSolicitaSeguir')";

    $conexionDB->ejecutarInstruccion($sql);

     $seguidor=true;

   

    $conexionDB->cerrar_conexion();

}






$conexionDB->cerrar_conexion();

?>