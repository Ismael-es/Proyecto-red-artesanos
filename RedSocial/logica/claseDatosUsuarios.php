<?php
/* aca se van a traer todos los datos del perfil del usuario nombre,apellido, antecedentes...etc */
require_once "../logica/conexion.php";
 class DatosUser{

    private $conexionDB;

    public function __construct(){

        $this->conexionDB=new Conexion();

    }

    public function getDatosUsuario($idUsuario){

        $sql="SELECT usuario.nombre, usuario.apellido, usuario.interes,usuario.antecedentes FROM usuario WHERE usuario.id_usuario='$idUsuario'";

        $datosUsuario=$this->conexionDB->ejecutarConsulta($sql);

        return $datosUsuario;

    }

    public function getSeguidoresUsuario($idUsuario){

        $sql="SELECT COUNT(id_usuario_seguidor) AS cantidadSeguidores FROM seguimiento WHERE id_usuario_seguido='$idUsuario' AND estado=2";

        $resultado=$this->conexionDB->ejecutarConsulta($sql);

        return $resultado;
    }

    public function getSeguidosUsuario($idUsuario){

        $sql="SELECT COUNT(id_usuario_seguido) AS cantidadSeguidos FROM seguimiento WHERE id_usuario_seguidor='$idUsuario' AND estado=2";
        $resultado=$this->conexionDB->ejecutarConsulta($sql);

        return $resultado;

    }
    
    public function __destruct(){
        
    }
}









?>