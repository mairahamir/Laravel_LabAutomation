<?php

namespace App\Http\Controllers;
use App\Models\Contact;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminContactController extends Controller
{

    //admin getting all contact messages of Managers and Testers.
      public function index()
    {
        $contacts = Contact::latest()->get(); // latest messages first
        return view('contacts.index', compact('contacts'));
    }
}
