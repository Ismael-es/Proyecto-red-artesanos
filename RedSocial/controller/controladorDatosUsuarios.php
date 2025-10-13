<?php

include "../logica/claseDatosUsuarios.php";

$datosUser=new DatosUser();

 $datosUsuario=$datosUser->getDatosUsuario(1);



 unset($datosUser);
?>