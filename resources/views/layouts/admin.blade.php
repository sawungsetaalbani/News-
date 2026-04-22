<!DOCTYPE html>
<html>

<head>

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f4f6f9;
font-family:Arial;
}

.sidebar{
width:240px;
height:100vh;
position:fixed;
background:#111827;
color:white;
padding-top:20px;
}

.sidebar h4{
text-align:center;
margin-bottom:30px;
font-weight:bold;
}

.sidebar a{
display:block;
color:#cbd5e1;
padding:12px 20px;
text-decoration:none;
transition:0.2s;
}

.sidebar a:hover{
background:#374151;
color:white;
padding-left:25px;
}

.active-menu{
background:#2563eb;
color:white !important;
}

.content{
margin-left:240px;
padding:30px;
}

.topbar{
background:white;
padding:15px;
border-radius:8px;
box-shadow:0 2px 6px rgba(0,0,0,0.05);
margin-bottom:20px;
}

</style>

</head>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@stack('scripts')
<body>

<div class="sidebar">

<h4>NEWS ADMIN</h4>

<a href="{{ route('dashboard') }}">
Dashboard
</a>

<a href="{{ route('news.index') }}">
📰 Posts
</a>

<a href="{{ route('categories.index') }}">
📁 Categories
</a>

<a href="{{ route('users.index') }}">
👤 Users
</a>

<a href="{{ route('profile') }}">
⚙ Profile
</a>

<form method="POST" action="{{ route('logout') }}" class="px-3 mt-3">

@csrf

<button class="btn btn-danger w-100">
Logout
</button>

</form>

</div>

<div class="content">

<div class="topbar">

<h5>@yield('title')</h5>

</div>

@if(session('success'))

<div class="alert alert-success">
{{ session('success') }}
</div>

@endif

@if(session('error'))

<div class="alert alert-danger">
{{ session('error') }}
</div>

@endif

@yield('content')

</div>

</body>

</html>