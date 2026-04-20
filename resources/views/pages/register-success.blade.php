@extends('layouts.app')

@section('title', 'রেজিস্ট্রেশন সফল')


@section('styles')
    <style>
        .success-wrap {
            padding: 60px 20px;
        }

        .success-container {
            max-width: 500px;
            margin: 0 auto;
        }

        .success-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: white;
            margin: 0 auto 24px;
            animation: bounce 0.5s ease;
        }

        @keyframes bounce {
            0% {
                transform: scale(0);
            }

            60% {
                transform: scale(1.1);
            }

            100% {
                transform: scale(1);
            }
        }

        .success-msg-box {
            text-align: center;
            margin-bottom: 30px;
        }

        .success-msg-box h2 {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 8px;
        }

        .success-msg-box p {
            color: var(--text-muted);
            font-size: 15px;
        }

        /* Premium Registration Card */
        #reunion-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.12);
            padding: 30px;
            text-align: center;
            overflow: hidden;
            border: 1px solid #eef2f0;
            position: relative;
            font-family: 'Inter', 'SolaimanLipi', sans-serif;
            margin-bottom: 24px;
            background: linear-gradient(to bottom, #ffffff, #f9fbf9);
        }

        #reunion-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 10px;
            background: linear-gradient(to right, var(--primary), var(--primary-light), var(--primary));
        }

        .card-logo {
            width: 90px;
            height: 90px;
            margin-bottom: 12px;
        }

        .card-top-bar h3 {
            font-size: 24px;
            font-weight: 800;
            margin: 10px 0 2px;
            color: var(--primary);
            line-height: 1.2;
        }

        .card-top-bar p {
            font-size: 14px;
            color: #666;
            font-weight: 700;
            margin-bottom: 25px;
            letter-spacing: 1.5px;
        }

        .card-photo-img {
            width: 140px;
            height: 140px;
            border-radius: 20px;
            object-fit: cover;
            border: 4px solid #000;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            margin-bottom: 15px;
        }

        .card-photo-placeholder {
            width: 140px;
            height: 140px;
            border-radius: 20px;
            background: #f0f4f2;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5rem;
            color: #cbd5e0;
            margin: 0 auto 15px;
            border: 4px solid #000;
        }

        .card-name {
            font-size: 24px;
            font-weight: 800;
            color: #111;
            margin-bottom: 4px;
        }

        .card-reg {
            font-size: 12px;
            color: #555;
            background: #eaeff0;
            display: inline-block;
            padding: 4px 15px;
            border-radius: 50px;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
        }

        .info-item {
            background: white;
            padding: 12px;
            border-radius: 12px;
            border: 1px solid #edf2f0;
            text-align: center;
        }

        .info-item span {
            display: block;
            font-size: 10px;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 4px;
            font-weight: 700;
        }

        .info-item strong {
            display: block;
            font-size: 14px;
            font-weight: 800;
            color: #000;
        }

        /* Hide from download card but show on page */
        .status-area {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px dashed #e0e0e0;
        }

        .status-badge {
            display: inline-block;
            padding: 8px 18px;
            border-radius: 50px;
            font-weight: 800;
            font-size: 13px;
        }

        .pending {
            background: #fff3cd;
            color: #856404;
        }

        .verified {
            background: #d1e7dd;
            color: #0f5132;
        }

        .action-btns {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 20px;
        }
    </style>
@endsection

@section('content')
    <div class="success-wrap">
        <div class="success-container">
            <div class="success-icon">✓</div>
            <div class="success-msg-box">
                <h2>রেজিস্ট্রেশন সফল হয়েছে!</h2>
                <p>আপনার রেজিস্ট্রেশন কার্ডটি নিচে দেওয়া হলো। এটি ডাউনলোড করে সংরক্ষণ করুন।</p>
            </div>

            <!-- Registration Card -->
            <div id="reunion-card">
                <div class="card-top-bar">
                    <img src="{{ asset('images/logo.jpg') }}" alt="Logo" class="card-logo">
                    <h3>দক্ষিণ শ্রীপুর কুশলিয়া উচ্চ মাধ্যমিক বিদ্যালয়</h3>
                    <p>শতবর্ষ পুনর্মিলনী • ২০২৬</p>
                </div>

                @if($registration->photo_display_url)
                    <img src="{{ $registration->photo_display_url }}" alt="Photo" class="card-photo-img">
                @else
                    <div class="card-photo-placeholder"><i class="fas fa-user"></i></div>
                @endif

                <div class="card-name">{{ $registration->name_bn ?: $registration->name }}</div>
                <div class="card-reg">ID: {{ $registration->reg_no }}</div>

                <div class="info-grid">
                    <div class="info-item">
                        <span>ব্যাচ (BATCH)</span>
                        <strong>{{ $registration->batch }}</strong>
                    </div>
                    <div class="info-item">
                        <span>যোগ্যতা (QUALIFICATION)</span>
                        <strong>{{ $registration->latest_qualification == 'School' ? 'স্কুল' : 'কলেজ' }}</strong>
                    </div>
                    <div class="info-item">
                        <span>রক্তের গ্রুপ (BLOOD)</span>
                        <strong>{{ $registration->blood_group }}</strong>
                    </div>
                    <div class="info-item">
                        <span>সাইজ (T-SHIRT)</span>
                        <strong>{{ $registration->tshirt_size }}</strong>
                    </div>
                </div>

                <!-- Decorative Footer -->
                <div style="margin-top: 25px; padding-top: 20px; border-top: 2px solid #f0f4f2; position: relative;">
                    <div style="font-size: 14px; font-weight: 800; color: var(--primary); margin-bottom: 5px;">গৌরবের ১০০
                        বছর — পুনর্মিলনী ২০২৬</div>
                    <div style="font-size: 11px; color: #777; font-style: italic;">"স্মৃতির টানে ফিরি বারে বারে, শিকড়ের
                        সন্ধানে"</div>

                    <!-- 100 Years Badge -->
                    <div
                        style="position: absolute; right: -5px; bottom: -5px; opacity: 0.1; font-size: 80px; font-weight: 900; color: var(--primary); transform: rotate(-10deg); pointer-events: none; user-select: none;">
                        100</div>
                </div>

                <!-- Page-only status/trx -->
                <div id="status-to-hide" class="status-area">
                    <div style="font-size:12px; color: #666; margin-bottom:8px;">
                        Transaction ID: <strong>{{ $registration->payment_trx_id }}</strong>
                    </div>
                    <div class="status-badge {{ $registration->payment_status === 'verified' ? 'verified' : 'pending' }}">
                        {{ $registration->payment_status === 'verified' ? '✓ VERIFIED' : '⏳ PENDING APPROVAL' }}
                    </div>
                </div>
            </div>

            <div class="action-btns">
                <button onclick="downloadCard()" class="btn btn-primary" id="downloadBtn">
                    <i class="fas fa-download"></i> কার্ড ডাউনলোড করুন
                </button>
                <a href="{{ route('home') }}" class="btn btn-outline" style="border-radius: 50px;">
                    <i class="fas fa-home"></i> হোম পেজে ফিরুন
                </a>
            </div>

            <p style="text-align:center; font-size:12px; color:#888; margin-top:30px;">
                নিবন্ধন সংক্রান্ত কোনো সমস্যার জন্য হেল্পলাইনে যোগাযোগ করুন।
            </p>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script>
        function downloadCard() {
            const card = document.getElementById('reunion-card');
            const statusArea = document.getElementById('status-to-hide');
            const downloadBtn = document.getElementById('downloadBtn');

            // Temporarily hide status and trx info for a clean download
            statusArea.style.display = 'none';
            downloadBtn.disabled = true;

            html2canvas(card, {
                scale: 3, // Higher scale for premium quality
                backgroundColor: '#ffffff',
                useCORS: true,
                logging: false
            }).then(canvas => {
                const link = document.createElement('a');
                link.download = 'Reunion-Card-{{ $registration->reg_no }}.png';
                link.href = canvas.toDataURL('image/png', 1.0);
                link.click();

                // Restore status area and button
                statusArea.style.display = 'block';
                downloadBtn.disabled = false;
            });
        }
    </script>
@endsection