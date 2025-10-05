<?php
session_start();


include "../controller/galeriaImagenes.php";
include "../controller/solicitarSeguimiento.php";



if(empty($_SESSION['idUsuario'])){

      header("Location: ../public/login.php");
    exit();

}




?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de Fotógrafo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/estilosUsuarios.css">
</head>
<body>
    

    <div class="container-fluid px-4 profile-section">
        <div class="profile-card">
            <div class="row">
                <div class="col-12 text-center">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400" 
                         alt="Profile" class="profile-avatar">
                    
                    
                    <h2 class="mt-3 mb-0">
                        <?php echo $datos[0]['nombre']; ?>
                       
                    </h2>
                    
                    <p class="text-muted">
                        <i class="fas fa-map-marker-alt"></i> 
                        Buenos Aires, Argentina
                    </p>
                    
                    <p class="mt-3 mb-0">
                        Fotógrafo especializado en paisajes y naturaleza. Capturando la belleza 
                        del mundo a través de mi lente desde hace más de 15 años.
                    </p>

                 

                    <div class="stats-container">
                        <div class="stat-item">
                            <span class="stat-value">12.5K</span>
                            <span class="stat-label">Seguidores</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-value">342</span>
                            <span class="stat-label">Siguiendo</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-value">2.8M</span>
                            <span class="stat-label">Me Gusta</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-value">156</span>
                            <span class="stat-label">Fotografías</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-value">8.2M</span>
                            <span class="stat-label">Vistas</span>
                        </div>
                    </div>

                    <form action="perfilUsuarios.php" method="post">
                        <div class="d-flex gap-3 justify-content-center flex-wrap mt-4">
                            <button name="seguirBoton" class="btn btn-action btn-primary-custom" >
                                 <i class="fas fa-user-plus"></i> Seguir
                             </button>
                        </div>  
                    </form>
                    
                </div>
            </div>
        </div>

        <ul class="nav nav-tabs nav-tabs-custom" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#photos" type="button">
                    <i class="fas fa-images"></i> Fotografías
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#albums" type="button">
                    <i class="fas fa-folder"></i> Álbumes
                </button>
            </li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="photos" role="tabpanel">
                <div class="gallery-wrapper">
                    <div class="photo-grid">

                        <?php foreach($datos as $fila){ ?>
                        <div class="photo-item large">
                            <img src="<?php echo $fila['url_imagen']; ?>" alt="<?php echo $fila['titulo']; ?>">
                            <div class="photo-overlay">
                                <h3 class="photo-title"><?php echo $fila['titulo']; ?></h3>
                                <div class="photo-actions">
                                    <a href="#" class="photo-action">
                                        <i class="far fa-heart"></i>
                                    </a>
                                    <a href="#" class="photo-action">
                                        <i class="fas fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php } ?>

                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="albums" role="tabpanel">
                <div class="row g-4 mt-3">

                    <?php foreach($imagenesAlbum as $valor){ ?>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm">
                                <img src="<?php echo $datos[0]['url_imagen']; ?>" class="card-img-top" alt="Album">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo $valor['titulo'] ?></h5>
                                    <p class="text-muted mb-0"><i class="fas fa-images"></i> <?php echo $valor['cantidadImagenes'] ?></p>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                    
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>