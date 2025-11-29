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

Route::group(['prefix' => 'gateway/openai', 'as' => 'openai.', 'namespace' => 'Modules\OpenAI\Http\Controllers', 'middleware' => ['auth', 'permission', 'locale']], function () {
    Route::post('/store', 'OpenAIController@store')->name('store')->middleware('checkForDemoMode');
    Route::get('/edit', 'OpenAIController@edit')->name('edit');
    Route::get('/', 'OpenAIController@index');
});
//Route::get('/store', 'OpenAIController@store')->name('openai.store');