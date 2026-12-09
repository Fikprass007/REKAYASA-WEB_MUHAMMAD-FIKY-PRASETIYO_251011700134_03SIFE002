<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        return view('admin.home', [
            'collectionCount' => Collection::count(),
            'userCount' => User::count(),
        ]);
    }
}
