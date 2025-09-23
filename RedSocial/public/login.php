<?php



include "../controller/register_login.php";


if(isset($_POST['cerrar'])){
    include "../logica/cerrar_session.php";
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="../assets/estilos.css">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>FORMULARIO DE REGISTRO E INICIO SESIÓN</title>
</head>
<body data-formulario="<?php echo $_SESSION['mostrar_formulario'] ?? 'registro'; ?>">
    <?php unset($_SESSION['mostrar_formulario']); ?>
    <div class="container-form register">
        <div class="information">
            <div class="info-childs">
                <h2>Bienvenido</h2>
                <p>Para unirte a nuestra comunidad por favor Inicia Sesión con tus datos</p>
                <input type="button" value="Iniciar Sesión" id="sign-in">
            </div>
        </div>
        <div class="form-information">
            <div class="form-information-childs">
                <h2>Crear una Cuenta</h2>
                <p>o usa tu email para registrarte</p>
               <?php if(isset($_SESSION['error_mail'])): ?>
                    <div class="alert alert-danger" role="alert"><?php echo $_SESSION['error_mail']; ?></div>
                    <?php unset($_SESSION['error_mail']); ?>
                <?php endif; ?>
                <?php if(isset($_SESSION['exito_registro'])): ?>
                        <div class="alert alert-success" role="alert"><?php echo $_SESSION['exito_registro']; ?></div>
                         <?php unset($_SESSION['exito_registro']); ?>
                <?php endif; ?>
                <form class="form form-register" method="post">
                    <div>
                        <label>
                            <i class='bx bx-user' ></i>
                            <input type="text" placeholder="Nombre" name="nombre" >
                        </label>
                    </div>
                    <div>
                        <label >
                            <i class='bx bx-envelope' ></i>
                            <input type="email" placeholder="Correo Electronico" name="gmail" >
                        </label>
                    </div>
                   <div>
                        <label>
                            <i class='bx bx-lock-alt' ></i>
                            <input type="password" placeholder="Contraseña" name="contraseña">
                        </label>
                   </div>

                   
                   
                    <input type="submit" value="Registrarse" name="enviarRegistro">
                    <div class="alerta-error">Todos los campos son obligatorios</div>
                     <input type="submit" value="cerrar" name="cerrar">
                   
                </form>
            </div>
        </div>
    </div>


    <div class="container-form login hide">
        <div class="information">
            <div class="info-childs">
                <h2>¡¡Bienvenido nuevamente!!</h2>
                <p>Para unirte a nuestra comunidad por favor Inicia Sesión con tus datos</p>
                <input type="button" value="Registrarse" id="sign-up">
            </div>
        </div>
        <div class="form-information">
            <div class="form-information-childs">
                <h2>Iniciar Sesión</h2>
               
                <p>o Iniciar Sesión con una cuenta</p>

                <?php if(isset($_SESSION['error_login'])): ?>
                 <div  class="alert alert-danger" role="alert"><?php echo $_SESSION['error_login']; ?></div>
                    <?php unset($_SESSION['error_login']); ?>
                <?php endif; ?>
                 <?php if(isset($_SESSION['error_sesion'])): ?>
                 <div  class="alert alert-danger" role="alert"><?php echo $_SESSION['error_sesion']; ?></div>
                    <?php unset($_SESSION['error_sesion']); ?>
                <?php endif; ?>
                <form class="form form-login" method="post">
                    <div>
                        <label >
                            <i class='bx bx-envelope' ></i>
                            <input type="email" placeholder="Correo Electronico" name="gmailLogin">
                        </label>
                    </div>
                    <div>
                        <label>
                            <i class='bx bx-lock-alt' ></i>
                            <input type="password" placeholder="Contraseña" name="contraseñaLogin">
                        </label>
                    </div>
                    <input type="submit" value="Iniciar Sesión" name="enviarLogin">
                    <div class="alerta-error">Todos los campos son obligatorios</div>
                    <input type="submit" value="cerrar" name="cerrar">
                   
                </form>
            </div>
        </div>
    </div>
    <script src="../assets/funcionalidades.js"></script>
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
 
</body>
</html>
