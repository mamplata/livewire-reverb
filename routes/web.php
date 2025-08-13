<?php

use Illuminate\Support\Facades\Route;

use App\Livewire\MessageComponent;

// Replace the default route
Route::get('/', MessageComponent::class);
