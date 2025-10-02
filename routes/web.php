<?php

use App\Models\VoucherPago;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\LugarController;
use App\Http\Controllers\ComprasController;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\AdminCitaController;
use App\Http\Controllers\PreguntafController;
use App\Http\Controllers\ComentarioController;
use App\Http\Controllers\TipoSesionController;
use App\Http\Controllers\Auth\SocialController;
use App\Http\Controllers\VoucherPagoController;
use App\Http\Controllers\AdminUsuarioController;
use App\Http\Controllers\AdminPreguntaController;
use App\Http\Controllers\AdminComentarioController;

Route::get('auth/{provider}', [SocialController::class, 'redirect'])->name('social.redirect');
Route::get('auth/{provider}/callback', [SocialController::class, 'callback'])->name('social.callback');



Route::middleware(['auth'])->group(function () {
    Route::get('/admin', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});


Route::get('/', function () {
    return view('index');
})->name('inicio');

// ----------  PÁGINAS PÚBLICAS ----------
Route::get('/preguntas',    [PreguntafController::class, 'index'])->name('preguntas.index');
Route::get('/comentarios',  [ComentarioController::class, 'index'])->name('comentarios.index');

Route::get('/voucherpagos', [VoucherPagoController::class, 'index'])->name('voucherpagos.index');
Route::get('/voucherpagos/{id}', [VoucherPagoController::class, 'show'])->name('voucherpagos.show');



// Route::delete('/comentarios/{comentario}', [ComentarioController::class,'destroy'])->name('comentarios.destroy');
// ---------- RUTAS AUTENTICADAS ----------
Route::middleware(['auth'])->group(function () {


    //RUTA DE VOUCHER DE PAGOS DINAMICA

    Route::get('/voucherpagos', [VoucherPagoController::class, 'index'])->name('voucherpagos.index');

    Route::patch('/voucherpagos/{id}/confirmar', [VoucherPagoController::class, 'confirmar'])->name('voucherpagos.confirmar');
    Route::get('/voucher/success', function () {
        return view('voucherpagos.success');
    })->name('voucherpagos.success');


    Route::get('/pagos/create/{citaId}', [PagoController::class, 'create'])->name('pagos.create');
    Route::post('/pagos/store', [PagoController::class, 'store'])->name('pagos.store');

    Route::get('/voucher/{id}', [VoucherPagoController::class, 'show'])->name('voucher.show');
    Route::get('/mi-voucher', [VoucherPagoController::class, 'ultimoVoucher'])->name('voucher.ultimo');


    //RUTAS DE LUGARES
    // Rutas para usuarios normales, solo index:
    Route::get('/lugares', [LugarController::class, 'index'])->name('lugares.index');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('lugares', LugarController::class)->parameters([
            'lugares' => 'lugar'
        ])->except(['show']);
    });

    Route::patch('/admin/voucher/{id}/confirmar', [AdminCitaController::class, 'confirmar'])->name('admin.voucher.confirmar');
    /* ---------- ADMIN PREGUNTAS ---------- */
    Route::get('/admin/preguntas', [AdminPreguntaController::class, 'index'])
        ->name('admin.preguntas.index');

    Route::get('/admin/lugares', [LugarController::class, 'index'])->name('admin.lugares.index');

    Route::post('/admin/lugares', [LugarController::class, 'store'])->name('admin.lugares.store');
    Route::get('/admin/lugares', [LugarController::class, 'index'])->name('admin.lugares.index');
    Route::get('/admin/lugares/nuevo', [LugarController::class, 'create'])->name('admin.lugares.create');





    // ---- COMENTARIOS Y PREGUNTAS (usuarios normales) ----
    Route::post('/comentarios', [ComentarioController::class, 'store'])->name('comentarios.store');
    Route::post('/pregunta',    [PreguntafController::class, 'store'])->name('preguntas.store');


    //AGENDAR CITAS

    Route::get('/compras', [ComprasController::class, 'index'])->name('compras.index');
    Route::post('/citas', [CitaController::class, 'store'])->name('citas.store');



    ///comnetarios  usuario
    Route::get('/comentarios/{comentario}/edit', [ComentarioController::class, 'edit'])->name('comentarios.edit');
    Route::put('/comentarios/{comentario}', [ComentarioController::class, 'update'])->name('comentarios.update');
    Route::delete('/comentarios/{comentario}', [ComentarioController::class, 'destroy'])->name('comentarios.destroy');

    Route::post('/citas', [CitaController::class, 'store'])->name('citas.store');

    //ADMIN VER COMENTARIOS
    Route::get('/admin/comentarios', [AdminComentarioController::class, 'index'])->name('admin.comentarios.index');
    Route::delete('/admin/comentarios/{comentario}', [AdminComentarioController::class, 'destroy'])->name('admin.comentarios.destroy');
    Route::get('/mi-cita', [CitaController::class, 'resumen'])->name('usuario.resumen');
    Route::patch('/admin/voucher/{id}/cumplido', [AdminCitaController::class, 'marcarCumplido'])->name('admin.voucher.cumplido');
    Route::patch('/admin/voucher/{id}/revertir', [AdminCitaController::class, 'revertirEstado'])->name('admin.voucher.revertir');
    Route::get('/admin/citas/{id}/editar', [AdminCitaController::class, 'edit'])->name('admin.citas.edit');
    Route::put('/admin/citas/{id}', [AdminCitaController::class, 'update'])->name('admin.citas.update');
    Route::get('/admin/citas/{id}/editar', [AdminCitaController::class, 'edit'])->name('admin.voucher.editar');
    Route::patch('/admin/citas/{id}/finalizar', [AdminCitaController::class, 'confirmar'])->name('admin.voucher.finalizar');
    Route::get('/compras/create', [CitaController::class, 'create'])->name('compras.create');
    Route::post('/compras', [CitaController::class, 'store'])->name('compras.store');
    Route::post('/lugares', [LugarController::class, 'store'])->name('lugares.store');
    Route::get('/admin/horarios-disponibles', [AdminCitaController::class, 'horasDisponibles'])->name('admin.horasDisponibles');
    Route::get('/horarios-disponibles', [CitaController::class, 'getHorariosDisponibles']);
    Route::post('/horarios-disponibles', [ComprasController::class, 'horariosDisponibles'])->name('compras.horarios');

    Route::get('/lugares', [LugarController::class, 'index'])->name('lugares.index');
    Route::post('/seleccionar-lugar', [LugarController::class, 'seleccionar'])->name('seleccionarLugar');

    Route::get('/citas/create', [CitaController::class, 'create'])->name('citas.create');
    Route::post('/citas', [CitaController::class, 'store'])->name('citas.store');
    // Preguntas usuario

    Route::get('/preguntas/{preguntaf}/edit', [PreguntafController::class, 'edit'])->name('preguntas.edit');
    Route::put('/preguntas/{preguntaf}', [PreguntafController::class, 'update'])->name('preguntas.update');
    Route::delete('/preguntas/{preguntaf}', [PreguntafController::class, 'destroy'])->name('preguntas.destroy');

    Route::post('/lugares/seleccionar', [LugarController::class, 'seleccionar'])->name('lugares.seleccionar');

    Route::get('/admin/citas', [AdminCitaController::class, 'index'])->name('admin.citas.index');

    // ---- ADMIN USUARIOS ----
    Route::get('/admin/usuarios', [AdminUsuarioController::class, 'index'])->name('admin.usuarios.index');
    Route::get('/admin/usuarios/{user}/preguntasUser', [AdminUsuarioController::class, 'preguntas'])->name('admin.usuarios.preguntasUser');
    Route::delete('/admin/usuarios/{user}', [AdminUsuarioController::class, 'destroy'])->name('admin.usuarios.destroy');


    // ---- ADMIN PREGUNTAS (vista general de todas) ----
    Route::get('/admin/preguntas', [AdminPreguntaController::class, 'index'])->name('admin.preguntas.index');
    Route::put('/admin/preguntas/{preguntaf}', [AdminPreguntaController::class, 'update'])->name('admin.preguntas.update');

    // ---- RESPONDER desde vista de usuario ----
    Route::put('/preguntasUser/{preguntaf}', [PreguntafController::class, 'update'])->name('preguntasUser.update');


    /* Formulario de editar */
    Route::get(
        '/admin/preguntas/{preguntaf}/edit',
        [AdminPreguntaController::class, 'edit']
    )
        ->name('admin.preguntas.edit');


    Route::resource('tiposesion', TipoSesionController::class);

    /* borrar / actualizar respuesta */
    Route::put('/admin/preguntas/{preguntaf}', [AdminPreguntaController::class, 'update'])->name('admin.preguntas.update');

    Route::delete('/admin/preguntas/{preguntaf}', [AdminPreguntaController::class, 'destroy'])->name('admin.preguntas.destroy');


    Route::get('/profile',        [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',      [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile',     [ProfileController::class, 'destroy'])->name('profile.destroy');


    Route::get('/index', function () {
        return view('index');
    })->name('dashboard');
});

require __DIR__ . '/auth.php';
