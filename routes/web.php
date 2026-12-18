<?php

use App\Http\Controllers\AnalisisController;
use App\Http\Controllers\AplicacionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CampoController;
use App\Http\Controllers\EncuestaPublicaController;
use App\Http\Controllers\EvidenciaController;
use App\Http\Controllers\GuiaController;
use App\Http\Controllers\InstrumentoController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\ParticipanteController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ValidacionController;
use Illuminate\Support\Facades\Route;

// ---------- Acceso ----------
Route::get('/login', [AuthController::class, 'formulario'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'ingresar'])->middleware('guest');
Route::post('/salir', [AuthController::class, 'salir'])->name('salir')->middleware('auth');

// ---------- Formulario público del encuestado ----------
Route::prefix('e/{token}')->middleware('throttle:30,1')->group(function () {
    Route::get('/', [EncuestaPublicaController::class, 'inicio'])->name('encuesta.inicio');
    Route::post('/consentimiento', [EncuestaPublicaController::class, 'consentir'])->name('encuesta.consentir');
    Route::get('/cuestionario', [EncuestaPublicaController::class, 'cuestionario'])->name('encuesta.cuestionario');
    Route::post('/cuestionario', [EncuestaPublicaController::class, 'guardar'])->name('encuesta.guardar');
    Route::get('/gracias', [EncuestaPublicaController::class, 'gracias'])->name('encuesta.gracias');
});

// ---------- Administración (lectura: todos los roles) ----------
Route::middleware(['auth', 'rol'])->group(function () {
    Route::get('/', [PanelController::class, 'index'])->name('panel');
    Route::get('/cuenta', [AuthController::class, 'cuenta'])->name('cuenta');
    Route::post('/cuenta', [AuthController::class, 'cambiarClave']);

    Route::get('/instrumento', [InstrumentoController::class, 'show'])->name('instrumento');
    Route::get('/instrumento/vista-previa', [InstrumentoController::class, 'vistaPrevia'])->name('instrumento.vista');
    Route::get('/validacion', [ValidacionController::class, 'index'])->name('validacion');
    Route::get('/validacion/jueces/{juez}', [ValidacionController::class, 'valoraciones'])->name('validacion.valoraciones');
    Route::get('/aplicaciones', [AplicacionController::class, 'index'])->name('aplicaciones');
    Route::get('/aplicaciones/{aplicacion}', [AplicacionController::class, 'show'])->name('aplicaciones.show');
    Route::get('/participantes', [ParticipanteController::class, 'index'])->name('participantes');
    Route::get('/participantes/{participante}', [ParticipanteController::class, 'show'])->name('participantes.show');
    Route::get('/dictamen', [\App\Http\Controllers\DictamenController::class, 'index'])->name('dictamen');
    Route::get('/dictamen/{dictamen}/archivo', [\App\Http\Controllers\DictamenController::class, 'archivo'])->name('dictamen.archivo');
    Route::get('/dictamen/paquete', [\App\Http\Controllers\DictamenController::class, 'paquete'])->name('dictamen.paquete');
    Route::get('/dictamen/documentos/{documento}', [\App\Http\Controllers\DictamenController::class, 'documento'])->name('dictamen.documento');
    Route::get('/dictamen/cargas/{carga}', [\App\Http\Controllers\DictamenController::class, 'verCarga'])->name('dictamen.carga.ver');
    Route::get('/dictamen/aviso/{aviso}/imprimir', [\App\Http\Controllers\DictamenController::class, 'avisoImprimir'])->name('dictamen.aviso.imprimir');
    Route::get('/participantes/{participante}/constancia', [ParticipanteController::class, 'constancia'])->name('participantes.constancia');
    Route::get('/aplicaciones/{aplicacion}/constancias', [AplicacionController::class, 'constancias'])->name('aplicaciones.constancias');
    Route::get('/analisis', [AnalisisController::class, 'index'])->name('analisis');
    Route::get('/guias', [GuiaController::class, 'index'])->name('guias');
    Route::get('/guias/{guia}', [GuiaController::class, 'show'])->name('guias.show');
    Route::get('/guias/{guia}/imprimir', [GuiaController::class, 'imprimir'])->name('guias.imprimir');
    Route::get('/campo', [CampoController::class, 'index'])->name('campo');
    Route::get('/campo/{registro}', [CampoController::class, 'show'])->name('campo.show');
    Route::get('/evidencias/{evidencia}', [EvidenciaController::class, 'ver'])->name('evidencias.ver');
});

// ---------- Edición (admin e investigador) ----------
Route::middleware(['auth', 'rol:admin,investigador'])->group(function () {
    Route::put('/instrumento', [InstrumentoController::class, 'actualizar'])->name('instrumento.actualizar');
    Route::post('/instrumento/secciones', [InstrumentoController::class, 'guardarSeccion'])->name('secciones.crear');
    Route::put('/instrumento/secciones/{seccion}', [InstrumentoController::class, 'guardarSeccion'])->name('secciones.actualizar');
    Route::delete('/instrumento/secciones/{seccion}', [InstrumentoController::class, 'eliminarSeccion'])->name('secciones.eliminar');
    Route::post('/instrumento/dimensiones', [InstrumentoController::class, 'guardarDimension'])->name('dimensiones.crear');
    Route::put('/instrumento/dimensiones/{dimension}', [InstrumentoController::class, 'guardarDimension'])->name('dimensiones.actualizar');
    Route::delete('/instrumento/dimensiones/{dimension}', [InstrumentoController::class, 'eliminarDimension'])->name('dimensiones.eliminar');
    Route::post('/instrumento/items', [InstrumentoController::class, 'guardarItem'])->name('items.crear');
    Route::put('/instrumento/items/{item}', [InstrumentoController::class, 'guardarItem'])->name('items.actualizar');
    Route::delete('/instrumento/items/{item}', [InstrumentoController::class, 'eliminarItem'])->name('items.eliminar');

    Route::put('/validacion/fases/{fase}', [ValidacionController::class, 'guardarFase'])->name('fases.actualizar');
    Route::post('/validacion/jueces', [ValidacionController::class, 'guardarJuez'])->name('jueces.crear');
    Route::put('/validacion/jueces/{juez}', [ValidacionController::class, 'guardarJuez'])->name('jueces.actualizar');
    Route::delete('/validacion/jueces/{juez}', [ValidacionController::class, 'eliminarJuez'])->name('jueces.eliminar');
    Route::post('/validacion/jueces/{juez}/valoraciones', [ValidacionController::class, 'guardarValoraciones'])->name('validacion.guardar');

    Route::post('/aplicaciones', [AplicacionController::class, 'guardar'])->name('aplicaciones.crear');
    Route::put('/aplicaciones/{aplicacion}', [AplicacionController::class, 'guardar'])->name('aplicaciones.actualizar');
    Route::delete('/aplicaciones/{aplicacion}', [AplicacionController::class, 'eliminar'])->name('aplicaciones.eliminar');
    Route::get('/aplicaciones/{aplicacion}/exportar', [AplicacionController::class, 'exportar'])->name('aplicaciones.exportar');
    Route::get('/aplicaciones/{aplicacion}/digitar', [ParticipanteController::class, 'nuevo'])->name('participantes.nuevo');
    Route::post('/aplicaciones/{aplicacion}/digitar', [ParticipanteController::class, 'guardarDigitado'])->name('participantes.digitar');
    Route::put('/participantes/{participante}/estado', [ParticipanteController::class, 'cambiarEstado'])->name('participantes.estado');

    Route::post('/guias', [GuiaController::class, 'guardar'])->name('guias.crear');
    Route::put('/guias/{guia}', [GuiaController::class, 'guardar'])->name('guias.actualizar');
    Route::delete('/guias/{guia}', [GuiaController::class, 'eliminar'])->name('guias.eliminar');
    Route::post('/guias/{guia}/categorias', [GuiaController::class, 'guardarCategoria'])->name('categorias.crear');
    Route::put('/guias/{guia}/categorias/{categoria}', [GuiaController::class, 'guardarCategoria'])->name('categorias.actualizar');
    Route::delete('/categorias/{categoria}', [GuiaController::class, 'eliminarCategoria'])->name('categorias.eliminar');
    Route::post('/categorias/{categoria}/preguntas', [GuiaController::class, 'guardarPregunta'])->name('preguntas.crear');
    Route::put('/categorias/{categoria}/preguntas/{pregunta}', [GuiaController::class, 'guardarPregunta'])->name('preguntas.actualizar');
    Route::delete('/preguntas/{pregunta}', [GuiaController::class, 'eliminarPregunta'])->name('preguntas.eliminar');

    Route::post('/campo', [CampoController::class, 'guardar'])->name('campo.crear');
    Route::put('/campo/{registro}', [CampoController::class, 'guardar'])->name('campo.actualizar');
    Route::delete('/campo/{registro}', [CampoController::class, 'eliminar'])->name('campo.eliminar');
    Route::post('/campo/{registro}/fragmentos', [CampoController::class, 'guardarFragmento'])->name('fragmentos.crear');
    Route::put('/dictamen/condiciones/{condicion}', [\App\Http\Controllers\DictamenController::class, 'condicion'])->name('dictamen.condicion');
    Route::put('/dictamen/documentos/{documento}', [\App\Http\Controllers\DictamenController::class, 'documentoGuardar'])->name('dictamen.documento.guardar');
    Route::post('/dictamen/documentos/{documento}/cargar', [\App\Http\Controllers\DictamenController::class, 'cargar'])->name('dictamen.documento.cargar');
    Route::put('/dictamen/cargas/{carga}/anular', [\App\Http\Controllers\DictamenController::class, 'anularCarga'])->name('dictamen.carga.anular');
    Route::put('/dictamen/aviso/{aviso}', [\App\Http\Controllers\DictamenController::class, 'aviso'])->name('dictamen.aviso');
    Route::post('/dictamen/conservacion', [\App\Http\Controllers\DictamenController::class, 'conservacion'])->name('dictamen.conservacion.crear');
    Route::put('/dictamen/conservacion/{dato}', [\App\Http\Controllers\DictamenController::class, 'conservacion'])->name('dictamen.conservacion');
    Route::put('/dictamen/ratificacion/{registro}', [\App\Http\Controllers\DictamenController::class, 'ratificacion'])->name('dictamen.ratificacion');
    Route::put('/fragmentos/{fragmento}', [CampoController::class, 'actualizarFragmento'])->name('fragmentos.actualizar');
    Route::delete('/fragmentos/{fragmento}', [CampoController::class, 'eliminarFragmento'])->name('fragmentos.eliminar');

    Route::post('/evidencias', [EvidenciaController::class, 'guardar'])->name('evidencias.crear');
    Route::post('/evidencias/{evidencia}/archivo', [EvidenciaController::class, 'adjuntar'])->name('evidencias.adjuntar');
    Route::post('/evidencias/{evidencia}/quitar-archivo', [EvidenciaController::class, 'quitarArchivo'])->name('evidencias.quitar');
    Route::delete('/evidencias/{evidencia}', [EvidenciaController::class, 'eliminar'])->name('evidencias.eliminar');
});

// ---------- Solo administrador (identidad, supresión, importación, usuarios) ----------
Route::middleware(['auth', 'rol:admin'])->group(function () {
    Route::post('/aplicaciones/{aplicacion}/importar', [AplicacionController::class, 'importar'])->name('aplicaciones.importar');
    Route::get('/aplicaciones/{aplicacion}/consentimientos/plantilla', [AplicacionController::class, 'plantillaConsentimientos'])->name('aplicaciones.consentimientos.plantilla');
    Route::post('/dictamen', [\App\Http\Controllers\DictamenController::class, 'guardar'])->name('dictamen.crear');
    Route::put('/dictamen/{dictamen}', [\App\Http\Controllers\DictamenController::class, 'guardar'])->name('dictamen.actualizar');
    Route::post('/aplicaciones/{aplicacion}/consentimientos', [AplicacionController::class, 'importarConsentimientos'])->name('aplicaciones.consentimientos');
    Route::put('/participantes/{participante}/identidad', [ParticipanteController::class, 'guardarIdentidad'])->name('participantes.identidad');
    Route::delete('/participantes/{participante}', [ParticipanteController::class, 'suprimir'])->name('participantes.suprimir');
    Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios');
    Route::get('/respaldos', [\App\Http\Controllers\RespaldoController::class, 'index'])->name('respaldos');
    Route::post('/respaldos', [\App\Http\Controllers\RespaldoController::class, 'crear'])->name('respaldos.crear');
    Route::get('/respaldos/{nombre}', [\App\Http\Controllers\RespaldoController::class, 'descargar'])->name('respaldos.descargar');
    Route::post('/usuarios', [UsuarioController::class, 'guardar'])->name('usuarios.crear');
    Route::put('/usuarios/{usuario}', [UsuarioController::class, 'guardar'])->name('usuarios.actualizar');
});
