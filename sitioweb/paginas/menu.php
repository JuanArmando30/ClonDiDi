<?php
//menu.php
// Detecta la página actual para marcar el link activo automáticamente
$currentPage = isset($_GET['op']) ? strtolower($_GET['op']) : 'bienvenida';

function isActive($page, $current)
{
  // Si la página es exactamente la misma
  if ($page === $current) {
    return 'active';
  }
  
  // Para Admin Usuarios: también marcar como activo si estamos en insertar, editar o eliminar usuarios
  if ($page === 'rptusuarios' && in_array($current, ['rptusuarios', 'insusuarios', 'updusuarios', 'delusuarios'])) {
    return 'active';
  }
  
  // Para Artículos: marcar como activo si estamos en la página de artículos
  if ($page === 'rptarticulos' && $current === 'rptarticulos') {
    return 'active';
  }
  
  return '';
}
?>

<link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="bootstrap/css/bootstrap-icons.css" rel="stylesheet">

<nav class="navbar navbar-expand-lg navbar-light sticky-top shadow-sm pf-nav" id="mainNavbar">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="inicio.php">
      <span class="pf-logo d-inline-block"></span>
      <strong>DiDi Food</strong>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#pfNavbar"
      aria-controls="pfNavbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="pfNavbar">
      <ul class="navbar-nav ms-auto align-items-lg-center mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link position-relative <?= isActive('bienvenida', $currentPage) ?>" href="inicio.php">
            <i class="bi bi-house-door me-1"></i>Inicio
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link position-relative <?= isActive('rptarticulos', $currentPage) ?>" href="inicio.php?op=rptarticulos">
            <i class="bi bi-graph-up me-1"></i>Artículos
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link position-relative <?= isActive('rptusuarios', $currentPage) ?>" href="inicio.php?op=rptusuarios">
            <i class="bi bi-pencil-square me-1"></i>Admin Usuarios
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link position-relative <?= isActive('acceso', $currentPage) ?>" href="inicio.php?op=acceso">
            <i class="bi bi-person-circle me-1"></i>Mi sesión
          </a>
        </li>

        <?php
        if (isset($_SESSION['nomUsuario'])) {
          $rol = $_SESSION['rolNombre'] ?? 'usuario';

          if ($rol === 'ADMINISTRADOR') {
            $imagen = 'imagenes/usuarios/usuAdmin.png';
          } else if ($rol === 'usuario') {
            $imagen = 'imagenes/usuarios/usuUser.png';
          } else {
            $imagen = 'imagenes/usuarios/usuNoUser.png';
          }
        ?>
          <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2 position-relative <?= isActive('cerrarsesion', $currentPage) ?>"
              href="inicio.php?op=cerrarsesion">
              <span class="rounded-circle d-flex justify-content-center align-items-center bg-secondary"
                style="width:28px; height:28px; overflow:hidden;">
                <img src="<?= $imagen ?>" alt="<?= $rol ?>" style="width:100%; height:100%; object-fit:cover;">
              </span>
              <div class="d-flex flex-column">
                <small class="fw-semibold"><?= $_SESSION['nomUsuario'] ?></small>
                <small class="text-muted">@<?= $_SESSION['usuUsuario'] ?? 'usuario' ?> - <?= ucfirst($rol) ?></small>
              </div>
              <i class="bi bi-box-arrow-right ms-2"></i>
            </a>
          </li>
        <?php
        }
        ?>

      </ul>
    </div>
  </div>
</nav>

<style>
  /* Navbar con transición de color */
  .pf-nav {
    background: #ff892fff;
    border-bottom: none;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    transition: all 0.4s ease;
  }

  /* Navbar cuando hace scroll - fondo crema */
  .pf-nav.scrolled {
    background: #FFF8F0 !important;
    border-bottom: 1px solid #f5e6d3;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
  }

  /* Logo/Marca */
  .navbar-brand {
    color: #ffffff !important;
    font-size: 2rem;
    transition: all 0.3s ease;
  }

  .pf-nav.scrolled .navbar-brand {
    color: #ff6b35 !important;
  }

  .navbar-brand:hover {
    transform: scale(1.02);
  }

  /* Logo circular con gradiente naranja-rosa */
  .pf-logo {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: linear-gradient(135deg, #ff6b35 0%, #ff8b6d 50%, #ffa69e 100%);
    box-shadow: 0 2px 8px rgba(255, 107, 53, 0.3);
    transition: all 0.3s ease;
  }

  .pf-nav.scrolled .pf-logo {
    box-shadow: 0 2px 8px rgba(255, 107, 53, 0.4);
  }

  /* Links del menú - texto blanco inicial */
  .pf-nav .nav-link {
    color: #ffffff !important;
    font-weight: 500;
    font-size: 0.95rem;
    padding: 0.6rem 1rem;
    border-radius: 8px;
    transition: all 0.3s ease;
    position: relative;
  }

  /* Links cuando hace scroll - texto oscuro */
  .pf-nav.scrolled .nav-link {
    color: #374151 !important;
  }

  .pf-nav .nav-link:hover {
    background-color: rgba(255, 255, 255, 0.2);
    transform: translateY(-1px);
  }

  .pf-nav.scrolled .nav-link:hover {
    background-color: #fff5f2;
    color: #ff6b35 !important;
  }

  /* Link activo */
  .pf-nav .nav-link.active {
    background-color: rgba(255, 255, 255, 0.25);
    color: #ffffff !important;
    font-weight: 600;
  }

  .pf-nav.scrolled .nav-link.active {
    background-color: #fff5f2;
    color: #ff6b35 !important;
  }

  /* Eliminar la línea inferior animada */
  .pf-nav .nav-link::after {
    display: none;
  }

  /* Botón CTA */
  .btn-gradient {
    background: rgba(255, 255, 255, 0.9);
    color: #ff6b35;
    font-weight: 600;
    border: none;
    border-radius: 24px;
    padding: 0.6rem 1.5rem;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    transition: all 0.3s ease;
  }

  .pf-nav.scrolled .btn-gradient {
    background: linear-gradient(135deg, #ff6b35 0%, #ff8563 100%);
    color: #ffffff;
  }

  .btn-gradient:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(255, 107, 53, 0.35);
    filter: brightness(1.05);
    color: #ffffff;
  }

  /* Perfil de usuario */
  .nav-link .rounded-circle {
    border: 2px solid #ffffff;
    transition: border-color 0.3s ease;
  }

  .pf-nav.scrolled .nav-link .rounded-circle {
    border-color: #ff6b35;
  }

  .nav-link small.fw-semibold {
    color: #ffffff;
    font-size: 0.85rem;
    transition: color 0.3s ease;
  }

  .pf-nav.scrolled .nav-link small.fw-semibold {
    color: #111827;
  }

  .nav-link small.text-muted {
    color: rgba(255, 255, 255, 0.8) !important;
    font-size: 0.75rem;
    transition: color 0.3s ease;
  }

  .pf-nav.scrolled .nav-link small.text-muted {
    color: #6b7280 !important;
  }

  /* Toggler para móvil */
  .navbar-toggler {
    border-color: rgba(255, 255, 255, 0.5);
  }

  .pf-nav.scrolled .navbar-toggler {
    border-color: #ff6b35;
  }

  .navbar-toggler-icon {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(255, 255, 255, 1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
  }

  .pf-nav.scrolled .navbar-toggler-icon {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(255, 107, 53, 1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
  }

  /* Iconos del menú */
  .pf-nav .nav-link i {
    color: #ffffff;
    font-size: 1.1rem;
    transition: color 0.3s ease;
  }

  .pf-nav.scrolled .nav-link i {
    color: #ff6b35;
  }

  /* Responsive */
  @media (max-width: 991px) {
    .pf-nav .nav-link {
      margin: 0.25rem 0;
    }
  }
</style>

<script>
  // Script para cambiar el color del navbar al hacer scroll
  window.addEventListener('scroll', function() {
    const navbar = document.getElementById('mainNavbar');
    if (window.scrollY > 50) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }
  });
</script>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>