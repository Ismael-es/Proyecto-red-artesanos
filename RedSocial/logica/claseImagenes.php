<?php

require_once "../logica/conexion.php";

class ContenidoImagen{


    private $conexionDB;

    public function __construct(){
       $this->conexionDB=new Conexion();
    }

    public function getCantidadImagenesAlbum($idUsuario){
        /*consulta de imagenes de albumnes */

        $sqlAlbum="SELECT imagen.id_album,album.titulo, COUNT(imagen.id_imagen) AS cantidadImagenes FROM album INNER JOIN imagen ON album.id_album=imagen.id_album WHERE album.id_usuario='$idUsuario'  GROUP BY  album.id_album, album.titulo";

        $imagenesAlbum=$this->conexionDB->ejecutarConsulta($sqlAlbum);

        return $imagenesAlbum;

    }

    public function getTotalImagenes($idUsuario){

        
        /* cantidad de imagenes en total de la persona */

        $sqlImagenes="SELECT  COUNT(imagen.id_imagen) AS cantidadImagenes FROM imagen WHERE imagen.id_usuario='$idUsuario'";

        $imagenesTotal=$this->conexionDB->ejecutarConsulta($sqlImagenes); /* aca se hace la consulta */

        return $imagenesTotal;

    }

    public function getImagenesAlbum($idAlbum,$idUsuario,$estado=null){

        /*traer imagenes desde un album para mostrar solo si hace click en determinado album y para traer las imaganes del album del perfil propio */
       if($idUsuario==$_SESSION['idUsuario']){
        $sqlImagenesDeUnAlbum="SELECT imagen.url_imagen, imagen.titulo FROM imagen INNER JOIN album ON imagen.id_album=album.id_album WHERE imagen.id_album='$idAlbum' AND album.id_usuario='$idUsuario'";

        $albumContenido=$this->conexionDB->ejecutarConsulta($sqlImagenesDeUnAlbum);

        return $albumContenido;
       }
         

        if($estado=="aceptado"){

         $sqlImagenesDeUnAlbum="SELECT imagen.url_imagen, imagen.titulo FROM imagen INNER JOIN album ON imagen.id_album=album.id_album WHERE imagen.id_album='$idAlbum'";

        $albumContenido=$this->conexionDB->ejecutarConsulta($sqlImagenesDeUnAlbum);

        return $albumContenido;

        }else{

            $sqlImagenesDeUnAlbum="SELECT imagen.url_imagen, imagen.titulo FROM imagen INNER JOIN album ON imagen.id_album=album.id_album WHERE imagen.id_album='$idAlbum' AND imagen.privacidad=1";

             $albumContenido=$this->conexionDB->ejecutarConsulta($sqlImagenesDeUnAlbum);

             return $albumContenido;

        }

      

    }

    public function getImagenesEstado($idUsuario,$estado=null){

        
        /* trae todas las imagaenes para mostrar dependiendo el estado, en caso de querer mostrar las imaganes del perfil propio a estado lo inicializa como NULL */

        if($idUsuario==$_SESSION['idUsuario']){

            $sql="SELECT imagen.url_imagen, imagen.titulo, usuario.nombre,usuario.id_usuario FROM imagen INNER JOIN usuario ON imagen.id_usuario=usuario.id_usuario WHERE imagen.id_usuario='$idUsuario'";


            $datos=$this->conexionDB->ejecutarConsulta($sql);

       

             return $datos;


        }


        if($estado=="aceptado"){
          

         $sql="SELECT imagen.url_imagen, imagen.titulo, usuario.nombre,usuario.id_usuario FROM imagen INNER JOIN usuario ON imagen.id_usuario=usuario.id_usuario WHERE imagen.id_usuario='$idUsuario'";


        $datos=$this->conexionDB->ejecutarConsulta($sql);

       

        return $datos;

        }else{

            $sql="SELECT imagen.url_imagen, imagen.titulo, usuario.nombre,usuario.id_usuario FROM imagen INNER JOIN usuario ON imagen.id_usuario=usuario.id_usuario WHERE imagen.id_usuario='$idUsuario' AND imagen.privacidad=1";


            $datos=$this->conexionDB->ejecutarConsulta($sql);

             

            return $datos;
            

        }

        
    }


    public function __destruct(){
        
    }

}









?>