<div class="form-grid">
<div class="field"><label>Título</label><input name="titulo" maxlength="120" required value="{{ old('titulo',$orden->titulo ?? '') }}"></div>
<div class="field"><label>Código de orden</label><input name="codigo_orden" maxlength="40" required value="{{ old('codigo_orden',$orden->codigo_orden ?? '') }}"></div>
<div class="field"><label>Referencia de solicitud</label><input name="referencia_solicitud" maxlength="120" required value="{{ old('referencia_solicitud',$orden->referencia_solicitud ?? '') }}"></div>
<div class="field"><label>Solicitante</label><input name="solicitante" maxlength="120" required value="{{ old('solicitante',$orden->solicitante ?? '') }}"></div>
<div class="field"><label>Categoría</label><select name="categoria" required>@foreach(App\Models\OrdenSoporte::CATEGORIAS as $v)<option @selected(old('categoria',$orden->categoria ?? '')===$v)>{{ $v }}</option>@endforeach</select></div>
<div class="field"><label>Prioridad</label><select name="prioridad" required>@foreach(App\Models\OrdenSoporte::PRIORIDADES as $v)<option @selected(old('prioridad',$orden->prioridad ?? '')===$v)>{{ $v }}</option>@endforeach</select></div>
<div class="field"><label>Estado</label><select name="estado" required>@foreach(App\Models\OrdenSoporte::ESTADOS as $v)<option @selected(old('estado',$orden->estado ?? 'Abierta')===$v)>{{ $v }}</option>@endforeach</select></div>
<div class="field"><label>Fecha de cierre</label><input type="date" name="fecha_cierre" value="{{ old('fecha_cierre',isset($orden) && $orden->fecha_cierre ? $orden->fecha_cierre->format('Y-m-d') : '') }}"></div>
<div class="field full"><label>Descripción</label><textarea name="descripcion" maxlength="500" required rows="4">{{ old('descripcion',$orden->descripcion ?? '') }}</textarea></div>
</div>
