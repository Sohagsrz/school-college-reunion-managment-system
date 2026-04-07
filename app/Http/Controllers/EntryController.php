<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;

class EntryController extends Controller
{
    public function index(Request $request)
    {
        $query = Registration::active()->paid();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('name_bn', 'like', "%{$search}%")
                  ->orWhere('reg_no', 'like', "%{$search}%")
                  ->orWhere('mobile', 'like', "%{$search}%")
                  ->orWhere('passing_year', 'like', "%{$search}%");
            });
        }

        if ($request->filled('year')) {
            $query->where('passing_year', $request->year);
        }

        $registrations = $query->orderBy('passing_year', 'asc')->orderBy('name')->paginate(30);
        $years = Registration::distinct()->pluck('passing_year')->filter()->sort();

        return view('pages.entries', compact('registrations', 'years'));
    }
}
