<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReunionController extends Controller
{
    public function index()
    {
        $eventDateText = \App\Models\Setting::get('event_date_text', 'ঈদুল ফিতরের তৃতীয় দিন (২০২৬)');
        $feeAlumni = \App\Models\Setting::get('fee_alumni', '600');
        $feeOthers = \App\Models\Setting::get('fee_others', '500');
        
        return view('pages.reunion', compact('eventDateText', 'feeAlumni', 'feeOthers'));
    }
}
