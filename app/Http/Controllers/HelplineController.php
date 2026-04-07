<?php

namespace App\Http\Controllers;

use App\Models\HelplineContact;
use Illuminate\Http\Request;

class HelplineController extends Controller
{
    public function index()
    {
        $contacts = HelplineContact::active()->orderBy('sort_order')->get();
        return view('pages.helpline', compact('contacts'));
    }
}
