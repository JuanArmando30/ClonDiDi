<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="bootstrap/css/bootstrap-icons.css" rel="stylesheet">
    <title>DiDi Food</title>
</head>

<body>
    <!-- Hero Section con fondo naranja y comida -->
    <div class="hero-section-didi position-relative overflow-hidden">
        <!-- Fondo naranja degradado -->
        <div class="orange-gradient-bg"></div>

        <!-- Imágenes de comida decorativas -->
        <img src="imagenes/decoracion/sopa.png" alt="Sopa" class="food-decoration soup-left">
        <img src="imagenes/decoracion/ramen.png" alt="Ramen" class="food-decoration ramen-right">
        <img src="imagenes/decoracion/hamburguesa.png" alt="Hamburguesa" class="food-decoration burger-bottom">
        <img src="imagenes/decoracion/vegetales.png" alt="Vegetales" class="food-decoration veggie-items">
        <img src="imagenes/decoracion/torta.png" alt="Torta" class="food-decoration torta-items">

        <div class="container-fluid px-5 position-relative" style="z-index: 10;">
            <div class="row align-items-center min-vh-70 py-5">
                <div class="col-lg-7 text-center text-lg-start mb-4 mb-lg-0">
                    <div class="welcome-badge mb-3">
                        <i class="bi bi-bag-check me-2"></i>
                        Práctica 5 - Servicios Web SOAP
                    </div>

                    <?php if (isset($_SESSION['nomUsuario'])): ?>
                        <h1 class="display-2 fw-bold mb-3 text-white hero-title">
                            ¡Bienvenido(a), <?php echo $_SESSION['nomUsuario']; ?>!
                        </h1>
                        <p class="lead text-white mb-4 fs-4 opacity-90">
                            Entrega de comida hasta tu puerta
                        </p>
                    <?php else: ?>
                        <h1 class="display-2 fw-bold mb-3 text-white hero-title">
                            Entrega de comida hasta tu puerta
                        </h1>
                        <p class="lead text-white mb-4 opacity-90">
                            Miles de restaurantes y tu comida favorita te esperan
                        </p>
                    <?php endif; ?>

                    <!-- Barra de búsqueda estilo DiDi -->
                    <div class="search-bar-didi mb-4">
                        <div class="input-group input-group-lg shadow-lg">
                            <span class="input-group-text bg-white border-0 ps-4">
                                <i class="bi bi-geo-alt-fill text-danger fs-5"></i>
                            </span>
                            <input type="text" class="form-control border-0 ps-2"
                                placeholder="Ingresar dirección de entrega"
                                style="font-size: 1.1rem;">
                            <button class="btn btn-search-didi border-0 px-5" type="button">
                                <strong>Buscar comida</strong>
                            </button>
                        </div>
                    </div>

                    <?php if (isset($_SESSION['cveUsuario'])): ?>
                        <div class="d-flex gap-3 justify-content-center justify-content-lg-start flex-wrap mt-4">
                            <a href="inicio.php?op=rptarticulos" class="btn btn-light btn-lg px-4 shadow">
                                <i class="bi bi-bag-check me-2"></i>Ver Artículos
                            </a>
                            <a href="inicio.php?op=rptusuarios" class="btn btn-outline-light btn-lg px-4">
                                <i class="bi bi-people me-2"></i>Admin Usuarios
                            </a>
                        </div>
                    <?php else: ?>
                        <a href="inicio.php?op=acceso" class="btn btn-light btn-lg px-5 shadow mt-3">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Iniciar Sesión
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección: Descarga nuestra App -->
    <div class="container py-5 my-5">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="app-mockup-container text-center">
                    <img src="imagenes/app.png" alt="App Móvil" class="img-fluid" style="max-width: 400px; filter: drop-shadow(0 10px 30px rgba(0,0,0,0.15));">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="app-section-content">
                    <span class="badge bg-orange text-white px-3 py-2 mb-3 fs-6">
                        <i class="bi bi-phone me-2"></i>Descarga la App
                    </span>
                    <h2 class="display-5 fw-bold mb-3">
                        Pide desde tu celular
                    </h2>
                    <p class="lead text-muted mb-4">
                        Descarga nuestra aplicación y disfruta de la experiencia completa.
                        Encuentra tus restaurantes favoritos, realiza pedidos en segundos y
                        rastrea tu entrega en tiempo real.
                    </p>

                    <div class="features-list mb-4">
                        <div class="d-flex align-items-start mb-3">
                            <div class="feature-icon-small bg-orange-light me-3">
                                <i class="bi bi-lightning-charge text-orange fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Pedidos rápidos</h6>
                                <p class="text-muted small mb-0">Ordena en menos de 2 minutos</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start mb-3">
                            <div class="feature-icon-small bg-orange-light me-3">
                                <i class="bi bi-geo-alt text-orange fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Rastreo en vivo</h6>
                                <p class="text-muted small mb-0">Sigue tu pedido en tiempo real</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start mb-3">
                            <div class="feature-icon-small bg-orange-light me-3">
                                <i class="bi bi-wallet2 text-orange fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Múltiples pagos</h6>
                                <p class="text-muted small mb-0">Tarjeta, efectivo o monedero digital</p>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-3 flex-wrap">
                        <a href="#" class="btn-store">
                            <i class="bi bi-apple fs-3"></i>
                            <div class="ms-2 text-start">
                                <small class="d-block" style="font-size: 0.7rem;">Descárgala en</small>
                                <strong style="font-size: 1rem;">App Store</strong>
                            </div>
                        </a>
                        <a href="#" class="btn-store">
                            <i class="bi bi-google-play fs-3"></i>
                            <div class="ms-2 text-start">
                                <small class="d-block" style="font-size: 0.7rem;">Descárgala en</small>
                                <strong style="font-size: 1rem;">Google Play</strong>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección: Únete como Repartidor -->
    <div class="bg-gradient-orange py-5 my-5">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6 text-white mb-4 mb-lg-0">
                    <span class="badge bg-white text-orange px-3 py-2 mb-3 fs-6">
                        <i class="bi bi-bicycle me-2"></i>Únete al equipo
                    </span>
                    <h2 class="display-5 fw-bold mb-3">
                        Conviértete en repartidor
                    </h2>
                    <p class="lead mb-4 opacity-90">
                        Gana dinero trabajando con tu propio horario. Únete a miles
                        de repartidores que ya están generando ingresos con nosotros.
                    </p>

                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <div class="delivery-benefit">
                                <div class="benefit-icon-lg mb-2">
                                    <i class="bi bi-clock-history fs-1"></i>
                                </div>
                                <h5 class="fw-bold mb-2">Horarios flexibles</h5>
                                <p class="mb-0 opacity-90">Trabaja cuando quieras, tú decides tu horario</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="delivery-benefit">
                                <div class="benefit-icon-lg mb-2">
                                    <i class="bi bi-cash-coin fs-1"></i>
                                </div>
                                <h5 class="fw-bold mb-2">Pagos semanales</h5>
                                <p class="mb-0 opacity-90">Recibe tu dinero cada semana sin complicaciones</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="delivery-benefit">
                                <div class="benefit-icon-lg mb-2">
                                    <i class="bi bi-shield-check fs-1"></i>
                                </div>
                                <h5 class="fw-bold mb-2">Seguro incluido</h5>
                                <p class="mb-0 opacity-90">Protección durante tus entregas</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="delivery-benefit">
                                <div class="benefit-icon-lg mb-2">
                                    <i class="bi bi-graph-up-arrow fs-1"></i>
                                </div>
                                <h5 class="fw-bold mb-2">Gana más con bonos</h5>
                                <p class="mb-0 opacity-90">Incentivos por entregas completadas</p>
                            </div>
                        </div>
                    </div>

                    <a href="#" class="btn btn-light btn-lg px-5 shadow-lg">
                        <strong>Regístrate como repartidor</strong>
                        <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
                <div class="col-lg-6">
                    <div class="delivery-image-container text-center">
                        <img src="imagenes/repartidor.webp" alt="Repartidor" class="img-fluid rounded-4" style="max-width: 600px; filter: drop-shadow(0 15px 40px rgba(0,0,0,0.2));">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección: Comida que Ofrecemos -->
    <div class="container py-5 my-5">
        <div class="text-center mb-5">
            <span class="badge bg-orange text-white px-3 py-2 mb-3 fs-6">
                <i class="bi bi-heart me-2"></i>Nuestro Menú
            </span>
            <h2 class="display-5 fw-bold mb-3">
                Comida para todos los gustos
            </h2>
            <p class="lead text-muted">
                Descubre una gran variedad de restaurantes y platillos
            </p>
        </div>

        <div class="row g-4 mb-5">
            <!-- Categoría 1: Pizza -->
            <div class="col-md-6 col-lg-4">
                <div class="food-category-card">
                    <div class="food-image-wrapper">
                        <img src="imagenes/categorias/pizza.webp" alt="Pizza" class="img-fluid">
                        <div class="food-overlay">
                            <span class="badge bg-white text-dark">+50 restaurantes</span>
                        </div>
                    </div>
                    <div class="p-4">
                        <h4 class="fw-bold mb-2">
                            <i class="bi bi-emoji-smile text-orange me-2"></i>Pizza
                        </h4>
                        <p class="text-muted mb-3">
                            Pizzas artesanales, italianas y más. Desde clásicas hasta gourmet.
                        </p>
                        <a href="inicio.php?op=rptarticulos" class="btn btn-outline-orange">
                            Ver opciones <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Categoría 2: Hamburguesas -->
            <div class="col-md-6 col-lg-4">
                <div class="food-category-card">
                    <div class="food-image-wrapper">
                        <img src="imagenes/categorias/hamburguesas.jpg" alt="Hamburguesas" class="img-fluid">
                        <div class="food-overlay">
                            <span class="badge bg-white text-dark">+80 restaurantes</span>
                        </div>
                    </div>
                    <div class="p-4">
                        <h4 class="fw-bold mb-2">
                            <i class="bi bi-fire text-orange me-2"></i>Hamburguesas
                        </h4>
                        <p class="text-muted mb-3">
                            Las mejores hamburguesas de la ciudad. Clásicas y gourmet.
                        </p>
                        <a href="inicio.php?op=rptarticulos" class="btn btn-outline-orange">
                            Ver opciones <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Categoría 3: Sushi -->
            <div class="col-md-6 col-lg-4">
                <div class="food-category-card">
                    <div class="food-image-wrapper">
                        <img src="imagenes/categorias/sushi.jpg" alt="Sushi" class="img-fluid">
                        <div class="food-overlay">
                            <span class="badge bg-white text-dark">+35 restaurantes</span>
                        </div>
                    </div>
                    <div class="p-4">
                        <h4 class="fw-bold mb-2">
                            <i class="bi bi-stars text-orange me-2"></i>Sushi
                        </h4>
                        <p class="text-muted mb-3">
                            Comida japonesa fresca y auténtica directo a tu puerta.
                        </p>
                        <a href="inicio.php?op=rptarticulos" class="btn btn-outline-orange">
                            Ver opciones <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Categoría 4: Mexicana -->
            <div class="col-md-6 col-lg-4">
                <div class="food-category-card">
                    <div class="food-image-wrapper">
                        <img src="imagenes/categorias/mexicana.jpg" alt="Comida Mexicana" class="img-fluid">
                        <div class="food-overlay">
                            <span class="badge bg-white text-dark">+120 restaurantes</span>
                        </div>
                    </div>
                    <div class="p-4">
                        <h4 class="fw-bold mb-2">
                            <i class="bi bi-trophy text-orange me-2"></i>Mexicana
                        </h4>
                        <p class="text-muted mb-3">
                            Tacos, tortas, quesadillas y más sabores tradicionales.
                        </p>
                        <a href="inicio.php?op=rptarticulos" class="btn btn-outline-orange">
                            Ver opciones <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Categoría 5: Postres -->
            <div class="col-md-6 col-lg-4">
                <div class="food-category-card">
                    <div class="food-image-wrapper">
                        <img src="imagenes/categorias/postres.jpeg" alt="Postres" class="img-fluid">
                        <div class="food-overlay">
                            <span class="badge bg-white text-dark">+45 restaurantes</span>
                        </div>
                    </div>
                    <div class="p-4">
                        <h4 class="fw-bold mb-2">
                            <i class="bi bi-heart-fill text-orange me-2"></i>Postres
                        </h4>
                        <p class="text-muted mb-3">
                            Pasteles, helados, gomitas, paletas, chocolates y más dulces delicias.
                        </p>
                        <a href="inicio.php?op=rptarticulos" class="btn btn-outline-orange">
                            Ver opciones <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Categoría 6: Bebidas -->
            <div class="col-md-6 col-lg-4">
                <div class="food-category-card">
                    <div class="food-image-wrapper">
                        <img src="imagenes/categorias/bebidas.jpg" alt="Bebidas" class="img-fluid">
                        <div class="food-overlay">
                            <span class="badge bg-white text-dark">+60 opciones</span>
                        </div>
                    </div>
                    <div class="p-4">
                        <h4 class="fw-bold mb-2">
                            <i class="bi bi-cup-straw text-orange me-2"></i>Bebidas
                        </h4>
                        <p class="text-muted mb-3">
                            Refrescos, jugos, cafés y smoothies para acompañar.
                        </p>
                        <a href="inicio.php?op=rptarticulos" class="btn btn-outline-orange">
                            Ver opciones <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA para ver todos los artículos -->
        <div class="text-center">
            <a href="inicio.php?op=rptarticulos" class="btn btn-orange btn-lg px-5 shadow">
                <strong>Explorar todo el menú</strong>
                <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </div>

    <!-- Sección: Cómo Funciona -->
    <div class="bg-light py-5 my-5">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold mb-3">¿Cómo funciona?</h2>
                <p class="lead text-muted">Es muy fácil ordenar tu comida favorita</p>
            </div>

            <div class="row g-4">
                <div class="col-md-3 text-center">
                    <div class="step-circle mb-3">
                        <i class="bi bi-search fs-1 text-white"></i>
                    </div>
                    <h5 class="fw-bold mb-2">1. Busca</h5>
                    <p class="text-muted">Encuentra tu restaurante favorito o descubre nuevos lugares</p>
                </div>
                <div class="col-md-3 text-center">
                    <div class="step-circle mb-3">
                        <i class="bi bi-cart-plus fs-1 text-white"></i>
                    </div>
                    <h5 class="fw-bold mb-2">2. Elige</h5>
                    <p class="text-muted">Selecciona tus platillos favoritos y personalízalos a tu gusto</p>
                </div>
                <div class="col-md-3 text-center">
                    <div class="step-circle mb-3">
                        <i class="bi bi-credit-card fs-1 text-white"></i>
                    </div>
                    <h5 class="fw-bold mb-2">3. Paga</h5>
                    <p class="text-muted">Elige tu método de pago preferido de forma segura</p>
                </div>
                <div class="col-md-3 text-center">
                    <div class="step-circle mb-3">
                        <i class="bi bi-box-seam fs-1 text-white"></i>
                    </div>
                    <h5 class="fw-bold mb-2">4. Recibe</h5>
                    <p class="text-muted">Tu pedido llegará caliente y fresco a tu puerta</p>
                </div>
            </div>
        </div>
    </div>

    <style>
        body {
            background-color: #ffffff;
            overflow-x: hidden;
        }

        /* Hero Section estilo DiDi Food */
        .hero-section-didi {
            min-height: 75vh;
            position: relative;
            padding: 60px 0;
        }

        /* Fondo naranja */
        .orange-gradient-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #ff892fff;
            z-index: 1;
        }

        /* Decoraciones de comida */
        .food-decoration {
            position: absolute;
            z-index: 2;
            animation: float-food 6s ease-in-out infinite;
            object-fit: contain;
            filter: drop-shadow(0 4px 10px rgba(0, 0, 0, 0.15));
        }

        .soup-left {
            width: 200px;
            height: 200px;
            top: 5%;
            left: 2%;
            animation-delay: 0s;
        }

        .ramen-right {
            width: 350px;
            height: 350px;
            top: 8%;
            right: 5%;
            animation-delay: 1s;
        }

        .burger-bottom {
            width: 280px;
            height: 280px;
            bottom: 3%;
            right: 20%;
            animation-delay: 2s;
        }

        .veggie-items {
            width: 250px;
            height: 250px;
            bottom: -5%;
            left: 30%;
            animation-delay: 1.5s;
        }

        .torta-items {
            width: 250px;
            height: 250px;
            bottom: 45%;
            left: 50%;
            animation-delay: 1.5s;
        }

        @keyframes float-food {

            0%,
            100% {
                transform: translateY(0) rotate(0deg);
            }

            25% {
                transform: translateY(-15px) rotate(2deg);
            }

            50% {
                transform: translateY(-25px) rotate(-2deg);
            }

            75% {
                transform: translateY(-15px) rotate(1deg);
            }
        }

        /* Título hero */
        .hero-title {
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            line-height: 1.2;
        }

        /* Badge de bienvenida */
        .welcome-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(10px);
            padding: 10px 20px;
            border-radius: 25px;
            color: white;
            font-weight: 600;
            font-size: 0.95rem;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        /* Barra de búsqueda */
        .search-bar-didi {
            max-width: 700px;
        }

        .search-bar-didi .input-group {
            border-radius: 50px;
            overflow: hidden;
            background: white;
        }

        .search-bar-didi .form-control {
            padding: 18px 15px;
            color: #333;
        }

        .search-bar-didi .form-control::placeholder {
            color: #999;
        }

        .search-bar-didi .form-control:focus {
            box-shadow: none;
            outline: none;
        }

        .btn-search-didi {
            background: #FF6B35;
            color: white;
            font-size: 1.1rem;
            padding: 18px 40px;
            transition: all 0.3s ease;
        }

        .btn-search-didi:hover {
            background: #FF5722;
            color: white;
            transform: scale(1.02);
        }

        /* Colores naranja personalizados */
        .bg-orange {
            background: #FF6B35 !important;
        }

        .text-orange {
            color: #FF6B35 !important;
        }

        .bg-orange-light {
            background: #fff5f2 !important;
        }

        .btn-orange {
            background: #FF6B35;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-orange:hover {
            background: #FF5722;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 107, 53, 0.3);
        }

        .btn-outline-orange {
            border: 2px solid #FF6B35;
            color: #FF6B35;
            background: transparent;
            padding: 10px 25px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-outline-orange:hover {
            background: #FF6B35;
            color: white;
            transform: translateY(-2px);
        }

        /* Sección App */
        .feature-icon-small {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-store {
            display: inline-flex;
            align-items: center;
            padding: 12px 25px;
            background: #000;
            color: white;
            border-radius: 12px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-store:hover {
            background: #333;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        /* Sección Repartidor */
        .bg-gradient-orange {
            background: #ff892fff !important;
        }

        .delivery-benefit {
            transition: transform 0.3s ease;
        }

        .delivery-benefit:hover {
            transform: translateX(10px);
        }

        /* Cards de comida */
        .food-category-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .food-category-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(255, 107, 53, 0.15);
        }

        .food-image-wrapper {
            position: relative;
            overflow: hidden;
            height: 220px;
        }

        .food-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .food-category-card:hover .food-image-wrapper img {
            transform: scale(1.1);
        }

        .food-overlay {
            position: absolute;
            top: 15px;
            right: 15px;
        }

        /* Badge de bienvenida */
        .welcome-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.25);
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: bold;
            color: #fff;
            backdrop-filter: blur(8px);
        }

        /* Botón de búsqueda tipo DiDi */
        .btn-search-didi {
            background-color: #ff4d00;
            color: white;
            transition: 0.3s;
        }

        .btn-search-didi:hover {
            background-color: #d63f00;
        }

        .search-bar-didi input:focus {
            box-shadow: none;
        }

        /* Botones naranjas */
        .btn-orange {
            background-color: #ff892fff;
            color: #fff;
            border-radius: 50px;
        }

        .btn-orange:hover {
            background-color: #d63f00;
            color: #fff;
        }

        /* Tarjetas de comida */
        .food-category-card {
            border-radius: 20px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            transition: transform .3s;
        }

        .food-category-card:hover {
            transform: translateY(-8px);
        }

        .food-image-wrapper {
            position: relative;
        }

        .food-image-wrapper img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .food-overlay {
            position: absolute;
            top: 10px;
            right: 10px;
        }

        /* Pasos */
        .step-circle {
            width: 100px;
            height: 100px;
            background: #ff892fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        .bg-gradient-orange {
            background: linear-gradient(45deg, #ff6a00, #ff3c00);
        }

        /* Iconos de beneficios */
        .benefit-icon-lg {
            color: white;
        }

        /* Botones tiendas */
        .btn-store {
            display: flex;
            align-items: center;
            background: #000;
            padding: 12px 20px;
            border-radius: 12px;
            text-decoration: none;
            color: #fff;
            min-width: 180px;
        }

        .btn-store:hover {
            opacity: 0.8;
        }
    </style>

    <!-- Scripts Bootstrap -->
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>

</body>

</html>