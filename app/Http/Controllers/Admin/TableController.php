<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RestaurantTable;

class TableController extends Controller
{
    public function index()
    {
        $tables = RestaurantTable::latest()->get();

        return view('admin.tables.index', compact('tables'));
    }
}