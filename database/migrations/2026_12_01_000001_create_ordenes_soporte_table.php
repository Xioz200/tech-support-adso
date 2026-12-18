<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('ordenes_soporte', function(Blueprint $table){
  $table->id();$table->string('titulo',120);$table->string('codigo_orden',40)->unique();$table->string('referencia_solicitud',120)->unique();
  $table->string('solicitante',120);$table->string('categoria',30);$table->string('prioridad',30);$table->string('estado',30);
  $table->string('descripcion',500);$table->date('fecha_cierre')->nullable();$table->timestamps();
 }); }
 public function down(): void { Schema::dropIfExists('ordenes_soporte'); }
};
