<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lab Automation - Welcome</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #197278, #10575a);
      color: #fff;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .navbar-glass {
      background: rgba(255,255,255,0.1);
      backdrop-filter: blur(20px);
      border-bottom: 1px solid rgba(255,255,255,0.3);
    }

    .navbar-brand {
      font-weight: bold;
      font-size: 1.5rem;
      color: #fff;
    }

    .btn-login {
      background-color: #fff;
      color: #197278;
      font-weight: 500;
      transition: 0.3s;
    }

    .btn-login:hover {
      background-color: #f0f0f0;
      color: #10575a;
    }

    .hero-section {
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      padding: 80px 20px;
    }

    .hero-section h1 {
      font-size: 3rem;
      font-weight: 700;
      color: #fff;
    }

    .hero-section p {
      font-size: 1.2rem;
      max-width: 600px;
      margin-bottom: 30px;
    }

    /* Cards */
    .card-glass {
      background: rgba(255,255,255,0.1);
      backdrop-filter: blur(12px);
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.3);
      transition: transform 0.3s, box-shadow 0.3s;
      color: #fff;
    }

    .card-glass:hover {
      transform: translateY(-8px);
      box-shadow: 0 15px 35px rgba(0,0,0,0.4);
    }

    footer {
      background: rgba(25,114,121,0.9);
      backdrop-filter: blur(10px);
      padding: 40px 0;
      font-size: 0.9rem;
    }

    footer a {
      color: #fff;
      text-decoration: none;
    }

    footer a:hover {
      text-decoration: underline;
    }

    ul {
      padding-left: 20px;
    }

  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-glass px-4">
  <a class="navbar-brand" href="#">Lab Automation</a>
  <div class="ms-auto">
    @if(Route::has('login'))
      @auth
        <a href="{{ url('/dashboard') }}" class="btn btn-login">Dashboard</a>
      @else
        <a href="{{ route('login') }}" class="btn btn-login">Log In</a>
      @endauth
    @endif
  </div>
</nav>

<br><br>


<!-- Hero Section -->
<div class="hero-section">
  <h1>Welcome to Lab Automation</h1>
  <p>Streamline your testing workflow, track products efficiently, and enhance productivity with our modular lab automation system.</p>
  @if(Route::has('login'))
    <div>
      @auth
        <a href="{{ url('/dashboard') }}" class="btn btn-lg btn-login">Dashboard</a>
      @else
        <a href="{{ route('login') }}" class="btn btn-lg btn-login">Log In</a>
      @endauth
    </div>
  @endif
</div>


<br><br>
<!-- Cards Section -->
<div class="container mb-5 mt-5">
  <div class="row g-4">

    <div class="col-md-4">
      <div class="card card-glass p-4">
        <h5><i class="bi bi-speedometer2"></i> Overview</h5>
        <p>Modular system to manage products & tests. Access by <strong>Product ID</strong> or <strong>Testing ID</strong>. Unique 12-digit Testing ID generated automatically.</p>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card card-glass p-4">
        <h5><i class="bi bi-list-check"></i> Features</h5>
        <ul>
          <li>Record products & tests</li>
          <li>Advanced search</li>
          <li>Detailed remarks & status</li>
          <li>Tester information</li>
        </ul>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card card-glass p-4">
        <h5><i class="bi bi-cash-stack"></i> Financial & Functional</h5>
        <ul>
          <li>Failed products → re-making</li>
          <li>Passed products → CPRI approval</li>
          <li>Capture testing details & results</li>
          <li>Easy access via search</li>
        </ul>
      </div>
    </div>

  </div>
</div>

<br><br><br><br>

<!-- Footer -->
<footer style="background: linear-gradient(135deg, rgba(25,114,121,0.9), rgba(25,114,121,0.8)); backdrop-filter: blur(15px); color: #fff; padding: 60px 0; border-top: 1px solid rgba(255,255,255,0.2); ">
  <div class="container">

    <div class="row text-center text-md-left">

      <!-- About / Company Info -->
      <div class="col-md-4 mb-4">
        <h5 class="fw-bold mb-3">About Lab Automation</h5>
        <p>We provide precision lab automation solutions for over 10 years, streamlining workflows, tracking products efficiently, and improving productivity across industries.</p>
        <p>Email: info@labautomation.com<br>Phone: +92 300 1234567</p>
      </div>

      <!-- Services / Specialties -->
      <div class="col-md-4 mb-4">
        <h5 class="fw-bold mb-3">Our Services</h5>
        <ul class="list-unstyled" style="line-height: 1.8;">
          <li><i class="bi bi-check2-circle me-2"></i>Lab Testing Automation</li>
          <li><i class="bi bi-check2-circle me-2"></i>Product Tracking & Management</li>
          <li><i class="bi bi-check2-circle me-2"></i>Advanced Reporting & Analysis</li>
        </ul>
      </div>

      <!-- Working Hours + Social -->
      <div class="col-md-4 mb-4">
        <h5 class="fw-bold mb-3">Working Hours</h5>
        <p>Mon – Fri: 9:00 AM – 6:00 PM<br>Sat: 9:00 AM – 1:00 PM<br>Sun: Closed</p>
        <p style="font-style: italic; margin-top:10px;">“Providing precision lab automation solutions for over 10 years.”</p>

      </div>

    </div>

    <hr style="background-color: rgba(255,255,255,0.3); margin: 40px 0;">

    <div class="text-center pt-3" style="font-size: 0.9rem;">&copy; {{ date('Y') }} Lab Automation Co. All Rights Reserved.</div>

  </div>
</footer>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
