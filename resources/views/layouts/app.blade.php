<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab Automation</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

</head>
<!-- styling fro body -->

<body class="d-flex flex-column min-vh-100 " style="background-color: #197278;">

<!-- navbar styling -->
    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg  mb-4" style="background-color: #197278;">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}" style="color:white">Lab Automation</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">

                     <!-- for admin -->
                    @auth
                        @if(Auth::user()->role === 'admin')
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.products.index') }}" style="color: white;">Products</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.testings.index') }}" style="color: white;">Testings</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.users.index') }}" style="color: white;">Manage Users</a></li>
                            <li class="nav-item"><a  class="nav-link" href="{{ route('admin.admin.contacts') }}" style="color: white;">View Messages</a></li>
                          
                            <!-- for manager -->


                        @elseif(Auth::user()->role === 'manager')
                            <li class="nav-item"><a class="nav-link" href="{{ route('manager.products.index') }}" style="color: white;">Products</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('manager.testings.index') }}" style="color: white;">Testings</a></li>
                             <li class="nav-item"><a href="{{ route('contact.index') }}"  style="color: white;"  class="nav-link"></li>
                        Contact Us
                    </a>

                        <!-- for tester -->


                        @elseif(Auth::user()->role === 'tester')
                            <li class="nav-item"><a class="nav-link" href="{{ route('tester.testings.index') }}" style="color: white;">Testings</a></li>
                             <li class="nav-item"><a href="{{ route('contact.index') }}" style="color: white;"  class="nav-link"></li>
                        Contact Us
                    </a>

                        @endif
                    @endauth
                </ul>

                            

                          <!-- logout work -->
                <ul class="navbar-nav ms-auto">
                    @auth
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-link nav-link p-0 m-0" style="color: white;">Logout : {{ Auth::user()->name }}</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}" style="color:white" >Login</a></li>
                    @endauth
                </ul>

            </div>

        </div>

    </nav>


   


<!-- main content showing succes/error messages -->

    {{-- Main content --}}
    <main class="flex-fill">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @yield('content')
        </div>
    </main>

    

<br><br><br><br>
    {{-- Footer --}}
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

     
    <!-- Bootstrap JS (only once) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
