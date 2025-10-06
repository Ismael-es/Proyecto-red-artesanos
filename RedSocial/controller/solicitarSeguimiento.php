<?php




if(isset($_POST['seguirBoton'])){

    $conexionDB=new Conexion();

    $idUsuarioSeguido=$datos[0]['id_usuario'];
    $idUsuarioSolicitaSeguir=$_SESSION['idUsuario'];

    $sql="INSERT INTO seguimiento (id_usuario_seguido, id_usuario_seguidor) VALUES ('$idUsuarioSeguido','$idUsuarioSolicitaSeguir')";

    $conexionDB->ejecutarInstruccion($sql);

    echo "Solicitud de seguimiento enviada.";

    $conexionDB->cerrar_conexion();

}

?>