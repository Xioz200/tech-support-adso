<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ config('app.name','TechSupport ADSO') }}</title><link rel="stylesheet" href="{{ asset('css/app.css') }}"></head>
<body>
<header class="topbar"><a class="brand" href="{{ route('ordenes-soporte.index') }}">TechSupport <span>ADSO</span></a>
<nav><a href="{{ route('ordenes-soporte.index') }}">Órdenes</a>
@can('manage-users')<a href="{{ route('admin.users.index') }}">Usuarios</a>@endcan
<a href="{{ route('profile.edit') }}">Mi perfil</a>
<form method="POST" action="{{ route('logout') }}">@csrf<button class="link-button">Cerrar sesión</button></form></nav>
<div class="user-tag">{{ auth()->user()->name }} · {{ auth()->user()->role }}</div></header>
<main class="container">
@if(session('success'))<div class="alert success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert error"><strong>Revisa los datos:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@yield('content')
</main>
<footer>TechSupport ADSO · Sistema académico de gestión de soporte</footer>
</body></html>
