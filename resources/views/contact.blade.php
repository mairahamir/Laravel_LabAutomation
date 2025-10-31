@extends('layouts.app') 

@section('content')
<div class="container mt-5">
    <h2 class="mb-4 text-center" style="color:white; font-weight:600; letter-spacing:1px;">CONTACT US</h2>

    @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    @auth
    <form action="{{ route('contact.store') }}" method="POST" class="w-75 mx-auto contact-form p-4 rounded-4 shadow">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label text-white fw-semibold">Your Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter your name" required value="{{ old('name') }}">
            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label text-white fw-semibold">Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="Enter your email" required value="{{ old('email') }}">
            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label for="message" class="form-label text-white fw-semibold">Message</label>
            <textarea name="message" rows="5" class="form-control" placeholder="Write your message..." required>{{ old('message') }}</textarea>
            @error('message') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="text-center">
            <button type="submit" class="btn btn-submit px-5 py-2">Send Message</button>
        </div>
    </form>
    @else
    <p class="text-danger text-center mt-3">Please <a href="{{ route('login') }}" class="text-decoration-underline">login</a> to contact admin.</p>
    @endauth
</div>
<br><br>

<style>
/* Glassmorphism Contact Form */
.contact-form {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.contact-form .form-control {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.3);
    color: white;
    border-radius: 10px;
    padding: 10px 15px;
    transition: all 0.3s ease;
}

.contact-form .form-control:focus {
    background: rgba(255, 255, 255, 0.15);
    border-color: #197278;
    color: white;
    box-shadow: 0 0 10px rgba(25, 114, 120, 0.5);
}

.contact-form textarea.form-control {
    resize: none;
}

.contact-form input::placeholder,
.contact-form textarea::placeholder {
    color: rgba(255,255,255,0.7);
}

.btn-submit {
    background-color: #197278;
    color: white;
    font-weight: 600;
    border-radius: 50px;
    transition: all 0.3s ease;
}

.btn-submit:hover {
    background-color: white;
    color: #197278;
    box-shadow: 0 0 15px rgba(25,114,120,0.5);
}
</style>
@endsection
