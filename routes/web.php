<?php

use Illuminate\Support\Facades\Route;
use App\Models\Post;

Route::get('/', function () {
    return view('home', ['title' => 'Home Page']);
});

Route::get('/about', function () {
    return view('about', ['title' => 'Halaman About']);
});

Route::get('/contact', function () {
    return view('contact', ['title' => 'Halaman Contact']);
});

Route::get('/blog', function () {
    return view('/blog', [
        'title' => 'Blog',
        'post' => Post::all() //Ini adalah mengubah 'blog' menjadi 'post' agar sesuai dengan @foreach ($post as $post)
        ]);
});

//2. Perbaikan: membungkus logika single post kedalam route dengan parameter {slug}
Route::get('/blog/{slug}', function ($slug) {
    //mengambil semua dara dari model post
    $allPosts = Post::all();

    //mencari 1 post spesifik berdasarkan slug yang ada di url
    $post = Arr::first($allPosts, function($post) use($slug){
        return $post['slug'] == $slug;
    });

    //jika post tidak berhasil di temukan, jalankan fungs abort (404) agar errot tidak blank
    if(!$post){
        abort(404);
    }

    return view('post', [
        'title' => 'Single Post',
        'post' => $post
    ]);
});