<?php

include "../logica/conexion.php";



if(isset($_GET['id'])){
$conexionBD=new Conexion();

$id=$_GET['id'];
    
$sql="SELECT * FROM `usuario` WHERE id=$id";
$datos=$conexionBD->ejecutarConsulta($sql);

$usuario=$datos[0];



$conexionBD->cerrar_conexion();
}

if(isset($_POST['enviar'])){
$conexionBD=new Conexion();
$id=$_POST['id'];
$nombre=htmlspecialchars($_POST['nombre']);
$apellido=htmlspecialchars($_POST['apellido']);
$mail=htmlspecialchars($_POST['gmail']);

$sql="UPDATE `usuario` SET `nombre`='$nombre',`apellido`='$apellido',`gmail`='$mail' WHERE id=$id";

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
    <main>
        <?php if(!isset($_POST['enviar'])){ ?>
        <section>

         
    <form action="actualizar.php" method="post">
    <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">
    
    <input type="text" name="nombre" value="<?php echo"".$usuario['nombre'] ?>">
      
    <input type="text" name="apellido" value="<?php echo"".$usuario['apellido'] ?>">

      
    <input type="email" name="gmail" value="<?php echo"".$usuario['gmail'] ?>">


        <input type="submit" value="cerrar" name="enviar">
         
        
    </form>


        </section>
        <?php } if(isset($_POST['enviar'])){ ?>

            <h2>datos guardados</h2>
            <a href="principal.php">ver datos</a> 

        <?php } ?>
    </main>
</body>
</html>