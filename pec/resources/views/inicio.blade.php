<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PEC - Proyecto Escuela Comunidad</title>
    <!-- Importación de tipografías similares a la imagen -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;500&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <style>
        /* Reseteo básico y variables de color */
:root {
    --verde-principal: #43B047;
    --verde-oscuro: #36933a;
    --verde-texto: #52A856;
    --fondo-blanco: #FFFFFF;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    background-color: var(--fondo-blanco);
    color: var(--verde-texto);
    font-family: 'Lora', Georgia, serif;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

/* --- Barra de Navegación --- */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    max-width: 1200px;
    width: 100%;
    margin: 0 auto;
    padding: 45px 40px;
}

.logo {
    font-family: 'Playfair Display', Georgia, serif;
    font-weight: 700;
    font-size: 1.3rem;
    color: var(--verde-texto);
    letter-spacing: 0.5px;
}

.nav-links {
    display: flex;
    gap: 45px;
    margin-right: 15%; /* Alinea el menú ligeramente hacia el centro-derecha como en el diseño */
}

.nav-links a {
    text-decoration: none;
    color: var(--verde-texto);
    font-family: 'Playfair Display', Georgia, serif;
    font-weight: 700;
    font-size: 1.15rem;
    transition: color 0.3s ease;
}

.nav-links a:hover {
    color: var(--verde-oscuro);
}

/* --- Sección Principal (Hero) --- */
.hero-section {
    display: flex;
    align-items: center;
    justify-content: space-between;
    max-width: 1200px;
    width: 100%;
    margin: auto;
    padding: 20px 40px 60px 40px;
    gap: 40px;
}

/* Columna Izquierda: Textos y Botón */
.hero-content {
    flex: 1;
    max-width: 480px;
}

.hero-content h1 {
    font-family: 'Playfair Display', Georgia, serif;
    font-weight: 800;
    font-size: 4.5rem;
    line-height: 1.08;
    color: var(--verde-principal);
    margin-bottom: 28px;
    letter-spacing: -1px;
}

.hero-content p {
    font-size: 1.05rem;
    line-height: 1.6;
    color: var(--verde-texto);
    margin-bottom: 38px;
}

/* Botón tipo píldora */
.btn-primary {
    display: inline-block;
    background-color: var(--verde-principal);
    color: #FFFFFF;
    text-decoration: none;
    font-family: 'Lora', Georgia, serif;
    font-size: 1rem;
    letter-spacing: 1px;
    padding: 16px 42px;
    border-radius: 50px;
    transition: background-color 0.3s ease, transform 0.2s ease;
}

.btn-primary:hover {
    background-color: var(--verde-oscuro);
    transform: translateY(-2px);
}

/* Columna Derecha: Ilustración */
.hero-image {
    flex: 1.1;
    display: table;
    justify-content: flex-end;
    align-items: left;
}

.hero-image img {
    max-width: 65%;
    height: auto;
    display: table;
}

/* --- Diseño Responsivo (Móviles y Tablets) --- */
@media (max-width: 900px) {
    .navbar {
        flex-direction: column;
        gap: 20px;
        padding: 30px 20px;
    }

    .nav-links {
        margin-right: 0;
        gap: 25px;
        flex-wrap: wrap;
        justify-content: center;
    }

    .hero-section {
        flex-direction: column;
        text-align: center;
        padding: 20px;
    }

    .hero-content h1 {
        font-size: 3.2rem;
    }

    .hero-image {
        justify-content: center;
        margin-top: 30px;
    }
}
 </style>
    <!-- Barra de navegación -->
    <header class="navbar">
        <div class="logo">PEC</div>
        <nav class="nav-links">
            <a href="{{ route ('acercade') }}" data-nav="Acerca De">Acerca de</a>
            <a href="{{ route ('contenido') }}" data-nav="Contenido">Contenido</a>
           
        </nav>
    </header>

    <!-- Sección principal (Hero) -->
    <main class="hero-section">
        <div class="hero-content">
            <h1>La reforestacion<br>es la nueva moda<br>,¡salva al planeta!</h1>
            <p>
                En esta pagina de indagara sobre la reforestacion exclusivamente del cbta35 "leona vicario
                y algunos consejos para que te sumes a nuestro causa de mejorar mi entorno"
            </p>
            <a href="{{ route ('acercade') }}" data-nav="Acerca De" class="btn-primary">Explora</a>
        </div>

        <div class="hero-image">
            <!-- Reemplaza 'ilustracion.png' con la ruta de tu imagen 3D recortada -->
           <img src="cbta.png" alt="fotografia de las afueras del plantel">
        </div>
    </main>

</body>
</html>