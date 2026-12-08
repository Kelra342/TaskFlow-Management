<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');
Route::view('/dashboard', 'pages.dashboard')->name('dashboard');
Route::view('/tasks', 'pages.tasks')->name('tasks');
Route::view('/calendar', 'pages.calendar')->name('calendar');
Route::view('/reports', 'pages.reports')->name('reports');
Route::view('/profile', 'pages.profile')->name('profile');
Route::view('/profile/edit', 'pages.edit-profile')->name('profile.edit');
Route::view('/password/change', 'auth.change-password')->name('password.change');
