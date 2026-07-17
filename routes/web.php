<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');



Route::get('/chi-siamo', function () {
    $users=[
        ['name'=> 'Mario', 'surname'=> 'Rossi', 'rol'=>'Manager'],
        ['name'=> 'Luigi', 'surname'=> 'Bianchi', 'rol'=>'HR'],
        ['name'=> 'Francesca', 'surname'=> 'Filito', 'rol'=>'Logistic'],
    ];
    return view('about-us', ['users'=>$users]);
})->name('aboutUs');



Route::get('/chi-siamo/detail/{name}', function($name){
    $users=[
        ['name'=> 'Mario', 'surname'=> 'Rossi', 'rol'=>'Manager'],
        ['name'=> 'Luigi', 'surname'=> 'Bianchi', 'rol'=>'HR'],
        ['name'=> 'Francesca', 'surname'=> 'Filito', 'rol'=>'Logistic'],
    ];
    foreach($users as $user){
        if ($name == $user['name']) {
            return view('about-us-detail', ['user'=>$user]);
        }
    }
})->name('aboutUsDetail');



Route::get('/contatti', function(){
    return view('contacts');
})->name('contacts');



Route::get('/movies', function () {
    $movies =[
        ['id'=>'1', 'title'=>'Incontri ravvicinati del terzo tipo', 'director'=>'S. Spielberg', 'img'=>'/media/Incontri_ravvicinati.jpg', 'genres'=>'Fantascienza'],
        ['id'=>'2', 'title'=>'Snatch - Lo strappo', 'director'=>'Jason Statham', 'img'=>'/media/Snatch.jpg', 'genres'=>'Azione'],
        ['id'=>'3', 'title'=>'Rush Hour', 'director'=>'Jackie Chan', 'img'=>'/media/Rush_hour.jpg', 'genres'=>'Combattimento'],
        ['id'=>'4', 'title'=>'C era una volta in America', 'director'=>'S. Spielberg', 'img'=>'/media/Cera_una_volta.webp', 'genres'=>'Drammatico'],
    ];
    return view('movie.movies', ['movies'=>$movies]);
})->name('movie.list');


Route::get('/movie/detail{id}', function($id){
    $movies =[
        ['id'=>'1', 'title'=>'Incontri ravvicinati del terzo tipo', 'director'=>'S. Spielberg', 'img'=>'/media/Incontri_ravvicinati.jpg', 'genres'=>'Fantascienza'],
        ['id'=>'2', 'title'=>'Snatch - Lo strappo', 'director'=>'Jason Statham', 'img'=>'/media/Snatch.jpg', 'genres'=>'Azione'],
        ['id'=>'3', 'title'=>'Rush Hour', 'director'=>'Jackie Chan', 'img'=>'/media/Rush_hour.jpg', 'genres'=>'Combattimento'],
        ['id'=>'4', 'title'=>'C era una volta in America', 'director'=>'S. Spielberg', 'img'=>'/media/Cera_una_volta.webp', 'genres'=>'Drammatico'],
    ];
    foreach ($movies as $movie) {
        if ($id == $movie['id']) {
            return view('movie.movie-detail', ['movie'=>$movie]);
        }
    }
})->name('movie.detail');