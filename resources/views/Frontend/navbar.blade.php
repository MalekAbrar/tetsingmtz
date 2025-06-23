<!-- Use just this -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <a class="navbar-brand" href="#home">
      <img src="{{ asset('images/mtz.jpeg') }}" alt="MTZInfotech Logo" class="logo" loading="lazy" />
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
      <ul class="navbar-nav gap-4">
        <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
        
        <li class="nav-item dropdown position-relative">
  <a class="nav-link dropdown-toggle" href="#" id="servicesDropdown" role="button">
    Services
  </a>

  <!-- Custom Styled Dropdown -->
  <ul class="dropdown-menu shadow rounded-3 animate__animated animate__fadeIn" href="#services" aria-labelledby="servicesDropdown"> 
    <li><a class="dropdown-item py-2" href="#"><i class="bi bi-code-slash me-2"></i> Web Development</a></li>
    <li><a class="dropdown-item py-2" href="#"><i class="bi bi-phone me-2"></i> App Development</a></li>
    <li><a class="dropdown-item py-2" href="#"><i class="bi bi-palette me-2"></i> UI/UX Design</a></li>
    <li><a class="dropdown-item py-2" href="#"><i class="bi bi-bar-chart-line me-2"></i> Digital Marketing</a></li>
  </ul>
</li>
        <li class="nav-item"><a class="nav-link" href="#portfolio">Portfolio</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact Us</a></li>
        <li class="nav-item"><a class="nav-link" href="#career">Career</a></li>
      </ul>
    </div>

    <div class="d-none d-lg-block ms-auto contact-info">
      <div><i class="bi bi-geo-alt-fill"></i> Nanpura, Surat</div>
      <div><i class="bi bi-telephone-fill"></i> +91 74057 29529</div>
    </div>
  </div>
</nav>

<style>
 /* Navbar */
    .navbar {
      position: fixed;
      top: 0;
      width: 100%;
      z-index: 1050;
      background-color: #0d3b66 !important;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.15);
      transition: background-color 0.3s ease-in-out;
      padding-left: 15px;
      padding-right: 15px;
    }
    .navbar .navbar-brand img.logo {
      height: 60px;
      border-radius: 12px;
      border: 2px solid #fff;
      box-shadow: 0 0 15px rgba(255 255 255 / 0.3);
      object-fit: contain;
      transition: transform 0.3s ease;
      filter: drop-shadow(0 0 0.15rem #0d6efd);
    }
    .navbar .navbar-brand img.logo:hover {
      transform: scale(1.1);
      filter: drop-shadow(0 0 0.3rem #0d6efd);
    }
    .navbar .nav-link {
      color: #f8f9fa !important;
      font-weight: 600;
      font-size: 1.05rem;
      transition: color 0.3s;
    }
    .navbar .nav-link:hover,
    .navbar .nav-link.active {
      color: #ffd166 !important;
      text-shadow: 0 0 10px #ffd166;
    }
    .navbar-light .navbar-toggler-icon {
      filter: invert(1);
    }
    .contact-info {
      color: #ffd166;
      font-size: 14px;
      text-align: right;
      user-select: none;
      font-weight: 600;
    }
    .contact-info i {
      margin-right: 6px;
      color: #ffd166;
      font-size: 18px;
      vertical-align: middle;
    }
</style>
 