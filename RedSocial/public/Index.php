<?php
session_start();
if (!isset($_SESSION['idUsuario'])) {
    header("Location: login.php");
    exit();
}
include("../logica/claseImagenes.php"); //funciones
$id_usuario = $_SESSION['idUsuario'];
$galeria = new ContenidoImagen();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>RedSocialArtesanos Modular v2</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="../assets/galeria.css">
    <link rel="stylesheet" href="../assets/nav.css">
    <meta name="viewport" content="width=device-width, initial-scale=1">


</head>
<body>
        <header>
            <div class="left">
                <div class="menu-container">
                    <div class="menu" id="menu">
                        <div></div>
                        <div></div>
                        <div></div>
                    </div>
                </div>
                <div class="brand">
                    <img src="resources/icon/logo pagina.png" alt="logo" class="logo">
                    <span class="name"></span>
                </div>
            </div>
            <div class="right">
                <a href=""  class="icon-header">
                    <img src="resources/icon/chat.svg">
                </a>
                <a href="" class="icon-header">
                    <img src="resources/icon/preg.svg">
                </a>
                <a href="" class="icon-header">
                    <img src="resources/icon/noti.svg">
                </a>
                <img src="<?php echo $galeria->obtenerFotoPerfil($id_usuario); ?>" alt="Foto de perfil" class="user">


            </div>
        </header>
        <div class="sidebar" id="sidebar">
            <nav>
                <ul>
                    <li>
                        <a href="">
                            <img src="resources/icon/Search.svg" alt="">
                            <span>buscar</span>
                        </a>
                    </li>
                    <li>
                        <a href="" class="selected">
                            <img src="resources/icon/Home.svg" alt="">
                            <span>inicio</span>
                        </a>
                    </li>
                    <li>
                        <a href="">
                            <img src="resources/icon/New.svg" alt="">
                            <span>crear</span>
                        </a>
                    </li>
                    <li>
                        <a href="">
                            <img src="resources/icon/Profile.svg" alt="">
                            <span>perfil</span>
                        </a>
                    </li>
                    <li>
                        <a href="">
                            <img src="resources/icon/explore.svg" alt="">
                            <span>explorar</span>
                        </a>
                    </li>
                    
                </ul>
            </nav>
        </div>

    <main>
        <?php $galeria->mostrarGaleria($galeria->obtenerImagenes($id_usuario)); ?>
    </main>

    <!-- Modal -->
    <div id="modal" class="modal">
        <div class="modal-content">
            <div class="modal-left">
                <img src="" alt="Imagen ampliada" id="modal-img">
            </div>
            <div class="modal-right">
                <div class="autor-like">
                    <div class="img-title" id="modal-titulo"></div>
                    <div class="acciones-modal">
                        <img id="perfil-autor" src="" alt="Foto de perfil">
                        <div id="modal-autor"><a href="" id="nombre-autor"></a></div>
                            <button class="like-btn">
                                <i class="material-icons">favorite_border</i>
                            </button>
                    </div>
                </div>
                <div class="comentarios" id="modal-comentarios"></div>
                <div class="add-comment">
                    <input type="text" id="nuevo-comentario" placeholder="Escribe un comentario...">
                    <button id="btn-comentar">Enviar</button>
                </div>
            </div>
            <span class="cerrar">×</span>
        </div>
    </div>

<script src="../assets/nav.js"></script>
<script src="../assets/main.js"></script>
</body>
</html>
