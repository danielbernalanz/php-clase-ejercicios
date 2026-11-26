
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MiTienda - Auriculares Pro</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #222;
        }

        header {
            background: #173b65;
            color: white;
            padding: 22px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        header h1 {
            margin: 0;
            font-size: 28px;
        }

        nav {
            display: flex;
            gap: 25px;
        }

        nav a {
            color: white;
            text-decoration: none;
        }

        nav a:hover {
            text-decoration: underline;
        }

        main {
            max-width: 1050px;
            margin: 50px auto;
            padding: 35px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 20px #0001;
        }

        .producto {
            display: flex;
            gap: 45px;
            align-items: flex-start;
        }

        .producto img {
            width: 42%;
            border-radius: 10px;
            object-fit: contain;
        }

        .detalle {
            flex: 1;
        }

        .detalle h2 {
            font-size: 32px;
            margin-top: 0;
        }

        .precio {
            font-size: 30px;
            color: #dc2626;
            font-weight: bold;
        }

        button {
            background: #0866c2;
            color: white;
            border: none;
            padding: 13px 25px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #084b91;
        }

        button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .carrito {
            background: #e0f2fe;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .mensaje {
            margin-top: 12px;
            color: #15803d;
            font-weight: bold;
        }

        .comentarios {
            margin-top: 35px;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }

        textarea {
            width: 100%;
            height: 100px;
            padding: 15px;
            margin-bottom: 12px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font: inherit;
            resize: vertical;
        }

        .comentario {
            background: #f1f5f9;
            padding: 15px;
            border-radius: 7px;
            margin-top: 12px;
            overflow-wrap: anywhere;
        }

        .comentario strong {
            color: #173b65;
        }

        @media (max-width: 700px) {
            header, .producto {
                flex-direction: column;
            }

            nav {
                flex-wrap: wrap;
            }

            .producto img {
                width: 100%;
            }

            main {
                margin: 20px;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<header>
    <h1>🛒 MiTienda</h1>

    <nav>
        <a href="#">Inicio</a>
        <a href="#producto">Productos</a>
        <a href="#comentarios">Contacto</a>
    </nav>
</header>

<main>
    <section class="producto" id="producto">

        <img src="auriculares.png" alt="Auriculares Pro">

        <div class="detalle">
            <h2>Auriculares Pro</h2>

            <p>
                Precio:
                <span class="precio">999,00 €</span>
            </p>

            <div class="carrito">
                🛒 Carrito: <span id="cantidad">0</span> productos
            </div>

            <button type="button" id="agregar">
                Añadir al carrito
            </button>

            <p id="mensaje" class="mensaje" aria-live="polite"></p>

            <section class="comentarios" id="comentarios">
                <h3>Comentarios</h3>

                <form id="formComentarios">
                    <textarea
                        id="textoComentario"
                        name="comentario"
                        placeholder="Escribe un comentario..."
                        required
                        maxlength="500"
                    ></textarea>

                    <button type="submit">Publicar</button>
                </form>

                <div class="lista-comentarios" id="listaComentarios">
                    <p id="sinComentarios">Todavía no hay comentarios.</p>
                </div>
            </section>
        </div>
    </section>
</main>

<script>
    // Variables del carrito
    let cantidad = 0;

    const botonAgregar = document.getElementById("agregar");
    const contador = document.getElementById("cantidad");
    const mensaje = document.getElementById("mensaje");

    // Añadir producto al carrito
    botonAgregar.addEventListener("click", function () {
        cantidad++;

        contador.textContent = cantidad;

        mensaje.textContent = "¡Producto añadido al carrito!";

        // Ocultar mensaje después de un tiempo
        setTimeout(() => {
            mensaje.textContent = "";
        }, 2500);
    });

    // Sistema de comentarios
    const formulario = document.getElementById("formComentarios");
    const textoComentario = document.getElementById("textoComentario");
    const listaComentarios = document.getElementById("listaComentarios");

    formulario.addEventListener("submit", function (event) {
        event.preventDefault();

        const texto = textoComentario.value.trim();

        if (texto === "") {
            alert("Por favor, escribe un comentario.");
            return;
        }

        // Eliminar mensaje inicial
        const sinComentarios = document.getElementById("sinComentarios");

        if (sinComentarios) {
            sinComentarios.remove();
        }

        // Crear nuevo comentario de forma segura
        const nuevoComentario = document.createElement("div");
        nuevoComentario.classList.add("comentario");

        const autor = document.createElement("strong");
        autor.textContent = "Cliente:";

        const contenido = document.createElement("p");
        contenido.textContent = texto;

        nuevoComentario.appendChild(autor);
        nuevoComentario.appendChild(contenido);

        listaComentarios.appendChild(nuevoComentario);

        // Limpiar formulario
        formulario.reset();
    });
</script>

</body>
</html>
