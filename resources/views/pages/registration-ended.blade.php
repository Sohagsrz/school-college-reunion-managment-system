@extends('layouts.app')

@section('title', 'রেজিস্ট্রেশন বন্ধ')

@section('content')
    <div style="text-align: center; padding: 100px 20px;">
        <div style="max-width: 500px; margin: 0 auto;">
            <div style="font-size: 5rem; margin-bottom: 24px;">🔒</div>
            <h1 style="font-size: 2rem; font-weight: 800; color: var(--primary); margin-bottom: 16px;">রেজিস্ট্রেশন বন্ধ হয়েছে</h1>
            <p style="font-size: 16px; color: var(--text-muted); margin-bottom: 30px; line-height: 1.8;">
                শতবর্ষ পুনর্মিলনী ২০২৬-এর রেজিস্ট্রেশন ইতোমধ্যে শেষ হয়েছে।<br>
                প্রয়োজনে হেল্পলাইনে যোগাযোগ করুন।
            </p>
            <a href="{{ route('helpline') }}" class="btn btn-primary">
                <i class="fas fa-phone"></i> হেল্পলাইনে যোগাযোগ করুন
            </a>
            <a href="{{ route('home') }}" class="btn btn-outline" style="margin-left: 12px;">
                <i class="fas fa-home"></i> হোমে যান
            </a>
        </div>
    </div>
@endsection
