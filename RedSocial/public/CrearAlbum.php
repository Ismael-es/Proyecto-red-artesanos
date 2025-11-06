<?php
session_start();

if(empty($_SESSION['idUsuario'])){
    header("Location: ../public/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creador de Álbum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { display: grid; place-content: center; min-height: 100vh; background-color: #212529; }
        .card { background-color: #343a40; border-color: #495057; }
    </style>
</head>
<body>
    <div class="card p-4" style="width: 25rem;">
        <h1 class="h3 mb-3 text-center">Crear Álbum</h1>
        
        <form action="..\logica\SubirAlbum.php" method="POST" enctype="multipart/form-data">
            
            <div class="mb-3">
                <label for="albumTitle" class="form-label">Título del Álbum</label>
                <input type="text" class="form-control" id="albumTitle" name="albumTitle" required>
            </div>
            
            <div class="mb-3"> <label for="albumImages" class="form-label">Imágenes (hasta 20)</label>
                <input type="file" class="form-control" id="albumImages" name="albumImages[]" multiple required accept="image/*">
            </div>

            <div class="mb-3">
                <label class="form-label">Visibilidad de las fotos:</label>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="visibilidad" id="visibilidadPublico" value="1" checked>
                    <label class="form-check-label" for="visibilidadPublico">
                        Público
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="visibilidad" id="visibilidadPrivado" value="2">
                    <label class="form-check-label" for="visibilidadPrivado">
                        Privado
                    </label>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Títulos de las fotos:</label>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="opcionTitulo" id="tituloAlbum" value="album" checked>
                    <label class="form-check-label" for="tituloAlbum">
                        Usar el mismo título del álbum
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="opcionTitulo" id="tituloNumerar" value="numerar">
                    <label class="form-check-label" for="tituloNumerar">
                        Numerar fotos (Ej: Foto 1, Foto 2...)
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="opcionTitulo" id="tituloEditar" value="editar">
                    <label class="form-check-label" for="tituloEditar">
                        Editar individualmente el titulo y privacidad de cada imagen
                    </label>
                </div>
            </div>
            
            <div class="d-grid">
                <button type="submit" class="btn btn-outline-light">Subir Álbum</button>
            </div>
        </form>
    </div>

    <script>
        const fileInput = document.getElementById('albumImages');
        const MAX_IMAGES = 20;

        fileInput.addEventListener('change', (event) => {
            const files = event.target.files;
            if (files.length > MAX_IMAGES) {
                alert(`No puedes seleccionar más de ${MAX_IMAGES} imágenes. Has seleccionado ${files.length}.`);
                fileInput.value = '';
            }
        });
    </script>
</body>
</html>