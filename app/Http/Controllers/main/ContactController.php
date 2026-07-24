<?php

namespace App\Http\Controllers\main;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactPage;


class ContactController extends Controller
{
    // public function contact()
    // {
    //     return view('main.contact');
    // }
    public function contact()
{
    $contactlist = ContactPage::all();

    return view('main.contact', compact('contactlist'));
}
}
