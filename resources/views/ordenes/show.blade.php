@extends('layouts.app')
@section('content')
<div class="page-head"><div><p class="eyebrow">{{ $orden->codigo_orden }}</p><h1>{{ $orden->titulo }}</h1><p class="muted">Referencia: {{ $orden->referencia_solicitud }}</p></div>
<div class="actions">@can('update',$orden)<a class="btn primary" href="{{ route('ordenes-soporte.edit',$orden) }}">Editar</a>@endcan
@can('delete',$orden)<form method="POST" action="{{ route('ordenes-soporte.destroy',$orden) }}" onsubmit="return confirm('¿Eliminar esta orden?')">@csrf @method('DELETE')<button class="btn danger">Eliminar</button></form>@endcan</div></div>
<div class="detail-grid"><div class="panel"><span class="eyebrow">SOLICITANTE</span><h3>{{ $orden->solicitante }}</h3><p>{{ $orden->categoria }} · Prioridad {{ $orden->prioridad }}</p></div><div class="panel"><span class="eyebrow">ESTADO</span><h2>{{ $orden->estado }}</h2><p>Creada: {{ $orden->created_at->format('d/m/Y H:i') }}</p></div><div class="panel full"><span class="eyebrow">DESCRIPCIÓN</span><p>{{ $orden->descripcion }}</p><p>Fecha de cierre: {{ $orden->fecha_cierre?->format('d/m/Y') ?? 'Sin cerrar' }}</p></div></div>
<a href="{{ route('ordenes-soporte.index') }}">← Volver al listado</a>
@endsection
