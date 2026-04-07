@extends('layouts.app')

@section('title', 'রেজিস্ট্রেশন তালিকা')

@section('styles')
<style>
    .entries-section { padding: 60px 0; }
    .table-card {
        background: white;
        border-radius: var(--radius);
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    .table-header {
        background: var(--primary);
        color: white;
        padding: 24px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .table-header h2 { font-size: 1.5rem; font-weight: 800; }
    
    .table-responsive { overflow-x: auto; }
    .entries-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 800px;
    }
    .entries-table th {
        background: #f8fbf9;
        text-align: left;
        padding: 18px 20px;
        font-weight: 700;
        color: var(--primary);
        border-bottom: 2px solid #eee;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .entries-table td {
        padding: 16px 20px;
        border-bottom: 1px solid #eee;
        font-size: 15px;
        vertical-align: middle;
    }
    .entries-table tr:hover { background: #fdfdfd; }
    
    .entry-photo {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #eee;
        background: #f0f0f0;
    }
    .photo-placeholder {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: #f0f0f0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ccc;
    }

    .badge-status {
        padding: 6px 12px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
        display: inline-block;
    }
    .badge-paid { background: #e8f5e9; color: #2e7d32; }
    .badge-pending { background: #fff3e0; color: #ef6c00; }
    .badge-verified { background: #e3f2fd; color: #1565c0; }

    .pagination-wrap {
        padding: 30px;
        display: flex;
        justify-content: center;
    }
    
    .search-box {
        margin-bottom: 30px;
        display: flex;
        gap: 10px;
        max-width: 500px;
    }
    .search-input {
        flex: 1;
        padding: 12px 20px;
        border: 2px solid var(--border);
        border-radius: 50px;
        outline: none;
        transition: border-color 0.2s;
    }
    .search-input:focus { border-color: var(--primary); }
</style>
@endsection

@section('content')
    <div class="page-header">
        <h1>অংশগ্রহণকারীদের তালিকা</h1>
        <p>শতবর্ষ পুনর্মিলনী ২০২৬ — যারা ইতিমধ্যে রেজিস্ট্রেশন করেছেন</p>
    </div>

    <section class="entries-section">
        <div class="container">
            <div class="search-box">
                <form action="{{ route('entries') }}" method="GET" style="display:flex; width:100%; gap:10px;">
                    <input type="text" name="search" value="{{ request('search') }}" class="search-input" placeholder="নাম বা রেজিস্ট্রেশন নম্বর দিয়ে খুঁজুন...">
                    <button type="submit" class="btn btn-primary" style="padding: 10px 25px;">খুঁজুন</button>
                    @if(request('search'))
                        <a href="{{ route('entries') }}" class="btn btn-outline" style="padding: 10px 20px;">Clear</a>
                    @endif
                </form>
            </div>

            <div class="table-card">
                <div class="table-header">
                    <h2>রেজিস্ট্রেশন তালিকা</h2>
                    <span>মোট: {{ $registrations->total() }} জন</span>
                </div>
                <div class="table-responsive">
                    <table class="entries-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>ছবি (Photo)</th>
                                <th>সদস্যের নাম (Name)</th>
                                <th>ব্যাচ (Batch)</th>
                                <th>কোড (Entry ID)</th>
                                <th>পেমেন্ট (Status)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($registrations as $index => $reg)
                                <tr>
                                    <td>{{ $registrations->firstItem() + $index }}</td>
                                    <td>
                                        @if($reg->photo_display_url)
                                            <img src="{{ $reg->photo_display_url }}" class="entry-photo" alt="{{ $reg->name }}">
                                        @else
                                            <div class="photo-placeholder">
                                                <i class="fas fa-user"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div style="font-weight:700; color:#111;">{{ $reg->name_bn ?: $reg->name }}</div>
                                    </td>
                                    <td>{{ $reg->batch ?: $reg->passing_year }}</td>
                                    <td style="font-family:monospace; font-weight:600;">{{ $reg->reg_no }}</td>
                                    <td>
                                        @php
                                            $statusClass = match($reg->payment_status) {
                                                'verified' => 'badge-verified',
                                                'paid' => 'badge-paid',
                                                default => 'badge-pending'
                                            };
                                            $statusText = match($reg->payment_status) {
                                                'verified' => 'যাচাইকৃত',
                                                'paid' => 'পেইড',
                                                default => 'অপেক্ষমান'
                                            };
                                        @endphp
                                        <span class="badge-status {{ $statusClass }}">
                                            {{ $statusText }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="text-align:center; padding: 50px; color:#999;">
                                        কোনো রেকর্ড পাওয়া যায়নি।
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($registrations->hasPages())
                    <div class="pagination-wrap">
                        {{ $registrations->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
