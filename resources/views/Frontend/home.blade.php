<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>MTZInfotech</title>
   <link rel="icon" href="mtz.jpeg" type="images/jpeg" />

<!-- <link rel="stylesheet" href="CSS/home.css"> -->
<link rel="stylesheet" href="{{ asset('style.css') }}">
<script src="https://cdn.tailwindcss.com"></script>
<!-- 
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> -->

  <!-- SEO Meta -->
  <meta name="description" content="MTZInfotech - Trusted IT partner offering software development, digital marketing, SEO, and cloud solutions." />
  <meta name="keywords" content="IT services, software development, digital marketing, SEO, cloud solutions, MTZInfotech" />
  <meta name="author" content="MTZInfotech" />
  <meta property="og:title" content="MTZInfotech - Trusted IT Partner" />
  <meta property="og:description" content="Empowering your business with custom IT solutions." />
  <meta property="og:image" content="{{ asset('images/mtz.jpeg') }}" />
  <meta property="og:url" content="https://yourwebsite.com" />

  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Favicon -->
  <link rel="icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon" />

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

  <!-- Google Fonts: Professional -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />

 
</head>
<body class="{{ $theme == 'dark' ? 'bg-dark text-white' : 'bg-white text-dark' }}">


  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>AOS.init();</script>

<!-- navbar -->
<!-- Navbar -->
@php
    $navLinks = \App\Models\NavigationLink::whereNull('parent_id')->with('children')->orderBy('order')->get();
@endphp

<nav class="custom-navbar">
  <div class="container">
    <a class="brand" href="/">
      <img src="{{ asset('images/mtz.jpeg') }}" alt="MTZInfotech Logo" class="logo" />
    </a>

    <button class="menu-toggle" id="menuToggle">&#9776;</button>

    <div class="middle-wrapper">
      <div class="nav-links" id="navLinks">
        <ul>
          @foreach($navLinks as $link)
            @if($link->children->count())
              <li class="dropdown">
                <a href="#" class="dropbtn">{{ $link->label }}</a>
                <div class="dropdown-content">
                  @foreach($link->children as $child)
                    <a href="{{ $child->url }}">{{ $child->label }}</a>
                  @endforeach
                </div>
              </li>
            @else
              <li><a href="{{ $link->url }}">{{ $link->label }}</a></li>
            @endif
          @endforeach
        </ul>
      </div>
    </div>

    <div class="contact-info desktop-only">
      <div><span class="icon">📍</span> Nanpura, Surat</div>
      <div><span class="icon">📞</span> +91 74057 29529</div>
    </div>
  </div>
</nav>



<!-- Carousel - Full width -->
@php
  $slides = \App\Models\Slider::all();
@endphp

<div id="mainCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000" style="height: 100vh; overflow: hidden;">

  {{-- 1. Indicators --}}
  <div class="carousel-indicators">
    @foreach($slides as $i => $slide)
      <button
        type="button"
        data-bs-target="#mainCarousel"
        data-bs-slide-to="{{ $i }}"
        class="@if($i === 0) active @endif"
        @if($i === 0) aria-current="true" @endif
        aria-label="Slide {{ $i + 1 }}">
      </button>
    @endforeach
  </div>

  {{-- 2. Slides --}}
  <div class="carousel-inner">
    @foreach($slides as $i => $slide)
      <div class="carousel-item @if($i === 0) active @endif" style="
          background: url('{{ asset('storage/' . $slide->image) }}') center center / cover no-repeat;
          height: 100vh;
          position: relative;">
        
        {{-- Overlay --}}
        <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(0,0,0,0.5); z-index: 1;"></div>

        {{-- Caption --}}
        <div class="carousel-caption d-flex flex-column justify-content-center align-items-center text-center h-100" style="z-index: 2;">
          <h1 class="display-4 fw-bold text-white" data-aos="fade-down">{{ $slide->title }}</h1>
          <p class="lead text-white mb-4" data-aos="fade-up">{{ $slide->subtitle }}</p>
          <a href="#contact" class="btn btn-lg btn-primary shadow-sm" data-aos="zoom-in">Contact Us</a>
        </div>
      </div>
    @endforeach
  </div>

  {{-- 3. Controls --}}
  <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>


<!-- About Section -->
<!-- <section class="py-16"> -->
  <section id="about" class="py-20 bg-gradient-to-r from-blue-50 to-indigo-100">
  <div class="w-full px-6">
    <h2 class="text-5xl font-bold mb-6 text-gray-900 text-center" data-aos="fade-up">
      Who We Are
    </h2>
    <p class="text-lg text-gray-700 text-center max-w-4xl mx-auto" data-aos="fade-up" data-aos-delay="100">
      MTZInfotech is a dynamic and innovative IT company delivering top-notch digital solutions globally.
      We specialize in web development, mobile apps, AI-powered systems, and digital marketing. Our mission
      is to help businesses grow through the power of cutting-edge technology.
    </p>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10 mt-16 px-4 lg:px-16">
      
      <!-- Card 1 -->
      <div class="bg-white p-10 rounded-3xl shadow-lg hover:shadow-xl transition-all border-t-4 border-blue-500" data-aos="fade-up" data-aos-delay="200">
        <div class="text-5xl font-extrabold text-blue-600 mb-3">10+ Years</div>
        <h3 class="text-2xl font-semibold text-gray-800 mb-2">Experience</h3>
        <p class="text-gray-600">Serving startups & enterprises with scalable tech solutions across industries.</p>
      </div>

      <!-- Card 2 -->
      <div class="bg-white p-10 rounded-3xl shadow-lg hover:shadow-xl transition-all border-t-4 border-green-500" data-aos="fade-up" data-aos-delay="300">
        <div class="text-5xl font-extrabold text-green-600 mb-3">100+</div>
        <h3 class="text-2xl font-semibold text-gray-800 mb-2">Projects Delivered</h3>
        <p class="text-gray-600">High-performing digital solutions trusted by businesses worldwide.</p>
      </div>

      <!-- Card 3 -->
      <div class="bg-white p-10 rounded-3xl shadow-lg hover:shadow-xl transition-all border-t-4 border-purple-500" data-aos="fade-up" data-aos-delay="400">
        <div class="text-5xl font-extrabold text-purple-600 mb-3">24/7</div>
        <h3 class="text-2xl font-semibold text-gray-800 mb-2">Support</h3>
        <p class="text-gray-600">Always-on tech support ensuring uninterrupted operations and client trust.</p>
      </div>

    </div>
  </div>
</section>



  <!-- Company Info -->
<!-- Include AOS CSS and JS in your main layout (only once) -->
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>AOS.init();</script>

@php
$stats = \App\Models\PerformanceStat::all();
@endphp
<section class="bg-gray-100 py-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h2 class="text-4xl font-bold text-center text-gray-800 mb-12">🚀 Our Performance Stats</h2>
    <div class="overflow-hidden relative">
      <div id="carousel-track" class="flex space-x-6 animate-scroll">
        @foreach($stats as $stat)
        <div class="flex-shrink-0 w-64 bg-white p-6 rounded-2xl shadow-md hover:shadow-xl transition-all">
          <div class="text-5xl font-extrabold {{ $stat->color }}">{{ $stat->value }}</div>
          <p class="mt-3 text-gray-600 text-lg">{{ $stat->title }}</p>
        </div>
        @endforeach
      </div>
    </div>
  </div>
</section>


  <!-- Charts Section -->
<!-- <section class="bg-gray-100 py-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h2 class="text-4xl font-bold text-center text-gray-800 mb-12">🚀 Our Performance Stats</h2>

    <div class="overflow-hidden relative">
      <div id="carousel-track" class="flex space-x-6 animate-scroll">
        
        
        <div class="flex-shrink-0 w-64 bg-white p-6 rounded-2xl shadow-md hover:shadow-xl transition-all">
          <div class="text-5xl font-extrabold text-blue-600">100+</div>
          <p class="mt-3 text-gray-600 text-lg">Projects Delivered</p>
        </div>

      
        <div class="flex-shrink-0 w-64 bg-white p-6 rounded-2xl shadow-md hover:shadow-xl transition-all">
          <div class="text-5xl font-extrabold text-green-600">75%</div>
          <p class="mt-3 text-gray-600 text-lg">Yearly Growth</p>
        </div>

        <!-- Card 3 
        <div class="flex-shrink-0 w-64 bg-white p-6 rounded-2xl shadow-md hover:shadow-xl transition-all">
          <div class="text-5xl font-extrabold text-purple-600">90+</div>
          <p class="mt-3 text-gray-600 text-lg">Happy Clients</p>
        </div>

        <!-- Card 4 -
        <div class="flex-shrink-0 w-64 bg-white p-6 rounded-2xl shadow-md hover:shadow-xl transition-all">
          <div class="text-5xl font-extrabold text-yellow-600">$120K</div>
          <p class="mt-3 text-gray-600 text-lg">Annual Revenue</p>
        </div>

        <!-- Card 5 -
        <div class="flex-shrink-0 w-64 bg-white p-6 rounded-2xl shadow-md hover:shadow-xl transition-all">
          <div class="text-5xl font-extrabold text-red-600">15+</div>
          <p class="mt-3 text-gray-600 text-lg">Team Members</p>
        </div>

        <!-- Card 6 -
        <div class="flex-shrink-0 w-64 bg-white p-6 rounded-2xl shadow-md hover:shadow-xl transition-all">
          <div class="text-5xl font-extrabold text-pink-600">4.9★</div>
          <p class="mt-3 text-gray-600 text-lg">Client Rating</p>
        </div>

        
        <div class="flex-shrink-0 w-64 bg-white p-6 rounded-2xl shadow-md hover:shadow-xl transition-all">
          <div class="text-5xl font-extrabold text-indigo-600">30+</div>
          <p class="mt-3 text-gray-600 text-lg">Industries Served</p>
        </div>
      </div>

    </div>
  </div>
</section> -->
  <script>
    const config = (label, data, color) => ({
      type: 'bar',
      data: {
        labels: ['2019', '2020', '2021', '2022', '2023'],
        datasets: [{
          label: label,
          backgroundColor: color,
          data: data,
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { display: false },
        },
        scales: {
          y: {
            beginAtZero: true
          }
        }
      }
    });

    new Chart(document.getElementById('projectsChart'), config('Projects Delivered', [20, 35, 50, 70, 100], '#3B82F6'));
    new Chart(document.getElementById('growthChart'), config('Company Growth (%)', [15, 25, 35, 50, 75], '#10B981'));
    new Chart(document.getElementById('clientsChart'), config('Clients Served', [5, 15, 30, 60, 90], '#8B5CF6'));
    new Chart(document.getElementById('revenueChart'), config('Annual Revenue (k $)', [10, 25, 40, 70, 120], '#F59E0B'));
  </script>


<!-- Our Services -->
  <section id="services" class="py-5 bg-light">


  <!-- Bootstrap & Icons CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">


  <!-- NEW CODE -->
<section id="services" class="py-5 bg-light">
  <!-- Bootstrap & Icons CDN (Only include once in your layout) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    :root {
      --navbar-color: #0d3b66;
    }

    .service-card {
      position: relative;
      overflow: hidden;
      background: #fff;
      border-radius: 16px;
      padding: 30px 20px;
      height: 280px;
      transition: all 0.3s ease-in-out;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
      cursor: pointer;
    }

    .service-card i {
      color: var(--navbar-color);
      transition: transform 0.3s;
    }

    .service-card:hover i {
      transform: scale(1.2);
    }

    .hover-box {
      position: absolute;
      bottom: -100%;
      left: 0;
      width: 100%;
      background-color: var(--navbar-color);
      color: white;
      padding: 15px;
      font-size: 14px;
      line-height: 1.5;
      border-bottom-left-radius: 16px;
      border-bottom-right-radius: 16px;
      transition: bottom 0.4s ease;
    }

    .service-card:hover .hover-box {
      bottom: 0;
    }
  </style>

  <div class="container my-5">
   <h2 class="section-title text-center mb-4">Our Services</h2>
    <p class="text-center mb-5">Hover over each service to know more.</p>

    <div class="row text-center gy-4">
      @forelse($services as $service)
        <div class="col-md-3">
          <div class="service-card">
            <i class="{{ $service->icon }} fs-1 mb-2"></i>
            <h5 class="fw-bold">{{ $service->title }}</h5>
            <p class="text-muted">{{ $service->subtitle }}</p>
            <div class="hover-box">
              {{ $service->description }}
            </div>
          </div>
        </div>
      @empty
        <div class="col-12 text-center text-muted">No services found.</div>
      @endforelse
    </div>
  </div>
</section>




  <!-- Job Vacancies -->
  <!-- Include AOS CSS -->
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>AOS.init();</script>

<style>
  .career-card {
    border: 2px solid #0d3b66;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .career-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 25px rgba(13, 59, 102, 0.15);
  }

  .career-card img {
    height: 200px;
    object-fit: cover;
  }
</style>

<section class="py-5 bg-light" id="career">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold display-5" data-aos="fade-down">💼 Join Our Team</h2>
      <p class="text-muted lead" data-aos="fade-up" data-aos-delay="100">
        Explore exciting opportunities and grow with us. We’re hiring passionate and skilled professionals.
      </p>
    </div>

    <div class="row g-4">
      @foreach(App\Models\Career::latest()->get() as $job)
      <div class="col-sm-12 col-md-6 col-lg-4 d-flex" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 + 200 }}">
        <div class="card career-card w-100 rounded-4 d-flex flex-column h-100">
          <img src="{{ asset('storage/' . $job->image) }}"
               class="card-img-top rounded-top-4"
               alt="{{ $job->title }}">
          <div class="card-body d-flex flex-column flex-grow-1">
            <h5 class="fw-semibold mb-2">{{ $job->title }}</h5>
            <p class="text-muted small flex-grow-1">{{ Str::limit($job->description, 150) }}</p>
          </div>
          <div class="card-footer bg-white text-end border-top-0">
            <small class="text-secondary">🕒 Last updated {{ $job->last_updated }}</small>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>



<!-- AOS Animation Script -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init();
</script>

<!-- Trending CSS -->
<style>
  .glass-card {
    background: rgba(255, 255, 255, 0.85);
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    backdrop-filter: blur(10px);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    overflow: hidden;
  }

  .glass-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 16px 38px rgba(0, 0, 0, 0.15);
  }

  .job-img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-bottom: 1px solid #eee;
  }

  @media (max-width: 768px) {
    .job-img {
      height: 160px;
    }
  }
</style>

  </div>
</section>

<section id="why-choose" class="py-5 bg-white position-relative overflow-hidden">
  <div class="container">
      <h2 class="section-title text-center mb-4">Why Choose MTZInfotech</h2>
    <div class="row align-items-center">

      <!-- Left Text Block -->
      <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
        <!-- <h5 class="text-primary fw-bold">– WHY CHOOSE US –</h5> -->
        <h2 class="fw-bold display-6 text-dark mb-3">
          Custom IT Solutions for Your <span class="text-primary">Business</span>
        </h2>
        <p class="text-muted fs-6">
          MTZInfotech is your one-stop solution for all digital business needs.
          We help businesses improve ROI and generate more revenue by focusing on high-performance delivery. Our process is client-first and quality-driven.
        </p>
        <p class="text-muted fs-6 mb-0">
          Every project is executed with care, strategy, and dedication — that's why we’re trusted by startups and enterprises alike.
        </p>
      </div>

      <!-- Right Icon Cards -->
      <div class="col-lg-6 right-icon-cards">
        <div class="row g-3">

          <!-- Card 1 -->
<div class="col-sm-6" data-aos="zoom-in" data-aos-delay="100">
  <div class="p-4 text-white rounded-4 shadow-sm h-100" style="background-color: #0d3b66;">
    <div class="mb-2">
      <img src="{{ asset('images/high.png') }}" alt="High Quality">
    </div>
    <h5 class="fw-bold">High Quality</h5>
    <p class="mb-0 small">
      Our team is fully capable and prepared to deliver just what you need.
    </p>
  </div>
</div>

          <!-- Card 2 -->
          <div class="col-sm-6" data-aos="zoom-in" data-aos-delay="200">
            <div class="p-4 bg-white text-dark border rounded-4 shadow-sm h-100">
              <div class="mb-2">
                <img src="{{ asset('images/Support.png') }}" alt="Support">
              </div>
              <h5 class="fw-bold">Support</h5>
              <p class="mb-0 small">
                From day one, we provide a team of experienced developers and designers.
              </p>
            </div>
          </div>

          <!-- Card 3 -->
          <div class="col-sm-6" data-aos="zoom-in" data-aos-delay="300">
            <div class="p-4 bg-white text-dark border rounded-4 shadow-sm h-100">
              <div class="mb-2">
                <img src="{{ asset('images/reliability.png') }}" alt="Reliability">
              </div>
              <h5 class="fw-bold">Reliability</h5>
              <p class="mb-0 small">
                MTZInfotech has a huge number of satisfied clients around the globe.
              </p>
            </div>
          </div>

          <!-- Card 4 -->
        <div class="col-sm-6" data-aos="zoom-in" data-aos-delay="400">
  <div class="p-4 text-white rounded-4 shadow-sm h-100" style="background-color: #0d3b66;">
    <div class="mb-2">
      <img src="{{ asset('images/flexibility.jpg') }}" alt="Flexibility">
    </div>
    <h5 class="fw-bold">Flexibility</h5>
    <p class="mb-0 small">
      Customer feedback is incorporated at every step of the way.
    </p>
  </div>
</div>
</div>
  </div>
   </div>
  </div>
</section>

<!-- Portfolio Section -->
<!-- Swiper CSS -->
<h3 class="section-title text-center mb-4">Projects</h3>

@php
  $projects = \App\Models\Project::latest()->get();
@endphp

<!-- Swiper CSS -->
<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />

<style>
.project-card {
  position: relative;
  width: 100%;
  max-width: 280px;
  aspect-ratio: 1 / 1; /* ✅ perfect square */
  border: 2px solid #0d3b66;
  border-radius: 1rem;
  overflow: hidden;
  margin: auto;
  background-color: #fff;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  will-change: transform;
}

  .project-card:hover {
    transform: scale(1.03); /* smooth zoom instead of jump */
    box-shadow: 0 12px 30px rgba(13, 59, 102, 0.25);
  }

  .project-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }

  .project-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(3px);
    border-radius: inherit;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    color: white;
    padding: 1rem;
    text-align: center;
    opacity: 0;
    transition: opacity 0.4s ease;
    z-index: 2;
  }

  .project-card:hover .project-overlay {
    opacity: 1;
  }

  .project-overlay h5 {
    font-size: 1.2rem;
    font-weight: 600;
    margin-bottom: 0.4rem;
  }

  .project-overlay p {
    font-size: 0.9rem;
    line-height: 1.4;
    margin: 0;
  }

  .swiper-wrapper {
    overflow: visible !important;
  }

  .swiper-slide {
    overflow: visible !important;
    display: flex;
    justify-content: center;
    margin-top: 12px; /* prevent clipping from above */
  }

  .swiper-pagination {
    margin-top: 30px;
    position: relative;
  }

  .swiper-pagination-bullet {
    background-color: #0d3b66;
    opacity: 0.5;
  }

  .swiper-pagination-bullet-active {
    background-color: #0d3b66;
    opacity: 1;
  }

  .swiper-button-next,
  .swiper-button-prev {
    width: 32px;
    height: 32px;
    background-color: #0d3b66;
    border-radius: 50%;
    color: white;
    font-size: 16px;
    top: 45%;
    transition: background 0.3s ease;
  }

  .swiper-button-next::after,
  .swiper-button-prev::after {
    font-size: 16px;
  }

  .swiper-button-next:hover,
  .swiper-button-prev:hover {
    background-color: #092e4f;
  }

  @media (max-width: 576px) {
    .swiper-button-next,
    .swiper-button-prev {
      display: none;
    }
  }
</style>

<!-- Swiper Container -->
<div class="swiper portfolio-swiper px-2">
  <div class="swiper-wrapper">
    @foreach ($projects as $project)
      <div class="swiper-slide">
        <div class="project-card">
          <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}">
          <div class="project-overlay">
            <h5>{{ $project->title }}</h5>
            <p>{{ Str::limit($project->description, 90) }}</p>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  <!-- Pagination & Navigation -->
  <div class="swiper-pagination"></div>
  <div class="swiper-button-next"></div>
  <div class="swiper-button-prev"></div>
</div>

<!-- Swiper JS -->
<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
<script>
  new Swiper('.portfolio-swiper', {
    loop: true,
    spaceBetween: 24,
    pagination: {
      el: '.swiper-pagination',
      clickable: true,
    },
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },
    breakpoints: {
      0: { slidesPerView: 1 },
      576: { slidesPerView: 2 },
      768: { slidesPerView: 3 },
      1200: { slidesPerView: 4 }
    }
  });
</script>



<style>
  /* Previous & Next buttons – smaller and cleaner */
  .swiper-button-next,
  .swiper-button-prev {
    width: 32px;
    height: 32px;
    background-color: #0d3b66;
    border-radius: 50%;
    color: white;
    font-size: 16px;
    top: 40%;
    transition: background 0.3s ease;
  }

  .swiper-button-next::after,
  .swiper-button-prev::after {
    font-size: 16px;
  }

  .swiper-button-next:hover,
  .swiper-button-prev:hover {
    background-color: #092e4f;
  }

  /* Optional: hide on small screens */
  @media (max-width: 576px) {
    .swiper-button-next,
    .swiper-button-prev {
      display: none;
    }
  }
</style>


<!-- testimonial  -->
@php
  $testimonials = \App\Models\Testimonial::latest()->get();
@endphp

<section class="py-20 bg-gray-50 dark:bg-gray-900">
  <div class="max-w-7xl mx-auto px-4">
    <div class="text-center mb-12">
      <h2 class="text-4xl md:text-5xl font-extrabold text-gray-800 dark:text-white mb-4">
        What Our Clients Say
      </h2>
      <p class="text-gray-500 dark:text-gray-300 text-lg">We’re proud to have made an impact.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
      @foreach($testimonials as $testimonial)
        <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-lg hover:shadow-2xl transform hover:-translate-y-1 transition duration-300">
          <div class="flex flex-col justify-between h-full">
            <p class="text-gray-700 dark:text-gray-300 italic text-base mb-6 relative">
              <svg class="w-6 h-6 text-indigo-400 absolute -top-2 -left-2" fill="currentColor" viewBox="0 0 24 24">
                <path d="M7.17 6.17a4.5 4.5 0 00-4.17 4.83 4.5 4.5 0 004.83 4.17 4.5 4.5 0 004.17-4.83A4.5 4.5 0 007.17 6.17zm0 2a2.5 2.5 0 012.5 2.5 2.5 2.5 0 01-2.5 2.5 2.5 2.5 0 01-2.5-2.5 2.5 2.5 0 012.5-2.5zM16.83 6.17a4.5 4.5 0 00-4.17 4.83 4.5 4.5 0 004.83 4.17 4.5 4.5 0 004.17-4.83 4.5 4.5 0 00-4.83-4.17zm0 2a2.5 2.5 0 012.5 2.5 2.5 2.5 0 01-2.5 2.5 2.5 2.5 0 01-2.5-2.5 2.5 2.5 0 012.5-2.5z" />
              </svg>
              “{{ $testimonial->quote }}”
            </p>

            <div class="flex items-center mt-4">
              <img src="{{ asset('storage/' . $testimonial->image) }}"
                   alt="{{ $testimonial->name }}"
                   class="w-14 h-14 rounded-full border-4 border-indigo-500 object-cover">
              <div class="ml-4">
                <h4 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $testimonial->name }}</h4>
                <span class="text-sm text-gray-500 dark:text-gray-400">{{ $testimonial->position }}</span>
              </div>
            </div>

            <!-- Rating -->
            <div class="flex items-center mt-4">
              @for ($i = 1; $i <= 5; $i++)
                <svg class="w-5 h-5 {{ $i <= $testimonial->rating ? 'text-yellow-400' : 'text-gray-300 dark:text-gray-600' }}"
                     fill="currentColor" viewBox="0 0 20 20">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.065 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.065 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.176 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.065-3.292a1 1 0 00-.364-1.118L2.396 8.719c-.783-.57-.38-1.81.588-1.81h3.462a1 1 0 00.95-.69l1.065-3.292z"/>
                </svg>
              @endfor
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
@if(session('success'))
    <div style="color: green;">
        {{ session('success') }}
    </div>
@endif
<!-- Contact Section -->
<section id="contact" class="container-fluid py-5" data-aos="fade-up" data-aos-duration="1000">
  <div class="mx-auto" style="max-width: 1200px;">
    <h2 class="section-title text-center text-white fs-3 mb-2">Contact Us</h2>
    <p class="text-center text-light small mb-1">--- Feel Free To Contact Us ---</p>
    <p class="text-center text-light small mb-4">Reach out to discuss your project or request a quote.</p>

    <div class="row g-4">
      <!-- Left: Contact Form -->
      <div class="col-lg-6">
        <div class="bg-white rounded-4 shadow-sm p-4 h-100">
          <form action="{{ route('Frontend.contact') }}" method="POST" novalidate>
            @csrf
            <div class="mb-3">
              <label for="name" class="form-label small text-muted">Your Name</label>
              <input type="text" id="name" name="name" class="form-control form-control-sm" placeholder="John Doe" required>
            </div>

            <div class="mb-3">
              <label for="email" class="form-label small text-muted">Your Email</label>
              <input type="email" id="email" name="email" class="form-control form-control-sm" placeholder="you@example.com" required>
            </div>

            <div class="mb-3">
              <label for="message" class="form-label small text-muted">Message</label>
              <textarea id="message" name="message" rows="4" class="form-control form-control-sm" placeholder="Tell us how we can help..." required></textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-sm w-100">Send Message</button>
          </form>
        </div>
      </div>

      <!-- Right: IT Company Info -->
      <div class="col-lg-6">
        <div class="p-4 bg-dark text-white rounded-4 shadow-lg h-100 d-flex flex-column justify-content-center">
          <h4 class="mb-3">MTZInfotech - Your IT Partner</h4>
          <ul class="list-unstyled small mb-4">
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Web & App Development</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> UI/UX Design Services</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Branding & SEO Optimization</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Software & ERP Solutions</li>
            <li><i class="bi bi-check-circle-fill text-success me-2"></i> 24/7 Client Support</li>
          </ul>

          <div class="mb-3">
            <p class="mb-1"><strong>Email:</strong> support@mtzinfotech.com</p>
            <p class="mb-1"><strong>Phone:</strong> +91 98765 43210</p>
            <p class="mb-1"><strong>Address:</strong> Surat, Gujarat, India</p>
          </div>

          <a href="#contact" class="btn btn-outline-light btn-sm mt-auto align-self-start">
            Talk to Our Team
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
@php
    $footer = \App\Models\FooterSetting::first();
    $quickLinks = is_array($footer->quick_links ?? null) ? $footer->quick_links : [];
@endphp

<footer style="background-color: #0d3b66;" class="text-light pt-5 pb-4">
  <div class="container">
    <div class="row gy-4">

      <!-- Company Info -->
      <div class="col-lg-3 col-md-6">
        @if($footer?->company_logo)
          <img src="{{ asset('storage/' . $footer->company_logo) }}" alt="MTZInfotech Logo" style="height: 50px;">
        @endif
        <p class="mt-3 small">
          {{ $footer->company_info ?? 'Company information not available.' }}
        </p>
        <div class="mt-3">
          @if($footer?->facebook_link)
            <a href="{{ $footer->facebook_link }}" class="text-light me-3" target="_blank">
              <i class="bi bi-facebook fs-5"></i>
            </a>
          @endif
          @if($footer?->twitter_link)
            <a href="{{ $footer->twitter_link }}" class="text-light me-3" target="_blank">
              <i class="bi bi-twitter fs-5"></i>
            </a>
          @endif
          @if($footer?->instagram_link)
            <a href="{{ $footer->instagram_link }}" class="text-light me-3" target="_blank">
              <i class="bi bi-instagram fs-5"></i>
            </a>
          @endif
          @if($footer?->linkedin_link)
            <a href="{{ $footer->linkedin_link }}" class="text-light me-3" target="_blank">
              <i class="bi bi-linkedin fs-5"></i>
            </a>
          @endif
        </div>
      </div>

      <!-- Quick Links -->
      <div class="col-lg-2 col-md-6">
        <h5 class="fw-bold mb-3">Quick Links</h5>
        <ul class="list-unstyled small">
          @forelse($quickLinks as $label => $url)
            <li><a href="{{ $url }}" class="text-light text-decoration-none">{{ $label }}</a></li>
          @empty
            <li>No links available.</li>
          @endforelse
        </ul>
      </div>
      

      <!-- Subscribe Section -->
      <div class="col-lg-3 col-md-6 ms-lg-5 ms-md-4">
        <h5 class="fw-bold mb-3">Subscribe</h5>
        <form action="{{ route('newsletter.subscribe') }}" method="POST" class="d-flex flex-column">
          @csrf
          <input type="email" name="email" class="form-control form-control-sm mb-2" placeholder="Your Email" required>
          <button type="submit" class="btn btn-primary btn-sm">Subscribe</button>
        </form>
      </div>

      <!-- Map Embed -->
   <div class="col-lg-3 col-md-6">
    <h5 class="fw-bold mb-3">Our Location</h5>
    @if($footer?->map_embed)
        <div class="map-responsive">
            {!! $footer->map_embed !!}
        </div>
    @else
        <p class="small">Map not available.</p>
    @endif
</div>


    <style>
   .map-responsive {
    position: relative;
    width: 100%;
    height: 0;
    padding-bottom: 56.25%; /* 16:9 ratio */
    overflow: hidden;
    border-radius: 8px; /* Optional rounded corners */
}

.map-responsive iframe {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    border: 0;
}
    </style>

    </div>

    <hr class="bg-secondary mt-4">

    <div class="text-center small">
      &copy; {{ date('Y') }} MTZInfotech. All rights reserved.
    </div>
  </div>
</footer>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>