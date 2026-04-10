<!DOCTYPE html>
<html lang="fr">

<head>
<meta charset="UTF-8">
<title>@yield('title','Task Manager')</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f4f6fb;
font-family:system-ui;
}

.navbar{
background:#1e293b;
}

.navbar-brand{
color:white;
font-weight:600;
}

.container-box{
background:white;
padding:30px;
border-radius:12px;
box-shadow:0 5px 20px rgba(0,0,0,0.05);
}

.btn-modern{
border-radius:10px;
}

</style>

</head>

<body>

<nav class="navbar navbar-dark mb-4">
<div class="container">

<span class="navbar-brand">
Task Manager
</span>

</div>
</nav>

<div class="container">

<div class="container-box">

@yield('content')

</div>

</div>

</body>

</html>
