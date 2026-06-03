<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
class DashboardController extends Controller
{
   public function index()
{
    if (! session()->has('user_id')) {
        return redirect()->route('login')
            ->with('error', 'Please login to access the dashboard.');
    }

    $data = Book::count();

    return view('dashboard', compact('data'));
}
}
