<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
use App\Http\Controllers\EventController;

Route::get('/', 'EventController@index');//PARA EXIBIR A LISTA DE EVENTOS NA PÁGINA INICIAL
Route::get('/events/create', 'EventController@create');//PARA EXIBIR O FORMULÁRIO DE CRIAÇÃO DE EVENTOS
Route::post('/events', 'EventController@store');//PARA SALVAR OS DADOS DO FORMULÁRIO
Route::get('/events/{id}', 'EventController@show');//PARA EXIBIR OS DETALHES DE UM EVENTO ESPECÍFICO


Route::get('/contact', function () {
    return view('contact');
});



