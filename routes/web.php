<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Tugas pak sandik
// buat 2 route
// 1. /blog
// berisi 2 blog, judul, dan paragraf
// 2. /contac => social media kita

// 1. /blog

Route::get('/blog', function() {

    // Kirim data tersebut ke view 'blog' dengan nama variabel 'artikels'
    return view('blog', [
        'artikels' => [
             [
            'judul' => 'Artikel 1',
            'paragraf' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit.'
        ],
        [
            'judul' => 'Artikel 2',
            'paragraf' => 'Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.'
        ]
        ]
    ]);
});

// Route /contact 
Route::get('/contact', function(){
    return view('contact',[
        'linkInstagram' => "www.instagram.com/afrzlaw",
        'linkGithub' => "www.github.com/afrzlelah"
    ]);
});