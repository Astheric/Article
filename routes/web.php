<?php

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;
use App\Models\Post;
use App\Models\User;
use App\Models\Category;


Route::get('/', function () {
    return view('home', ['title' => 'Home Page','p' => 'Halaman utama dari website ini']);
});

Route::get('/about', function () {
    return view('about',['title' => 'About','p' => 'Berisi latar belakang website ini dibuat']);
});

Route::get('/posts', function () {
    // $posts = Post::with('author','category')->latest()->get();
    return view('posts',['title' => 'Blog','p' => 'Cari article yang membuatmu tertarik.','posts' => Post::filter(request(['search','category','author']))->latest()->get()]);
});

Route::get('/posts/{post:slug}', function(Post $post) {
    return view('post',['title' => 'Single Post','p' => 'Satu Article','post' => $post]);
});

Route::get('/authors/{user:username}', function(User $user) {
    // $posts = $user->posts->load('category','author');
    return view('posts',['title' => count($user->posts) . ' Articles by '.$user->name,'p' => 'Articles Author','posts' => $user->posts]);
});

Route::get('/categories/{category:slug}', function(Category $category) {
    // $categories = $category->posts->load('category','author');
    return view('posts',['title' => count($category->posts) . ' Articles in '.$category->name,'p' => 'Articles Category','posts' => $category->posts]);
});

Route::get('/contact', function () {
    return view('contact',['title' => 'Contact','p' => 'Tertarik dengen pembuat web ini?']);
});