<?php

namespace App\Http\Controllers\Admin\Projects;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PListController extends Controller
{
    public function index()
    {
        return view('projects.list');
    }
}
