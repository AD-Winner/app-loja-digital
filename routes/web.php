<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;





// Route::get('/dashboard', function () {return view('dashboard');    })->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/', function () {
        // return view('estoques.index');
        return redirect()->route('home');
        });


        //Recuperar sectores
        Route::get('/get-sectores/{regiao_id}', [App\Http\Controllers\HomeController::class, 'getSectores']);
});

Auth::routes();
Route::middleware('auth')->group(function () {
            Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
            Route::prefix('users')->group(function(){
            Route::get('', [UserController::class, 'index'])->name('user.index');
            Route::get('/create', [UserController::class, 'create'])->name('user.create');
            Route::post('/store', [UserController::class, 'store'])->name('user.store');
            Route::get('/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
            Route::get('/{id}/show', [UserController::class, 'show'])->name('user.show');
            Route::get('/{user}/check', [UserController::class, 'check'])->name('user.check');
            Route::put('/{user}/update', [UserController::class, 'update'])->name('user.update');
            Route::delete('/{user}', [UserController::class, 'destroy'])->name('user.destroy');

            Route::delete('/{id}/deleteForce', [UserController::class, 'forceDelete'])->name('user.forceDestroy'); //user.forceDestroy

            Route::get('/deleted', [UserController::class, 'deleted'])->name('user.deleted');
            Route::post('/users/{user}/restore', [UserController::class, 'restore'])->name('user.restore');

            Route::get('/pdf',     [UserController::class, 'geraPdf'])->name('user.print');

            Route::post('/{user}/roles',     [UserController::class, 'assignRole'])->name('user.roles');
            Route::delete('/{user}/roles/{role}',     [UserController::class, 'removeRole'])->name('user.role.remove');

            Route::post('/{user}/permissions',     [UserController::class, 'givePermission'])->name('user.permissions');
            Route::delete('/{user}/permissions/{permission}',     [UserController::class, 'revokePermission'])->name('user.permission.revoke');
            })->middleware('auth');

    Route::middleware(['auth'])->group( function(){
    #----Routes de Roles ----#
     Route::prefix('roles')->group( function(){
        Route::get('', [App\Http\Controllers\RoleController::class, 'index'])->name('role.index');
        Route::get('/edit/{role}', [App\Http\Controllers\RoleController::class, 'edit'])->name('role.edit');
        Route::get('/show/{role}', [App\Http\Controllers\RoleController::class, 'show'])->name('role.show');
        Route::post('/store', [App\Http\Controllers\RoleController::class, 'store'])->name('role.store');
        Route::put('/update/{role}', [App\Http\Controllers\RoleController::class, 'update'])->name('role.update');
        Route::delete('/destroy/{role}', [App\Http\Controllers\RoleController::class, 'destroy'])->name('role.destroy');
        Route::post('/role/{role}/permission', [App\Http\Controllers\RoleController::class, 'givePermission'])->name('role.permissions');
        Route::delete('/role/{role}/permission/{permission}', [App\Http\Controllers\RoleController::class, 'revokePermission'])->name('role.permission.revoke');
    });
        #----Routes de Permissioes ----#
    Route::prefix('permissions')->group( function(){
        Route::get('', [App\Http\Controllers\PermissionController::class, 'index'])->name('permission.index');
        Route::get('/edit/{permission}', [App\Http\Controllers\PermissionController::class, 'edit'])->name('permission.edit');
        Route::get('/show/{permission}', [App\Http\Controllers\PermissionController::class, 'show'])->name('permission.show');
        Route::post('/store', [App\Http\Controllers\PermissionController::class, 'store'])->name('permission.store');
        Route::put('/update/{permission}', [App\Http\Controllers\PermissionController::class, 'update'])->name('permission.update');
        Route::delete('/destroy/{permission}', [App\Http\Controllers\PermissionController::class, 'destroy'])->name('permission.destroy');
        Route::post('/permission/{permission}/permission', [App\Http\Controllers\PermissionController::class, 'assignRole'])->name('permission.roles');
        Route::delete('/permission/{permission}/role/{role}', [App\Http\Controllers\PermissionController::class, 'removeRole'])->name('permission.role.remove');
    });

        //----Routes de Regioes, Sectores, Colaboradores e Lojas ----#
        Route::prefix('regiaos')->group( function(){
            Route::get('', [App\Http\Controllers\RegiaoController::class, 'index'])->name('regiao.index');
            Route::get('/edit/{regiao}', [App\Http\Controllers\RegiaoController::class, 'edit'])->name('regiao.edit');
            Route::get('/show/{regiao}', [App\Http\Controllers\RegiaoController::class, 'show'])->name('regiao.show');
            Route::post('/store', [App\Http\Controllers\RegiaoController::class, 'store'])->name('regiao.store');
            Route::put('/update/{regiao}', [App\Http\Controllers\RegiaoController::class, 'update'])->name('regiao.update');
            Route::delete('/destroy/{regiao}', [App\Http\Controllers\RegiaoController::class, 'destroy'])->name('regiao.destroy');
        });

        Route::prefix('sectores')->group( function(){
            Route::get('', [App\Http\Controllers\SectorController::class, 'index'])->name('sector.index');
            Route::get('/edit/{sector}', [App\Http\Controllers\SectorController::class, 'edit'])->name('sector.edit');
            Route::get('/show/{sector}', [App\Http\Controllers\SectorController::class, 'show'])->name('sector.show');
            Route::post('/store', [App\Http\Controllers\SectorController::class, 'store'])->name('sector.store');
            Route::put('/update/{sector}', [App\Http\Controllers\SectorController::class, 'update'])->name('sector.update');
            Route::delete('/destroy/{sector}', [App\Http\Controllers\SectorController::class, 'destroy'])->name('sector.destroy');
        });

    Route::prefix('colaboradores')->group( function(){
        Route::get('', [App\Http\Controllers\ColaboradorController::class, 'index'])->name('colaborador.index');
        Route::get('/edit/{colaborador}', [App\Http\Controllers\ColaboradorController::class, 'edit'])->name('colaborador.edit');
        Route::get('/show/{colaborador}', [App\Http\Controllers\ColaboradorController::class, 'show'])->name('colaborador.show');
        Route::post('/store', [App\Http\Controllers\ColaboradorController::class, 'store'])->name('colaborador.store');
        Route::put('/update/{colaborador}', [App\Http\Controllers\ColaboradorController::class, 'update'])->name('colaborador.update');
        Route::delete('/destroy/{colaborador}', [App\Http\Controllers\ColaboradorController::class, 'destroy'])->name('colaborador.destroy');

         Route::get('/{colaborador}/check', [App\Http\Controllers\ColaboradorController::class, 'check'])->name('colaborador.check');
    });

    Route::prefix('lojas')->group( function(){
        Route::get('', [App\Http\Controllers\LojaController::class, 'index'])->name('loja.index');
        Route::get('/edit/{loja}', [App\Http\Controllers\LojaController::class, 'edit'])->name('loja.edit');
        Route::get('/show/{loja}', [App\Http\Controllers\LojaController::class, 'show'])->name('loja.show');
        Route::post('/store', [App\Http\Controllers\LojaController::class, 'store'])->name('loja.store');
        Route::put('/update/{loja}', [App\Http\Controllers\LojaController::class, 'update'])->name('loja.update');
        Route::delete('/destroy/{loja}', [App\Http\Controllers\LojaController::class, 'destroy'])->name('loja.destroy');
     });

     Route::prefix('produtos')->group( function(){
        Route::get('', [App\Http\Controllers\ProdutoController::class, 'index'])->name('produto.index');
        Route::post('/store', [App\Http\Controllers\ProdutoController::class, 'store'])->name('produto.store');
        Route::put('/update/{produto}', [App\Http\Controllers\ProdutoController::class, 'update'])->name('produto.update');
     });

     Route::prefix('despesas')->group( function(){
        Route::get('', [App\Http\Controllers\DespesaController::class, 'index'])->name('despesa.index');
        Route::post('/store', [App\Http\Controllers\DespesaController::class, 'store'])->name('despesa.store');
        Route::put('/update/{despesa}', [App\Http\Controllers\DespesaController::class, 'update'])->name('despesa.update');
        Route::delete('/destroy/{despesa}', [App\Http\Controllers\DespesaController::class, 'destroy'])->name('despesa.destroy');
    });

     Route::prefix('transacao')->group( function(){
        Route::get('', [App\Http\Controllers\TransacaoController::class, 'index'])->name('transacao.index');
    });
     Route::prefix('fornecedores')->group( function(){
        Route::get('', [App\Http\Controllers\FornecedorController::class, 'index'])->name('fornecedor.index');
    });
      Route::prefix('clientes')->group( function(){
        Route::get('', [App\Http\Controllers\ClienteController::class, 'index'])->name('cliente.index');
    });

    });
});
