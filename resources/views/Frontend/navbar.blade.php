<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<nav class="navbar navbar-expand-lg fixed-top shadow" id="pro-navbar">
  <div class="container-fluid px-3 px-md-5">
    <a class="navbar-brand me-4" href="#home">
      <img src="{{ asset('images/mtz.jpeg') }}" alt="MTZInfotech Logo" class="logo" loading="lazy" />
    </a>

    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
      <ul class="navbar-nav gap-3 gap-lg-5 py-2 py-lg-0">
        <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#about">About</a></li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#services" id="servicesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Services
          </a>
          <ul class="dropdown-menu border-0 shadow-sm rounded-3 mt-2" aria-labelledby="servicesDropdown"> 
            <li><a class="dropdown-item py-2" href="#"><i class="bi bi-code-slash me-2 text-primary-gold"></i> Web Development</a></li>
            <li><a class="dropdown-item py-2" href="#"><i class="bi bi-phone me-2 text-primary-gold"></i> App Development</a></li>
            <li><a class="dropdown-item py-2" href="#"><i class="bi bi-palette me-2 text-primary-gold"></i> UI/UX Design</a></li>
            <li><a class="dropdown-item py-2" href="#"><i class="bi bi-bar-chart-line me-2 text-primary-gold"></i> Digital Marketing</a></li>
          </ul>
        </li>

        <li class="nav-item"><a class="nav-link" href="#portfolio">Portfolio</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact Us</a></li>
        <li class="nav-item"><a class="nav-link" href="#career">Career</a></li>
      </ul>
    </div>

    <div class="d-none d-lg-block ms-auto">
      <a href="tel:+917405729529" class="btn btn-sm contact-btn">
        <i class="bi bi-telephone-fill me-2"></i> +91 74057 29529
      </a>
    </div>
  </div>
</nav>

<style>
  /* Color Variables for easy theme change */
  :root {
    --navbar-bg: #171717; /* Deep Black/Dark Grey */
    --primary-text: #F8F8F8; /* Off-White for clarity */
    --primary-gold: #FFC300; /* Professional Golden Yellow Highlight */
    --secondary-bg: #212121; /* Slightly lighter for dropdown/hover */
  }

  /* Navbar Base */
  #pro-navbar {
    background-color: var(--navbar-bg) !important;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4) !important;
    transition: all 0.3s ease-in-out;
    border-bottom: 2px solid var(--primary-gold); /* Subtle premium border */
  }

  /* Logo */
  #pro-navbar .navbar-brand img.logo {
    height: 50px; 
    border-radius: 6px;
    border: 1px solid var(--primary-gold);
    box-shadow: 0 0 8px rgba(255, 195, 0, 0.4);
    object-fit: contain;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }
  #pro-navbar .navbar-brand img.logo:hover {
    transform: scale(1.03);
    box-shadow: 0 0 15px rgba(255, 195, 0, 0.6);
  }

  /* Navigation Links */
  #pro-navbar .nav-link {
    color: var(--primary-text) !important;
    font-weight: 500;
    font-size: 1rem;
    position: relative; 
    transition: color 0.3s ease;
    padding-bottom: 8px; 
  }

  /* Hover & Active Effect (Animated Bottom Border) */
  #pro-navbar .nav-link::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    width: 0;
    height: 2px;
    background-color: var(--primary-gold);
    transition: width 0.3s ease-in-out, left 0.3s ease-in-out;
  }

  #pro-navbar .nav-link:hover,
  #pro-navbar .nav-link.active {
    color: var(--primary-gold) !important;
  }
  
  #pro-navbar .nav-link:hover::after,
  #pro-navbar .nav-link.active::after {
    width: 100%; 
    left: 0; 
  }

  /* Toggler Icon for Mobile */
  .navbar-toggler-icon {
    filter: invert(1);
  }

  /* Dropdown Menu Styling */
  .dropdown-menu {
    background-color: var(--secondary-bg);
    border: 1px solid rgba(255, 195, 0, 0.1);
  }
  .dropdown-menu .dropdown-item {
    color: var(--primary-text);
    background-color: transparent;
    transition: background-color 0.2s, color 0.2s;
  }
  .dropdown-menu .dropdown-item:hover {
    background-color: var(--navbar-bg); /* Darker on hover */
    color: var(--primary-gold);
  }

  /* Contact Button (CTA) */
  .contact-btn {
    background-color: var(--primary-gold) !important;
    color: var(--navbar-bg) !important;
    font-weight: 600;
    border: none;
    padding: 8px 18px;
    border-radius: 4px;
    transition: background-color 0.2s, transform 0.2s, box-shadow 0.2s;
  }
  .contact-btn:hover {
    background-color: #e6b200 !important; /* Slightly darker gold on hover */
    transform: translateY(-2px); /* Subtle lift effect */
    box-shadow: 0 4px 8px rgba(255, 195, 0, 0.5);
  }
</style>