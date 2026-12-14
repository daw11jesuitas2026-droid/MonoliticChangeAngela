<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminUsersController extends Controller
{
    public function index()
    {
        $users = Peticione::paginate(5);
        return view('admin.users.index' , compact('users'));
    }
}
