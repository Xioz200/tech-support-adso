<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUpdateOrdenSoporteRequest;
use App\Models\OrdenSoporte;
use Illuminate\Http\Request;

class OrdenSoporteController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', OrdenSoporte::class);
        $ordenes = OrdenSoporte::query()
            ->when($request->filled('buscar'), fn($q) => $q->where(fn($s) => $s->where('titulo','like','%'.$request->buscar.'%')->orWhere('codigo_orden','like','%'.$request->buscar.'%')))
            ->latest()->paginate(10)->withQueryString();
        return view('ordenes.index', compact('ordenes'));
    }
    public function create() { $this->authorize('create', OrdenSoporte::class); return view('ordenes.create'); }
    public function store(StoreUpdateOrdenSoporteRequest $request)
    {
        $this->authorize('create', OrdenSoporte::class);
        $orden = OrdenSoporte::create($request->validated());
        return redirect()->route('ordenes-soporte.show',$orden)->with('success','Orden creada correctamente.');
    }
    public function show(OrdenSoporte $orden) { $this->authorize('view',$orden); return view('ordenes.show',compact('orden')); }
    public function edit(OrdenSoporte $orden) { $this->authorize('update',$orden); return view('ordenes.edit',compact('orden')); }
    public function update(StoreUpdateOrdenSoporteRequest $request, OrdenSoporte $orden)
    {
        $this->authorize('update',$orden);
        $orden->update($request->validated());
        return redirect()->route('ordenes-soporte.show',$orden)->with('success','Orden actualizada correctamente.');
    }
    public function destroy(OrdenSoporte $orden)
    {
        $this->authorize('delete',$orden);
        $orden->delete();
        return redirect()->route('ordenes-soporte.index')->with('success','Orden eliminada correctamente.');
    }
}
