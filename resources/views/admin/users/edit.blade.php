@extends('layouts.app')
@section('content')<h1>Editar usuario</h1><form class="panel" method="POST" action="{{ route('admin.users.update',$user) }}">@csrf @method('PUT')

<div class="form-grid"><div class="field"><label>Nombre</label><input name="name" maxlength="120" required value="{{ old('name',$user->name ?? '') }}"></div>
<div class="field"><label>Correo</label><input type="email" name="email" maxlength="150" required value="{{ old('email',$user->email ?? '') }}"></div>
<div class="field"><label>Rol</label><select name="role" required>@foreach(['admin','instructor','aprendiz'] as $r)<option value="{{ $r }}" @selected(old('role',$user->role ?? 'aprendiz')===$r)>{{ ucfirst($r) }}</option>@endforeach</select></div>
<div class="field"><label>Contraseña {{ isset($user) ? '(dejar vacía para conservar)' : '(opcional)' }}</label><input type="password" name="password" minlength="8"></div></div>
<div class="actions"><button class="btn primary">Guardar</button><a class="btn" href="{{ route('admin.users.index') }}">Cancelar</a></div></form>@endsection
