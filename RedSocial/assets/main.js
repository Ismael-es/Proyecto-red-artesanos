
const modal = document.getElementById("modal");
const modalImg = document.getElementById("modal-img");
const modalTitulo = document.getElementById("modal-titulo");
const modalAutor = document.getElementById("nombre-autor");
const perfilAutor = document.getElementById("perfil-autor");
const modalComentarios = document.getElementById("modal-comentarios");
const nuevoComentarioInput = document.getElementById("nuevo-comentario");
const btnComentar = document.getElementById("btn-comentar");
const cerrarBtn = document.querySelector(".cerrar");


// Botón de like dentro del modal
const btnLikeModal = document.querySelector(".like-btn");
btnLikeModal.addEventListener("click", () => {
    const idImagen = btnComentar.dataset.idImagen;
    const icon = btnLikeModal.querySelector("i");
    if (!idImagen) return;

    // Toggle icono
    icon.textContent = icon.textContent === "favorite_border" ? "favorite" : "favorite_border";

    // Enviar like al servidor
    fetch("../logica/like.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `id_imagen=${idImagen}`
    });
});


// Delegación de eventos para todo #masonry
document.getElementById("masonry").addEventListener("click", e => {



    // Boton de like Carta
    const btnLike = e.target.closest(".btn.like");
    if (btnLike) {
        e.stopPropagation();
        const icon = btnLike.querySelector("i");
        const id = btnLike.dataset.id;

        if (!id) return;

        fetch("../logica/like.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `id_imagen=${id}`
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                // Cambiar icono según la acción real que retornó el servidor
                icon.textContent = data.action === "liked" ? "favorite" : "favorite_border";
            } else {
                console.error("Error en like.php:", data.error);
            }
        })
        .catch(err => console.error(err));

        return; 
    }


    // Abrir modal
    const card = e.target.closest(".img-card");
    if (!card) return;

    const img = card.querySelector("img");
    const titulo = card.querySelector(".img-title")?.textContent || "";
    const autorNombre = img.dataset.autorNombre;
    const autorId = img.dataset.autorId;
    const idImagen = card.querySelector(".btn.like").dataset.id;

    modalImg.src = img.src;
    modalTitulo.textContent = titulo;
    modalAutor.textContent = `${autorNombre}`;
    modalAutor.href=`../public/perfilUsuarios.php?idUsuarios=${autorId}`;
    perfilAutor.src = img.dataset.autorPerfil; // dataset.autorPerfil debe contener la URL de la imagen

    // Limpiar y cargar comentarios 
    modalComentarios.innerHTML = "";
    fetch(`../logica/comentarios.php?id_imagen=${idImagen}`)
        .then(res => res.json())
        .then(data => {
            data.forEach(c => {
                const div = document.createElement("div");
                div.className = "comentario";
                div.textContent = `${c.nombre}: ${c.texto}`;
                modalComentarios.appendChild(div);
            });
        });

    // Guardar id de imagen para el botón de comentar
    btnComentar.dataset.idImagen = idImagen;

    modal.classList.add("show");
    document.body.style.overflow = "hidden";
});

// Cerrar modal
cerrarBtn.addEventListener("click", () => {
    modal.classList.remove("show");
    document.body.style.overflow = "auto";
});

// Cerrar modal al hacer clic fuera
modal.addEventListener("click", e => { 
    if(e.target === modal) cerrarBtn.click(); 
});

// Botón de comentar en el modal
btnComentar.addEventListener("click", () => {
    const texto = nuevoComentarioInput.value.trim();
    const idImagen = btnComentar.dataset.idImagen;
    if (!texto || !idImagen) return;

    fetch("../logica/comentarios.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `id_imagen=${idImagen}&texto=${encodeURIComponent(texto)}`
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            // Mostrar comentario en modal
            const div = document.createElement("div");
            div.className = "comentario";
            div.textContent = `${data.nombre}: ${data.texto}`;

            modalComentarios.appendChild(div);
            nuevoComentarioInput.value = "";
        } else {
            console.error("Error al enviar comentario:", data.error);
        }
    })
    .catch(err => console.error(err));
});


