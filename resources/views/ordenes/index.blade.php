@extends('layouts.app')
@section('content')
<div class="page-head"><div><p class="eyebrow">MESA DE SERVICIO</p><h1>Órdenes de soporte</h1><p class="muted">Consulta y seguimiento de solicitudes tecnológicas.</p></div>@can('create', App\Models\OrdenSoporte::class)<a class="btn primary" href="{{ route('ordenes-soporte.create') }}">+ Nueva orden</a>@endcan</div>
<form class="filters" method="GET"><input name="buscar" value="{{ request('buscar') }}" placeholder="Buscar por título o código"><button class="btn">Buscar</button><a href="{{ route('ordenes-soporte.index') }}">Limpiar</a></form>
<div class="table-wrap"><table><thead><tr><th>Código</th><th>Título</th><th>Solicitante</th><th>Categoría</th><th>Prioridad</th><th>Estado</th><th></th></tr></thead><tbody>
@forelse($ordenes as $orden)<tr><td class="code">{{ $orden->codigo_orden }}</td><td>{{ $orden->titulo }}</td><td>{{ $orden->solicitante }}</td><td>{{ $orden->categoria }}</td><td><span class="pill">{{ $orden->prioridad }}</span></td><td>{{ $orden->estado }}</td><td><a href="{{ route('ordenes-soporte.show',$orden) }}">Ver</a></td></tr>
@empty<tr><td colspan="7" class="empty">No se encontraron órdenes.</td></tr>@endforelse
</tbody></table></div>
<div class="pagination">{{ $ordenes->links() }}</div>
@endsection
