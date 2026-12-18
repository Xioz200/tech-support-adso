@extends('layouts.app')
@section('content')<div class="page-head"><div><p class="eyebrow">ACTUALIZACIÓN</p><h1>Editar orden</h1></div></div>
<form class="panel" method="POST" action="{{ route('ordenes-soporte.update',$orden) }}">@csrf @method('PUT') @include('ordenes._form')<div class="actions"><button class="btn primary">Guardar cambios</button><a class="btn" href="{{ route('ordenes-soporte.show',$orden) }}">Cancelar</a></div></form>@endsection
