@extends('layouts.app')
@section('content')<div class="page-head"><div><p class="eyebrow">REGISTRO</p><h1>Nueva orden</h1></div></div>
<form class="panel" method="POST" action="{{ route('ordenes-soporte.store') }}">@csrf @include('ordenes._form')<div class="actions"><button class="btn primary">Guardar orden</button><a class="btn" href="{{ route('ordenes-soporte.index') }}">Cancelar</a></div></form>@endsection
