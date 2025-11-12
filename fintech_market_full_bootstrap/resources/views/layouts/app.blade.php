<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Aplikasi Fintech Sekolah')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .navbar-brand {
            font-weight: bold;
        }
        .btn-search {
            background: none;
            border: none;
            color: white;
            cursor: pointer;
        }
        .btn-search:hover {
            color: #d1d1d1;
        }
        .containercontent {
            background-color: #ffffff;
            margin-top: 10vh;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        footer {
            background-color: #0d6efd;
            color: #ffffff;
            padding: 15px 0;
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
  <div class="container">
    <a class="navbar-brand me-4" href="/">Fintech Sekolah</a>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="/">Beranda</a></li>
        @if(auth()->check())
          <li class="nav-item">
            @php
              $dashboard = match(auth()->user()->role) {
                'administrator' => '/admin/dashboard',
                'toko' => '/toko/dashboard',
                'siswa' => '/siswa/dashboard',
                'bankmini' => '/bankmini/dashboard',
                default => '/'
              };
            @endphp
            <a class="nav-link" href="{{ $dashboard }}">Dashboard</a>
          </li>
        @endif
      </ul>
      <form class="d-flex me-3" method="GET" action="/">
        <input class="form-control me-2" type="search" name="q" placeholder="Cari produk..." value="{{ request('q') }}">
        <button class="btn-search" type="submit">
          <i class="bi bi-search"></i>
        </button>
      </form>
      <ul class="navbar-nav">
        @if(auth()->check())
          <li class="nav-item">
            <form action="/logout" method="POST" class="d-inline">
              @csrf
              <button type="submit" class="nav-link btn btn-link" style="color:inherit;text-decoration:none;">Logout</button>
            </form>
          </li>
        @else
          <li class="nav-item"><a class="nav-link" href="/login">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="/register">Register</a></li>
        @endif
      </ul>
    </div>
  </div>
</nav>
<div class="container containercontent mb-5">
    @if(request()->path() !== '/')
      <button class="btn btn-secondary mb-3" onclick="history.back()">&larr; Kembali</button>
    @endif
    @yield('content')
</div>
<footer>
    <div class="container">
        <p>&copy; {{ date('Y') }} Fintech Sekolah. All rights reserved.</p>
    </div>
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.js"></script>
</body>
</html>
