<?php

namespace App\Http\Controllers;

use App\Models\Memory;
use Illuminate\Http\Request;

class MemoryController extends Controller
{
    public function index()
    {
        $memories = Memory::active()->orderBy('sort_order')->orderByDesc('batch_year')->get();
        return view('pages.memories', compact('memories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:150',
            'batch_year'  => 'required|integer|min:1926|max:' . date('Y'),
            'description' => 'nullable|string|max:500',
            'photo'       => 'required|image|max:10240',
            'uploaded_by' => 'required|string|max:100',
        ]);

        $imagePath = $request->file('photo')->store('memories', 'public');

        Memory::create([
            'title'       => $validated['title'],
            'batch_year'  => $validated['batch_year'],
            'description' => $validated['description'],
            'image_path'  => $imagePath,
            'uploaded_by' => $validated['uploaded_by'],
            'is_active'   => false, // Needs admin approval
        ]);

        return back()->with('success', 'আপনার স্মৃতি সফলভাবে জমা দেওয়া হয়েছে। এডমিন দ্বারা যাচাই করার পর এটি প্রদর্শিত হবে।');
    }
}
