<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
Route::get('/', function () {
    return view('create');
});
Route::post('/show', function (Request $request) {
    $nom=$request->input('nom');
    $prenom=$request->input('prenom');
    $tel=$request->input('tel');
    $adresse=$request->input('adresse');
    $skills=$request->input('skills');
    $skills_style=["HTML/CSS"=>["bg-secondary","fa-brands fa-html5"],"JavaScript"=>["bg-warning text-dark","fa-brands fa-js"],"PHP"=>["bg-success","fa-brands fa-php"],"Laravel"=>["bg-danger","fa-brands fa-laravel"],"Dart"=>["bg-primary","fa-solid fa-mobile-screen-button"],"Flutter"=>["bg-info text-dark","fa-brands fa-flutter"]];

    return view('show',["nom"=>$nom,"prenom"=>$prenom,"adresse"=>$adresse,"tel"=>$tel,"skills"=>$skills,"skills_style"=>$skills_style]);
    });

    //route nommés
    Route::get("/files/avril/02/dev_ex",function(){
        return view('create');
    })->name("devex");
    
    Route::get("test",function(){
        return view('test');
    });
 
