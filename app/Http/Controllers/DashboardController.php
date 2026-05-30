<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Category;
use App\Models\Article;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $userCount = User::count();
        $categoryCount = Category::count();
        $articleCount = Article::count();

        return view('admin.dashboard', compact('userCount', 'categoryCount', 'articleCount'));
    }
}