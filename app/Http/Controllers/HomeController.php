<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Setting;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $total_verified = Registration::verified()->count();
        $total_registrations = Registration::active()->count();
        $registrationOpen = Setting::get('registration_open', 'no') === 'yes';
        
        // Fetch event date for countdown and display
        $eventDate = Setting::get('event_date', '2026-04-05 10:00:00');
        $eventDateText = Setting::get('event_date_text', 'ঈদুল ফিতরের তৃতীয় দিন (২০২৬)');

        // Notice data
        $showNotice = Setting::get('show_notice', 'no') === 'yes';
        $notice = [
            'title'    => Setting::get('notice_title', 'বিশেষ ঘোষণা'),
            'content'  => Setting::get('notice_content', ''),
            'cta_text' => Setting::get('notice_cta_text', 'আরও জানুন'),
            'cta_link' => Setting::get('notice_cta_link', '#'),
        ];

        return view('pages.home', compact('total_verified', 'total_registrations', 'registrationOpen', 'eventDate', 'eventDateText', 'showNotice', 'notice'));
    }
}
