<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
  public function index(){

    return view('user.index');
  }
}

public function search(Request $request)
{
    $query = $request->input('search');
    $products = Product::where('name', 'like', '%' . $query . '%')->get();
    return view('shop', compact('products'));
}
