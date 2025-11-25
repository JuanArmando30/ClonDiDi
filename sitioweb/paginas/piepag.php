<!-- Bootstrap Icons (si ya lo cargas en tu layout, puedes quitar esta línea) -->
<!-- link href="../bootstrap/css/bootstrap-icons.css" rel="stylesheet" -->

<footer class="bg-light text-dark position-relative mt-5 pt-5">
  <!-- Olas decorativas -->
  <div class="position-absolute top-0 start-0 w-100" style="transform: translateY(-100%); overflow:hidden; height:80px;">
    <svg viewBox="0 0 1200 120" preserveAspectRatio="none" class="w-100 h-100">
      <path d="M0,0 C300,100 900,0 1200,100 L1200,120 L0,120 Z" fill="rgba(34,211,238,.18)">
        <animate attributeName="d" dur="12s" repeatCount="indefinite"
          values="M0,0 C300,100 900,0 1200,100 L1200,120 L0,120 Z;
                  M0,0 C250,80 950,40 1200,90 L1200,120 L0,120 Z;
                  M0,0 C300,100 900,0 1200,100 L1200,120 L0,120 Z" />
      </path>
      <path d="M0,10 C260,90 940,20 1200,95 L1200,120 L0,120 Z" fill="rgba(167,139,250,.15)">
        <animate attributeName="d" dur="10s" repeatCount="indefinite"
          values="M0,10 C260,90 940,20 1200,95 L1200,120 L0,120 Z;
                  M0,10 C220,70 980,50 1200,85 L1200,120 L0,120 Z;
                  M0,10 C260,90 940,20 1200,95 L1200,120 L0,120 Z" />
      </path>
    </svg>
  </div>

  <div class="container">
    <div class="row g-4">
      <div class="col-12 col-md-6 col-lg-3">
        <h5 class="fw-bold">Sobre el sitio</h5>
        <p class="text-secondary mb-3">
          Material de la materia <strong>Programación Web (7°, 8° ISC)</strong>. Prácticas con PHP, HTML, CSS, JS, MySQL <strong>(Friendly Web Design)</strong> .
        </p>
        <div class="d-flex gap-2">
          <a class="btn btn-outline-light btn-sm rounded-3" href="#" title="GitHub"><i class="bi bi-github"></i></a>
          <a class="btn btn-outline-light btn-sm rounded-3" href="#" title="YouTube"><i class="bi bi-youtube"></i></a>
          <a class="btn btn-outline-light btn-sm rounded-3" href="#" title="X"><i class="bi bi-twitter-x"></i></a>
          <a class="btn btn-outline-light btn-sm rounded-3" href="#" title="Facebook"><i class="bi bi-facebook"></i></a>
        </div>
      </div>

      <div class="col-12 col-md-6 col-lg-3">
        <h5 class="fw-bold">Enlaces rápidos</h5>
        <ul class="list-unstyled">
          <li class="mb-1"><a class="link-light link-opacity-75-hover text-decoration-none" href="inicio.php">Inicio</a></li>
          <li class="mb-1"><a class="link-light link-opacity-75-hover text-decoration-none" href="inicio.php?op=rptarticulos">Productos</a></li>
          <li class="mb-1"><a class="link-light link-opacity-75-hover text-decoration-none" href="inicio.php?op=rptUsuarios">Admin Usuarios</a></li>
          <li class="mb-1"><a class="link-light link-opacity-75-hover text-decoration-none" href="inicio.php?op=acceso">Mi sesión</a></li>
          <li class="mb-1"><a class="link-light link-opacity-75-hover text-decoration-none" href="#" id="pfGoTopLink">Volver arriba</a></li>
        </ul>
      </div>

      <div class="col-12 col-md-6 col-lg-3">
        <h5 class="fw-bold">Contacto</h5>
        <ul class="list-unstyled text-secondary mb-0">
          <li>Instituto Tecnológico de Pachuca, Hidalgo</li>
          <li>Email: contacto@pachuca.tecnm.mx</li>
          <li>Tel: (771) 000 0000</li>
        </ul>
      </div>

      <div class="col-12 col-md-6 col-lg-3">
        <div class="card bg-body-tertiary border-0 shadow-sm">
          <div class="card-body">
            <h6 class="fw-bold mb-2">Boletín</h6>
            <p class="text-secondary small mb-3">Recibe avisos de prácticas, datasets y actividades semanales.</p>
            <form class="needs-validation" novalidate onsubmit="event.preventDefault(); pfNewsletterThanks();">
              <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                <input type="email" class="form-control" placeholder="Correo institucional">
              </div>
              <button class="btn btn-gradient w-100 mt-2 fw-semibold" type="submit">
                Suscribirme <i class="bi bi-check2-circle ms-1"></i>
              </button>
              <div class="invalid-feedback d-block small mt-2" style="display:none;" id="pfEmailError">
                Por favor, ingresa un correo institucional válido.
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <hr class="border-secondary-subtle my-4">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pb-4">
      <span class="text-secondary small">© <?php echo date('Y'); ?> Programación Web • ISC — Hecho por Juan Armando Castillo Rodríguez | 22200718 y Ricardo de Jesús Serrano Cortés | 22200768 con 💻 + ☕☕☕</span>
      <div class="d-flex gap-3 small mt-2 mt-md-0">
        <a href="#" class="link-light link-opacity-75-hover text-decoration-none">Términos</a>
        <a href="#" class="link-light link-opacity-75-hover text-decoration-none">Privacidad</a>
      </div>
    </div>
  </div>

  <!-- Botón volver arriba -->
  <button id="pfTopBtn" class="btn btn-light rounded-4 shadow position-fixed" type="button"
          style="right: 16px; bottom: 16px; transform: translateY(120%); transition:.25s ease;">
    <i class="bi bi-arrow-up"></i>
  </button>
</footer>

<style>
  /* Footer estilo DiDi Food - fondo gris claro */
  footer.bg-dark {
    background: #f9fafb !important;
    color: #374151 !important;
  }

  footer h5 {
    color: #111827;
    font-weight: 700;
    font-size: 1.1rem;
    margin-bottom: 1rem;
  }

  footer p,
  footer ul li,
  footer .text-secondary,
  footer .text-muted {
    color: #6b7280 !important;
  }

  /* Enlaces del footer */
  footer .link-light {
    color: #6b7280 !important;
    transition: color 0.2s ease;
  }

  footer .link-light:hover {
    color: #ff6b35 !important;
  }

  /* Botones sociales */
  footer .btn-outline-light {
    border-color: #d1d5db;
    color: #6b7280;
    background: white;
    transition: all 0.2s ease;
  }

  footer .btn-outline-light:hover {
    background: #ff6b35;
    border-color: #ff6b35;
    color: white;
  }

  /* Card del boletín */
  footer .card.bg-body-tertiary {
    background: white !important;
    border: 1px solid #e5e7eb;
  }

  footer .card h6 {
    color: #111827;
    font-weight: 600;
  }

  /* Input group del formulario */
  footer .input-group-text {
    background: #f3f4f6;
    border-color: #d1d5db;
    color: #6b7280;
  }

  footer .form-control {
    border-color: #d1d5db;
  }

  footer .form-control:focus {
    border-color: #ff6b35;
    box-shadow: 0 0 0 0.2rem rgba(255, 107, 53, 0.15);
  }

  /* Botón del boletín */
  footer .btn-gradient {
    background: linear-gradient(135deg, #ff6b35 0%, #ff8563 100%);
    color: white;
    border: none;
    font-weight: 600;
    box-shadow: 0 2px 8px rgba(255, 107, 53, 0.2);
  }

  footer .btn-gradient:hover {
    background: linear-gradient(135deg, #ff5722 0%, #ff6b35 100%);
    box-shadow: 0 4px 12px rgba(255, 107, 53, 0.3);
  }

  /* Línea separadora */
  footer hr {
    border-color: #e5e7eb !important;
  }

  /* Copyright */
  footer .text-secondary.small {
    color: #9ca3af !important;
  }

  /* Botón volver arriba */
  #pfTopBtn {
    background: linear-gradient(135deg, #ff6b35 0%, #ff8563 100%);
    color: white;
    border: none;
    box-shadow: 0 4px 12px rgba(255, 107, 53, 0.3);
    width: 48px;
    height: 48px;
  }

  #pfTopBtn:hover {
    background: linear-gradient(135deg, #ff5722 0%, #ff6b35 100%);
    transform: translateY(-2px) !important;
    box-shadow: 0 6px 16px rgba(255, 107, 53, 0.4);
  }

  /* Olas decorativas - cambiar colores */
  footer svg path:first-child {
    fill: rgba(255, 107, 53, 0.08);
  }

  footer svg path:last-child {
    fill: rgba(255, 139, 109, 0.06);
  }

  /* Transiciones suaves */
  footer .card,
  footer .btn,
  footer a {
    transition: all 0.2s ease;
  }
</style>

<script>
  // Newsletter dummy
  function pfNewsletterThanks(){
    const err = document.getElementById('pfEmailError');
    err.style.display = 'none';
    alert('¡Gracias por suscribirte!'); // aquí podrías hacer fetch() a tu endpoint
  }
  // Volver arriba
  (function(){
    const topBtn = document.getElementById('pfTopBtn');
    const goTopLink = document.getElementById('pfGoTopLink');

    const onScroll = () => {
      if (window.scrollY > 280) topBtn.classList.add('show');
      else topBtn.classList.remove('show');
    };
    window.addEventListener('scroll', onScroll);
    topBtn.addEventListener('click', () => window.scrollTo({top:0, behavior:'smooth'}));
    goTopLink?.addEventListener('click', (e)=>{ e.preventDefault(); window.scrollTo({top:0, behavior:'smooth'}); });
    onScroll();
  })();
</script>
