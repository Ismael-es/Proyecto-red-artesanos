<?php

    $conexionDB=new Conexion();

    $seguidor=false;
    $estado="";

    $idUsuarioSolicitaSeguir=$_SESSION['idUsuario'];

    $sqlVerSeguimento="SELECT seguimiento.estado,seguimiento.id_usuario_seguido, seguimiento.id_usuario_seguidor FROM seguimiento  WHERE id_usuario_seguidor='$idUsuarioSolicitaSeguir'";

    $verSeguidor=$conexionDB->ejecutarConsulta($sqlVerSeguimento);

    if(!empty($verSeguidor)){

        if($datos[0]['id_usuario']==$verSeguidor[0]['id_usuario_seguido']){
            $seguidor=true;

            $estado= match ($verSeguidor[0]['estado']) { /* el match es como un switch() depende lo que me ingrese va a tomar un valor la variable */
                1 => "pendiente",
                2 => "aceptado",
                3 => "rechazado",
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

?>