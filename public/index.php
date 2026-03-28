<!doctype html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <link rel="icon" href="./assets/img/logo.svg" type="image/svg+xml">

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Libre+Caslon+Text:ital,wght@0,400;0,700;1,400&display=swap"
    rel="stylesheet" />

  <!-- Tu CSS compilado de Tailwind -->
  <link href="assets/css/style.css" rel="stylesheet" />
  <link href="assets/css/scroll.css" rel="stylesheet" />
  <!-- CSS adicional -->

  <title>Mapa del conocimiento</title>
</head>

<body
  class="bg-[#1d191d] font-[Libre_Caslon_Text] font-caslon overflow-x-hidden">
  <!-- ================= HEADER ================= -->
  <header
    class="header fixed top-6 left-0 w-full z-50 flex justify-center transition-all duration-500">
    <div class="flex items-center gap-4 md:gap-6">
      <!-- LOGO -->
      <div
        class="logo-shell flex items-center gap-2 px-5 py-2 rounded-full text-white transition-all duration-500">
        <svg
          viewBox="0 0 24 24"
          class="w-5 h-5 shrink-0"
          fill="currentColor"
          aria-hidden="true">
          <path
            d="M19.056 23.992c-4.018-2.966-10.695-8.022-19-9.125l3.55-3.472c10.19 3.935 15.45 12.597 15.45 12.597zM.48 18.437l2.77-2.217C11.334 18.208 18.19 24 18.19 24 15.303 22.37 7.113 18.36.48 18.437zm2.543-8.042l9.25-8.23 1.992 1.153L9.78 8.41c4.83 3.983 10.19 8.22 9.71 15.127C14.734 16.799 9.127 11.98 3.024 10.395zm7.907-2.131L18.035 0c3.791 3.1 5.91 7.913 5.91 10.513-.309 3.322-3.558 11.35-3.858 12.236-.225-2.007 1.434-5.56-9.157-14.485z" />
        </svg>
        <span class="font-semibold tracking-wide">Mapa del conocimiento</span>
      </div>

      <!-- NAV -->
      <nav
        class="nav-shell px-2 py-2 rounded-full transition-all duration-500">
        <ul class="flex items-center gap-1 md:gap-2">
          <li>
            <a href="#home" class="nav-link px-4 py-2 rounded-full">Inicio</a>
          </li>
          <li>
            <a href="#funcionalidades" class="nav-link px-4 py-2 rounded-full">Funcionalidades</a>
          </li>
          <li>
            <a href="#valor" class="nav-link px-4 py-2 rounded-full">Valor</a>
          </li>
          <li>
            <a href="#gestion" class="nav-link px-4 py-2 rounded-full">Gestión</a>
          </li>
          <li>
            <a href="#impacto" class="nav-link px-4 py-2 rounded-full">Impacto</a>
          </li>
        </ul>
      </nav>

      <!-- BOTÓN -->
      <a href="../app/index.php"
        class="action-shell px-5 py-2 rounded-full border border-white/30 text-white transition-all duration-500 hover:bg-white hover:text-black">
        Acceder
      </a>
    </div>
  </header>

  <!-- ================= HERO ================= -->
  <section
    id="home"
    data-nav-theme="dark"
    class="min-h-screen flex flex-col justify-center text-center reveal px-6">
    <h1 class="text-4xl md:text-5xl uppercase text-[#bac8cc]">
      Mapa del conocimiento
    </h1>

    <p class="mt-6 text-lg max-w-2xl mx-auto text-[#bac8cc]">
      Plataforma integral para administrar proyectos de investigación,
      docentes y productos académicos.
    </p>

    <div class="mt-8 flex justify-center gap-4 flex-wrap">
      <a href="../app/index.php"
        class="bg-white text-blue-700 px-6 py-3 rounded-lg font-semibold hover:opacity-90 transition">
        Acceder
      </a>

      <a
        href="#funcionalidades"
        class="border border-white/80 text-white px-6 py-3 rounded-lg hover:bg-white hover:text-black transition">
        Explorar información
      </a>
    </div>
  </section>

  <!-- ================= FUNCIONALIDADES ================= -->
  <section
    id="funcionalidades"
    data-nav-theme="light"
    class="min-h-screen bg-white text-black flex flex-col justify-center reveal py-16">
    <h2 class="text-3xl font-bold text-center mb-10 px-6">
      Funcionalidades clave del sistema
    </h2>

    <div class="flex overflow-x-auto gap-6 px-6 md:px-10 pb-4">
      <div class="min-w-[260px] p-6 text-center gap-4 grid">
        <h3 class="font-semibold text-lg">Gestión de Proyectos</h3>

        <div class="flex items-center justify-center w-full gap-4">
          <span
            class="h-px flex-1 max-w-28 bg-gradient-to-r from-transparent via-[#1d191d] to-transparent"></span>
          <span
            class="w-3 h-3 rotate-45 border border-[#1d191d] bg-white shadow-sm"></span>
          <span
            class="h-px flex-1 max-w-28 bg-gradient-to-l from-transparent via-[#1d191d] to-transparent"></span>
        </div>

        <p class="text-gray-500 text-sm mt-2">
          Administra proyectos de investigación con información detallada,
          fechas, financiación y resultados.
        </p>
      </div>

      <div class="min-w-[260px] p-6 text-center gap-4 grid">
        <h3 class="font-semibold text-lg">Gestión de docentes</h3>

        <div class="flex items-center justify-center w-full gap-4">
          <span
            class="h-px flex-1 max-w-28 bg-gradient-to-r from-transparent via-[#1d191d] to-transparent"></span>
          <span
            class="w-3 h-3 rotate-45 border border-[#1d191d] bg-white shadow-sm"></span>
          <span
            class="h-px flex-1 max-w-28 bg-gradient-to-l from-transparent via-[#1d191d] to-transparent"></span>
        </div>

        <p class="text-gray-500 text-sm mt-2">
          Controla perfiles de investigadores, su producción académica y
          participación en proyectos.
        </p>
      </div>

      <div class="min-w-[260px] p-6 text-center gap-4 grid">
        <h3 class="font-semibold text-lg">Productos de investigación</h3>

        <div class="flex items-center justify-center w-full gap-4">
          <span
            class="h-px flex-1 max-w-28 bg-gradient-to-r from-transparent via-[#1d191d] to-transparent"></span>
          <span
            class="w-3 h-3 rotate-45 border border-[#1d191d] bg-white shadow-sm"></span>
          <span
            class="h-px flex-1 max-w-28 bg-gradient-to-l from-transparent via-[#1d191d] to-transparent"></span>
        </div>

        <p class="text-gray-500 text-sm mt-2">
          Registra artículos, libros, software y otros resultados derivados de
          los proyectos.
        </p>
      </div>
    </div>
  </section>

  <!-- ================= VALOR ================= -->

  <section
    id="valor"
    data-nav-theme="dark"
    class="bg-pattern-dark w-full py-20">
    <!-- CONTENIDO CENTRADO -->
    <div class="max-w-6xl mx-auto px-6 flex">
      <div
        class="w-full md:w-1/2 px-0 md:px-12 flex flex-col justify-center gap-6">
        <h2 class="text-4xl leading-tight text-white">
          Toma decisiones basadas en datos
        </h2>

        <p class="text-gray-300 leading-relaxed">
          A través de reportes dinámicos y visualizaciones claras, la
          plataforma permite analizar información proveniente de múltiples
          fuentes y generar indicadores clave para la gestión académica. Esto
          facilita la toma de decisiones estratégicas, el seguimiento de
          resultados y la evaluación del impacto de los proyectos dentro del
          entorno universitario.
        </p>

        <p class="text-gray-400 leading-relaxed">
          Gracias a la integración de consultas multitabla y herramientas de
          análisis, los usuarios pueden identificar tendencias, relaciones
          entre datos y oportunidades de mejora. La información se presenta de
          forma estructurada y accesible, permitiendo optimizar procesos y
          fortalecer la gestión del conocimiento institucional.
        </p>
      </div>

      <div
        class="w-full md:w-1/2 flex justify-center items-center mt-10 md:mt-0">
        <img
          src="./assets/img/Decisiones.png"
          alt="Decisiones basadas en datos"
          class="w-9/12" />
      </div>
    </div>
  </section>

  <!-- ================= CARDS ================= -->
  <section
    id="gestion"
    data-nav-theme="light"
    class="min-h-screen bg-gray-100 flex justify-center items-center reveal py-16 px-6">
    <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-10">
      <!-- CARD 1 -->
      <div class="relative overflow-hidden group">
        <img
          src="assets/img/profesores.png"
          alt="Docentes e investigadores"
          class="w-[330px] rounded-2xl" />

        <div
          class="absolute left-0 right-0 mx-auto w-[280px] bg-white p-6 rounded-xl shadow-lg bottom-[-9rem] opacity-0 group-hover:bottom-24 group-hover:opacity-100 transition-all duration-700">
          <strong
            class="text-lg text-center text-black block mb-1 leading-tight">
            Gestión de docentes e investigadores
          </strong>

          <div class="flex items-center justify-center w-full gap-4">
            <span
              class="h-px flex-1 max-w-28 bg-gradient-to-r from-transparent via-[#1d191d] to-transparent"></span>
            <span
              class="w-3 h-3 rotate-45 border border-[#1d191d] bg-white shadow-sm"></span>
            <span
              class="h-px flex-1 max-w-28 bg-gradient-to-l from-transparent via-[#1d191d] to-transparent"></span>
          </div>

          <p class="text-xs text-gray-800 mt-3">
            El sistema permite administrar de forma centralizada la
            información de los docentes e investigadores, incluyendo sus
            perfiles académicos, líneas de investigación y participación en
            proyectos. Esto facilita el seguimiento de su producción
            científica y fortalece la articulación entre el talento humano y
            los procesos investigativos de la institución.
          </p>
        </div>
      </div>

      <!-- CARD 2 -->
      <div class="relative overflow-hidden group">
        <img
          src="assets/img/productosacademicos.png"
          alt="Productos académicos"
          class="w-[330px] rounded-2xl" />

        <div
          class="absolute left-0 right-0 mx-auto w-[280px] bg-white p-6 rounded-xl shadow-lg bottom-[-9rem] opacity-0 group-hover:bottom-24 group-hover:opacity-100 transition-all duration-700">
          <strong
            class="text-lg text-center text-black block mb-1 leading-tight">
            Gestión de productos académicos
          </strong>

          <div class="flex items-center justify-center w-full gap-4">
            <span
              class="h-px flex-1 max-w-28 bg-gradient-to-r from-transparent via-[#1d191d] to-transparent"></span>
            <span
              class="w-3 h-3 rotate-45 border border-[#1d191d] bg-white shadow-sm"></span>
            <span
              class="h-px flex-1 max-w-28 bg-gradient-to-l from-transparent via-[#1d191d] to-transparent"></span>
          </div>

          <p class="text-xs text-gray-800 mt-3">
            El sistema permite registrar y organizar los productos derivados
            de los proyectos de investigación, como artículos, libros,
            software y otros resultados académicos. Cada producto se encuentra
            vinculado a su respectivo proyecto y tipo de clasificación,
            facilitando el control, la trazabilidad y el análisis de la
            producción científica de la institución.
          </p>
        </div>
      </div>

      <!-- CARD 3 -->
      <div class="relative overflow-hidden group">
        <img
          src="assets/img/areasConocimiento.png"
          alt="Áreas de conocimiento"
          class="w-[330px] rounded-2xl" />

        <div
          class="absolute left-0 right-0 mx-auto w-[280px] bg-white p-6 rounded-xl shadow-lg bottom-[-9rem] opacity-0 group-hover:bottom-24 group-hover:opacity-100 transition-all duration-700">
          <strong
            class="text-lg text-center text-black block mb-3 leading-tight">
            Integración con áreas de conocimiento y aplicación
          </strong>

          <div class="flex items-center justify-center w-full gap-4">
            <span
              class="h-px flex-1 max-w-28 bg-gradient-to-r from-transparent via-[#1d191d] to-transparent"></span>
            <span
              class="w-3 h-3 rotate-45 border border-[#1d191d] bg-white shadow-sm"></span>
            <span
              class="h-px flex-1 max-w-28 bg-gradient-to-l from-transparent via-[#1d191d] to-transparent"></span>
          </div>

          <p class="text-xs text-gray-800 mt-3">
            La plataforma permite relacionar los proyectos con áreas del
            conocimiento, sectores de aplicación y líneas de investigación,
            proporcionando una visión estructurada del impacto del
            conocimiento generado. Esto facilita la identificación de
            tendencias, la interdisciplinariedad y la conexión entre la
            academia y el entorno productivo.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= IMPACTO ================= -->
  <section
    id="impacto"
    data-nav-theme="dark"
    class="min-h-screen w-full bg-pattern-dark py-20 reveal flex flex-col justify-center items-center text-white">
    <!-- CONTENEDOR INTERNO -->
    <div class="content-shell px-6 w-full">
      <!-- TÍTULO -->
      <div class="text-center mb-16 max-w-2xl mx-auto">
        <h2 class="text-3xl font-bold mb-4">Impacto del conocimiento</h2>
        <p class="text-gray-400">
          Nuestra plataforma permite medir y visualizar el impacto real de la
          investigación en la sociedad, conectando el conocimiento con la
          innovación.
        </p>
      </div>

      <!-- MÉTRICAS -->
      <div class="grid md:grid-cols-3 gap-10 text-center w-full">
        <div class="impact-card p-6 rounded-2xl">
          <div
            class="impact-number text-5xl font-bold text-cyan-300"
            data-target="120"
            data-prefix="+">
            +0
          </div>
          <p class="text-gray-300 mt-3">Proyectos gestionados</p>
        </div>

        <div class="impact-card p-6 rounded-2xl">
          <div
            class="impact-number text-5xl font-bold text-cyan-300"
            data-target="300"
            data-prefix="+">
            +0
          </div>
          <p class="text-gray-300 mt-3">Investigadores activos</p>
        </div>

        <div class="impact-card p-6 rounded-2xl">
          <div
            class="impact-number text-5xl font-bold text-cyan-300"
            data-target="500"
            data-prefix="+">
            +0
          </div>
          <p class="text-gray-300 mt-3">Productos académicos</p>
        </div>
      </div>
    </div>
  </section>

  <footer id="contacto" class="footer-space reveal">
    <!-- Fondo de estrellas -->
    <div class="footer-stars" aria-hidden="true">
      <div id="stars"></div>
      <div id="stars2"></div>
      <div id="stars3"></div>
      <div class="footer-glow"></div>
    </div>

    <div class="footer-inner">
      <div class="footer-grid">
        <!-- IZQUIERDA -->
        <div class="footer-copy">
          <span class="footer-kicker">Mapa del conocimiento</span>
          <h6 class="footer-title">
            Una plataforma para conectar investigación, docentes y resultados.
          </h6>
          <p class="footer-text">
            Centraliza la información académica, visualiza el impacto de los proyectos
            y presenta la producción institucional con una experiencia sobria, moderna
            y visualmente limpia.
          </p>

          <div class="footer-badges">
            <div class="footer-badge">
              <span class="badge-label">Plataforma</span>
              <strong>Académica</strong>
            </div>
            <div class="footer-badge">
              <span class="badge-label">Gestión</span>
              <strong>Integral</strong>
            </div>
            <div class="footer-badge">
              <span class="badge-label">Enfoque</span>
              <strong>Investigación</strong>
            </div>
          </div>

          <div class="footer-actions">
            <a href="#home" class="footer-link-btn">Volver al inicio</a>
            <a href="#funcionalidades" class="footer-link-btn outline">Explorar</a>
          </div>
        </div>

        <!-- DERECHA: CARRUSEL HORIZONTAL -->
        <div class="footer-carousel-card">
          <div class="footer-carousel-head">
            <div>
              <span class="footer-kicker">Universidades</span>
              <h3 class="footer-carousel-title">Aliados académicos</h3>
            </div>

            <div class="footer-carousel-controls">
              <button id="carouselPrev" type="button" aria-label="Anterior">‹</button>
              <button id="carouselNext" type="button" aria-label="Siguiente">›</button>
            </div>
          </div>

          <div class="carousel-shell">
            <div id="carouselTrack" class="carousel-track">
              <div class="carousel-slide">
                <img src="assets/img/itm.png" alt="ITM" class="carousel-logo" />
                <img src="assets/img/pascual.png" alt="Pascual Bravo" class="carousel-logo" />
                <img src="assets/img/uda.png" alt="UDA" class="carousel-logo" />
                <img src="assets/img/uEnvigado.png" alt="Universidad 4" class="carousel-logo" />
              </div>

              <div class="carousel-slide">
                <img src="assets/img/EAFIT.png" alt="Universidad 5" class="carousel-logo" />
                <img src="assets/img/pcjic.png" alt="Universidad 1" class="carousel-logo" />
                <img src="assets/img/unaula.png" alt="Universidad 2" class="carousel-logo" />
                <img src="assets/img/ces.png" alt="Universidad 3" class="carousel-logo" />
              </div>

              <div class="carousel-slide">
                <img src="assets/img/udem.png" alt="ITM" class="carousel-logo" />
                <img src="assets/img/unisabaneta.png" alt="Pascual Bravo" class="carousel-logo" />
                <img src="assets/img/upb.png" alt="UDA" class="carousel-logo" />
                <img src="assets/img/udsb.png" alt="Universidad 5" class="carousel-logo" />
              </div>
            </div>
          </div>

          <div id="carouselDots" class="carousel-dots" aria-label="Navegación del carrusel"></div>
        </div>
      </div>

      <div class="footer-bottom">
        <p>© 2026 Mapa del conocimiento. Todos los derechos reservados.</p>
        <p>Damian David Tuberquia Rozo.</p>
      </div>
    </div>
  </footer>

  <!-- ================= SCRIPT ================= -->
  <script>
    const header = document.querySelector(".header");
    const navLinks = document.querySelectorAll(".nav-link");
    const sections = document.querySelectorAll("section[id]");

    // Reveal on scroll
    const revealObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add("visible");
          }
        });
      }, {
        threshold: 0.2
      },
    );

    document.querySelectorAll(".reveal").forEach((el) => {
      revealObserver.observe(el);
    });

    // Header theme by section
    const navObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;

          const theme = entry.target.getAttribute("data-nav-theme") || "dark";
          header.classList.remove("is-light", "is-dark");
          header.classList.add(theme === "light" ? "is-light" : "is-dark");

          navLinks.forEach((link) => {
            link.classList.toggle(
              "active",
              link.getAttribute("href") === "#" + entry.target.id,
            );
          });
        });
      }, {
        threshold: 0.3,
        rootMargin: "-20% 0px -50% 0px",
      },
    );

    sections.forEach((section) => navObserver.observe(section));

    window.addEventListener("scroll", () => {
      header.classList.toggle("header-scrolled", window.scrollY > 40);
    });

    // Impact numbers animation
    const impactSection = document.querySelector("#impacto");
    const impactNumbers = document.querySelectorAll(".impact-number");

    function animateCount(el, target, prefix = "") {
      const duration = 1800;
      const startTime = performance.now();

      function update(now) {
        const progress = Math.min((now - startTime) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        const value = Math.floor(eased * target);
        el.textContent = `${prefix}${value}`;

        if (progress < 1) {
          requestAnimationFrame(update);
        } else {
          el.textContent = `${prefix}${target}`;
        }
      }

      requestAnimationFrame(update);
    }

    const impactObserver = new IntersectionObserver(
      (entries, observer) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;

          impactNumbers.forEach((el) => {
            const target = parseInt(el.dataset.target || "0", 10);
            const prefix = el.dataset.prefix || "";
            animateCount(el, target, prefix);
          });

          observer.unobserve(entry.target);
        });
      }, {
        threshold: 0.4
      },
    );

    if (impactSection) {
      impactObserver.observe(impactSection);
    }

    // Carousel footer
    const track = document.getElementById("carouselTrack");
    const slides = Array.from(document.querySelectorAll(".carousel-slide"));
    const prevBtn = document.getElementById("carouselPrev");
    const nextBtn = document.getElementById("carouselNext");
    const dotsContainer = document.getElementById("carouselDots");

    let currentIndex = 0;
    let autoplay;

    function createDots() {
      dotsContainer.innerHTML = "";
      slides.forEach((_, index) => {
        const dot = document.createElement("button");
        dot.type = "button";
        dot.className = "carousel-dot";
        dot.setAttribute("aria-label", `Ir a la diapositiva ${index + 1}`);
        dot.addEventListener("click", () => goToSlide(index));
        dotsContainer.appendChild(dot);
      });
    }

    function updateCarousel() {
      track.style.transform = `translateX(-${currentIndex * 100}%)`;
      const dots = document.querySelectorAll(".carousel-dot");
      dots.forEach((dot, index) => {
        dot.classList.toggle("active", index === currentIndex);
      });
    }

    function goToSlide(index) {
      currentIndex = (index + slides.length) % slides.length;
      updateCarousel();
      resetAutoplay();
    }

    function nextSlide() {
      goToSlide(currentIndex + 1);
    }

    function prevSlide() {
      goToSlide(currentIndex - 1);
    }

    function startAutoplay() {
      autoplay = setInterval(nextSlide, 4000);
    }

    function resetAutoplay() {
      clearInterval(autoplay);
      startAutoplay();
    }

    prevBtn?.addEventListener("click", prevSlide);
    nextBtn?.addEventListener("click", nextSlide);

    const carouselWrapper = document.querySelector(".carousel-shell");
    carouselWrapper?.addEventListener("mouseenter", () =>
      clearInterval(autoplay),
    );
    carouselWrapper?.addEventListener("mouseleave", startAutoplay);

    createDots();
    updateCarousel();
    startAutoplay();
  </script>
</body>

</html>