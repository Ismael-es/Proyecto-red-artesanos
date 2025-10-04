<?php
include "../logica/conexion.php";

session_start();

if(empty($_SESSION['idUsuario'])){

      header("Location: ../public/login.php");
    exit();

}



if(isset($_POST['enviar'])){

    $conexionBD=new Conexion();

$nombre=htmlspecialchars($_POST['nombre']);
$apellido=htmlspecialchars($_POST['apellido']);
$mail=htmlspecialchars($_POST['gmail']);
$contraseña=htmlspecialchars($_POST['contraseña']);

$sql="INSERT INTO `usuario`(`nombre`, `apellido`, `gmail`, `contraseña`) VALUES ('$nombre','$apellido','$mail','$contraseña')";

$conexionBD->ejecutarInstruccion($sql);

$conexionBD->cerrar_conexion();

}

if(isset($_POST['verDatos'])){

    $conexionBD=new Conexion();

$sql="SELECT * FROM `usuario` ";

$datos=$conexionBD->ejecutarConsulta($sql);

$conexionBD->cerrar_conexion();

}

if(isset($_GET['eliminar'])){
     $conexionBD=new Conexion();

     $id=$_GET['eliminar'];

$sql="DELETE FROM `usuario` WHERE id=$id";

$conexionBD->ejecutarInstruccion($sql);

$conexionBD->cerrar_conexion();
}




?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <?php if(!isset($_POST['enviar'])){ ?>
    
    <h2>prueba de conexion</h2>

    
    <form action="principal.php" method="post">
    
    
    <input type="text" name="nombre" placeholder="ingrese nombre">
      
    <input type="text" name="apellido" placeholder="ingrese apellido">

      
    <input type="email" name="gmail" placeholder="ingrese gmail">

    <input type="password" name="contraseña" placeholder="ingrese contraseña">


        <input type="submit" value="cerrar" name="enviar">
         <input type="submit" value="ver datos" name="verDatos">
        
    </form>

    <?php }else{ ?>



        <h2>datos guardados</h2>

        <form action="principal.php" method="post">
            <input type="submit" value="ver datos" name="verDatos">
        </form>





        
    <?php } ?> 

    <?php if(isset($_POST['verDatos'])){ ?>

    

        

      

         <?php /* foreach($datos as $fila){ ?>
            <?php foreach($fila as $campo => $valor){ ?>
                <tr>
                    <td><?php echo $campo; ?></td>
                    <td><?php echo $valor; ?></td>
                    
                </tr>
            <?php } ?>
           
        <?php  }   ?>
    <?php */ ?>
        <?php foreach($datos as $campo){ ?>

            
            <table border="1" style="margin-bottom:20px;">
                <tr>
                    <th>campo</th>
                    <th>valor</th>
             </tr>
            
        <tr>
            <th>Nombre</th>
            <td><?php echo $campo['nombre']; ?></td>
        </tr>
        <tr>
            <th>Apellido</th>
            <td><?php echo $campo['apellido']; ?></td>
        </tr>
        <tr>
            <th>Gmail</th>
            <td><?php echo $campo['gmail']; ?></td>
        </tr>
         <td> <a href="actualizar.php?id=<?php echo $campo['id']; ?>">actualizar usuario</a> </td>
          <td> <a  href="principal.php?eliminar=<?php echo $campo['id']; ?>">eliminar usuario</a> </td>
    </table>
        <?php } ?>

   

    <?php }  ?>

  

  
    
    
</body>
</html>