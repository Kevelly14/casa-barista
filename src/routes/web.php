<?php

use App\Http\Controllers\Site\CardapioController;
use App\Http\Controllers\Site\ContatoController;
use App\Http\Controllers\Site\EventosController;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\SobreController;

use App\Http\Controllers\Admin\AdminController;

use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\CategoriaController;
use App\Http\Controllers\Admin\ClienteControler;
use App\Http\Controllers\Admin\DepoimentoController;
use App\Http\Controllers\Admin\GaleriaController;
use App\Http\Controllers\Admin\Linha_tempoController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\ProdutoController;
use App\Http\Controllers\Admin\UsuarioController;
use Illuminate\Support\Facades\Route;



Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/sobre', [SobreController::class, 'sobre'])->name('sobre');

Route::get('/cardapio', [CardapioController::class, 'cardapio'])->name('cardapio');
Route::get('/cardapio/categoria/{idCategoria}', [CardapioController::class, 'cardapio'])->name('cardapio.categoria');

Route::get('/eventos', [EventosController::class, 'eventos'])->name('eventos');
Route::get('/contato', [ContatoController::class, 'contato'])->name('contato');



//Conteúdo do DASHBOARD
//Estrutura para a área adminstrativa
Route::prefix('admin')->group(function (){
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // CRUD BANNER
    Route::get('/banners', [BannerController::class, 'index'])->name('admin.banner.index'); //Listar Banner
    Route::post('/banners', [BannerController::class, 'store'])->name('admin.banner.store');// Cadastrar Banner
    Route::get('/banners/{id}/editar', [BannerController::class, 'edit'])->name('admin.banner.edit');//Abrir o from de Editar banner
    Route::put('/banners/{id}', [BannerController::class, 'update'])->name('admin.banner.update');//Atualizar Banner
    Route::patch('/banners/{id}/status', [BannerController::class, 'status'])->name('admin.banner.status');// Ativar ou Desativar Banner

    // CRUD GALERIA
    Route::get('/admin/galeria', [GaleriaController::class, 'index'])->name('admin.galeria.index');

    // CRUD PRODUTO
    Route::get('/admin/produto', [ProdutoController::class, 'index'])->name('admin.produto.index');

    // CRUD CATEGORIA
    Route::get('/admin/categoria', [CategoriaController::class, 'index'])->name('admin.categoria.index');

    // CRUD DEPOIMENTO
    Route::get('/admin/depoimento', [DepoimentoController::class, 'index'])->name('admin.depoimento.index');

    // CRUD CLIENTE

    // CRUD USUÁRIO

    // CRUD LINHA TEMPO

    // CRUD NEWSLWLETTER
    
});


Route::get('/admin/cliente', [ClienteControler::class, 'index'])->name('admin.cliente.index');
Route::get('/admin/usuario', [UsuarioController::class, 'index'])->name('admin.usuario.index');
Route::get('/admin/linha_do_tempo', [Linha_tempoController::class, 'index'])->name('admin.linha_tempo.index');
Route::get('/admin/newsletter', [NewsController::class, 'index'])->name('admin.newsletter.index');