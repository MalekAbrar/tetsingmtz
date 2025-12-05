<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>MTZInfotech Admin Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet" />

  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      font-family: "Poppins", sans-serif;
      background: #f1f5f9;
      margin: 0;
    }

    a {
      text-decoration: none !important;
    }

    /* Sidebar */
    #sidebar {
      position: fixed;
      top: 0;
      left: 0;
      height: 100vh;
      width: 240px;
      background: #0f172a;
      color: #fff;
      display: flex;
      flex-direction: column;
      z-index: 1000;
      transition: all 0.3s ease;
    }

    #sidebar.collapsed {
      width: 70px;
    }

    #sidebar .logo {
      height: 60px;
      margin: 20px auto 10px;
      width: 160px;
      object-fit: contain;
      transition: all 0.3s;
    }

    #sidebar.collapsed .logo {
      width: 40px;
      margin: 20px auto;
    }

    #sidebar nav {
      flex-grow: 1;
      margin-top: 30px;
    }

    #sidebar nav a {
      display: flex;
      align-items: center;
      padding: 12px 20px;
      color: #cbd5e1;
      font-size: 15px;
      font-weight: 500;
      transition: background 0.3s, color 0.3s;
    }

    #sidebar nav a:hover,
    #sidebar nav a.active {
      background: #1e293b;
      color: #38bdf8;
    }

    #sidebar nav a .icon {
      margin-right: 16px;
      font-size: 18px;
    }

    #sidebar.collapsed nav a {
      justify-content: center;
      padding: 12px 0;
    }

    #sidebar.collapsed nav a .text {
      display: none;
    }

    /* Main content */
    #main-content {
      margin-left: 240px;
      padding: 20px;
      transition: margin-left 0.3s ease;
    }

    #sidebar.collapsed ~ #main-content {
      margin-left: 70px;
    }

    /* Top Navbar */
    nav.navbar-custom {
      background-color: #0f172a;
      color: white;
      padding: 10px 30px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    nav.navbar-custom .toggle-btn {
      background: none;
      border: none;
      color: white;
      font-size: 22px;
      cursor: pointer;
    }

    nav.navbar-custom .brand {
      font-size: 20px;
      font-weight: 600;
    }

    /* Responsive */
    @media (max-width: 768px) {
      #sidebar {
        left: -240px;
        position: fixed;
        transition: all 0.3s ease;
      }

      #sidebar.collapsed {
        left: 0;
        width: 240px;
      }

      #main-content {
        margin-left: 0 !important;
        padding: 80px 20px 20px;
      }
    }
  </style>
</head>
<body class="{{ $theme == 'dark' ? 'bg-dark text-white' : 'bg-white text-dark' }}">

  <!-- Sidebar -->
  <div id="sidebar">
    <img src="{{ asset('mtz.jpeg') }}" alt="MTZInfotech Logo" class="logo" />
    <nav>
      <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <span class="icon">🏠</span>
        <span class="text">Dashboard</span>
      </a>
    <a href="{{ route('about-sections.index') }}">
    <span class="icon">👥</span>
    <span class="text">Users</span>
</a>

      <a href="{{ route('admin.sliders.index') }}">
  <span class="icon">🖼️</span>
  <span class="text">Sliders</span>
</a>

<a href="{{ route('admin.theme.index') }}" class="theme-toggle">
  <span class="icon">🌓</span>
  <span class="text">Theme Settings</span>
</a>

 <a href="{{route('admin.contact') }}">
        <span class="icon">✉️</span>
        <span class="text">Messages</span>
      </a>

      <a href="{{ route('admin.career.index') }}">
    <span class="icon">💼</span>
    <span class="text">Career</span>
</a>

       <a href="{{ route('admin.projects.index') }}">
        <span class="icon">📁</span>
        <span class="text">Projects</span>
      </a>
      <a href="{{ route('testimonials.index') }}">
    <span class="icon">📝</span>
    <span class="text">Testimonials</span>
</a>
     
      <a href="{{ route('admin.footer.edit') }}">
        <span class="icon">⚙️</span>
        <span class="text">Settings</span>
      </a>
    </nav>
  </div>

  <!-- Main Content -->
  <div id="main-content">
    <nav class="navbar-custom">
      <button class="toggle-btn" id="toggleSidebar">☰</button>
      <span class="brand">MTZInfotech Admin Panel</span>
    </nav>
    <div class="content mt-4">
      @yield('content')
    </div>
  </div>

  <script>
    const sidebar = document.getElementById("sidebar");
    const toggleBtn = document.getElementById("toggleSidebar");

    toggleBtn.addEventListener("click", () => {
      sidebar.classList.toggle("collapsed");
    });
  </script>
</body>
</html>
