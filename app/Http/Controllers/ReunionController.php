<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReunionController extends Controller
{
    public function index()
    {
        $eventDateText = \App\Models\Setting::get('event_date_text', 'ঈদুল ফিতরের তৃতীয় দিন (২০২৬)');
        return view('pages.reunion', compact('eventDateText'));
    }
}
