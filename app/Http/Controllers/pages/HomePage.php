<?php

namespace App\Http\Controllers\pages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\Helpers;

class HomePage extends Controller
{
  public function index()
  {
    Helpers::isAuth();
    return view('content.pages.pages-home');
  }
}
