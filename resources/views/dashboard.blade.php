@extends('layouts.app')

@section('content')
<div class="container py-5">
   
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body text-center py-4">
                    <i class="bi bi-person-check fs-1 text-white mb-3"></i>
                    <h5 class="fw-semibold text-white mb-2">You're Logged In!</h5>
                    <p class="text-white mb-0">Manage your dashboard and monitor all activities here.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<style>

     body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #197278, #10575a);
      color: #fff;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

     /* Glass Navbar */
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

    .card{
     background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    transition:transform 1.5s ease;
    }
    .card:hover{
     background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    transform: scale(1.1);
    }
</style>
@endsection
