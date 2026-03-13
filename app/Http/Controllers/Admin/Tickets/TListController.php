<?php

namespace App\Http\Controllers\Admin\Tickets;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TListController extends Controller
{
    public function index()
    {
        return view('tickets.list');
    }
}
