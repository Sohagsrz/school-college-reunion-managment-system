<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RegistrationController extends Controller
{
    public function create()
    {
        // Check if registration is open
        if (Setting::get('registration_open', 'no') !== 'yes') {
            return redirect()->route('registration.ended');
        }

        $feeAlumni = Setting::get('fee_alumni', '600');
        $feeOthers = Setting::get('fee_others', '500');

        return view('pages.register', compact('feeAlumni', 'feeOthers'));
    }

    public function store(Request $request)
    {
        // Check registration open again
        if (Setting::get('registration_open', 'no') !== 'yes') {
            return redirect()->route('registration.ended');
        }

        $validated = $request->validate([
            'registration_type'   => 'required|in:alumnus,other',
            'name_bn'             => 'required|string|max:150',
            'gender'              => 'required|in:Male,Female,Other',
            'latest_qualification' => 'required|in:School,College',
            'batch'               => 'required|string|max:50',
            'mobile'              => 'required|string|max:15',
            'email'               => 'nullable|email|max:150',
            'blood_group'         => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'address'             => 'required|string',
            'tshirt_size'         => 'required|in:M,L,XL,XXL,XXXL',
            'payment_method'      => 'required|in:bkash,nagad,rocket,bank',
            'sender_number'       => 'required_if:payment_method,bkash,nagad,rocket|nullable|string|max:20',
            'payment_trx_id'      => 'required|string|max:50',
            'photo'               => 'required|image|max:10240',
            'remarks'             => 'nullable|string|max:500',
        ]);

        // Handle photo upload
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('registrations/photos', 'public');
        }

        $regNo = Registration::generateRegNo();

        // Fee logic
        $fee = $validated['registration_type'] === 'alumnus' ? 600.00 : 500.00;

        $registration = Registration::create([
            'reg_no'               => $regNo,
            'name'                 => $validated['name_bn'], 
            'name_bn'              => $validated['name_bn'],
            'registration_type'    => $validated['registration_type'],
            'gender'               => $validated['gender'],
            'latest_qualification' => $validated['latest_qualification'],
            'batch'                => $validated['batch'],
            'mobile'               => $validated['mobile'],
            'email'                => $validated['email'] ?? null,
            'blood_group'          => $validated['blood_group'],
            'address'              => $validated['address'],
            'photo_path'           => $photoPath,
            'tshirt_size'          => $validated['tshirt_size'],
            'registration_fee'     => $fee,
            'payment_method'       => $validated['payment_method'],
            'sender_number'        => $validated['sender_number'] ?? null,
            'payment_trx_id'       => $validated['payment_trx_id'],
            'payment_status'       => 'pending',
            'remarks'              => $validated['remarks'] ?? null,
        ]);

        return redirect()->route('register.success', $regNo);
    }

    public function success(string $regNo)
    {
        $registration = Registration::where('reg_no', $regNo)->firstOrFail();
        return view('pages.register-success', compact('registration'));
    }

    public function card(string $regNo)
    {
        $registration = Registration::where('reg_no', $regNo)->firstOrFail();
        return view('pages.register-card', compact('registration'));
    }

    public function ended()
    {
        return view('pages.registration-ended');
    }
}
