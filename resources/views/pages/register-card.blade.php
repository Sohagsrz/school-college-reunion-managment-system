@extends('layouts.app')

@section('title', 'রেজিস্ট্রেশন কার্ড - ' . $registration->reg_no)

@section('styles')
    <style>
        .card-page-wrap {
            padding: 60px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 80vh;
        }

        /* ID Card Styling */
        #reunion-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            padding: 40px 30px;
            text-align: center;
            overflow: hidden;
            border: 1px solid #eef2f0;
            position: relative;
            font-family: 'Inter', 'SolaimanLipi', sans-serif;
            width: 100%;
            max-width: 450px;
            background: linear-gradient(to bottom, #ffffff, #f9fbf9);
            margin-bottom: 30px;
        }

        #reunion-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 12px;
            background: linear-gradient(to right, var(--primary, #10b981), var(--primary-light, #34d399), var(--primary, #10b981));
        }

        .card-logo {
            width: 80px;
            height: 80px;
            margin-bottom: 12px;
        }

        .card-header h3 {
            font-size: 20px;
            font-weight: 800;
            margin: 10px 0 2px;
            color: #064e3b;
            line-height: 1.3;
        }

        .card-header p {
            font-size: 13px;
            color: #666;
            font-weight: 700;
            margin-bottom: 25px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .card-photo-container {
            position: relative;
            display: inline-block;
            margin-bottom: 20px;
        }

        .card-photo-img {
            width: 150px;
            height: 150px;
            border-radius: 25px;
            object-fit: cover;
            border: 5px solid #000;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .card-photo-placeholder {
            width: 150px;
            height: 150px;
            border-radius: 25px;
            background: #f0f4f2;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            color: #cbd5e0;
            border: 5px solid #000;
        }

        .card-name {
            font-size: 26px;
            font-weight: 800;
            color: #111;
            margin-bottom: 6px;
        }

        .card-reg {
            font-size: 14px;
            color: #555;
            background: #eaeff0;
            display: inline-block;
            padding: 5px 20px;
            border-radius: 50px;
            font-weight: 800;
            margin-bottom: 30px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 0;
        }

        .info-item {
            background: #fcfdfc;
            padding: 12px 8px;
            border-radius: 15px;
            border: 1px solid #edf2f0;
            text-align: center;
        }

        .info-item span {
            display: block;
            font-size: 9px;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 4px;
            font-weight: 700;
        }

        .info-item strong {
            display: block;
            font-size: 15px;
            font-weight: 800;
            color: #000;
        }

        .card-footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #f0f4f2;
            position: relative;
        }

        .footer-tagline {
            font-size: 14px;
            font-weight: 800;
            color: #10b981;
            margin-bottom: 5px;
        }

        .footer-quote {
            font-size: 11px;
            color: #777;
            font-style: italic;
        }

        .bg-badge {
            position: absolute;
            right: -10px;
            bottom: -15px;
            opacity: 0.08;
            font-size: 90px;
            font-weight: 900;
            color: #10b981;
            transform: rotate(-10deg);
            pointer-events: none;
            user-select: none;
        }

        .action-area {
            display: flex;
            gap: 15px;
            margin-top: 10px;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            .card-page-wrap {
                padding: 0;
            }
            #reunion-card {
                box-shadow: none;
                border: 1px solid #eee;
                margin: 0;
            }
        }
    </style>
@endsection

@section('content')
    <div class="card-page-wrap">
        <div id="reunion-card">
            <div class="card-header">
                <img src="{{ asset('images/logo.jpg') }}" alt="Logo" class="card-logo">
                <h3>দক্ষিণ শ্রীপুর কুশলিয়া উচ্চ মাধ্যমিক বিদ্যালয়</h3>
                <p>শতবর্ষ পুনর্মিলনী • ২০২৬</p>
            </div>

            <div class="card-photo-container">
                @if($registration->photo_display_url)
                    <img src="{{ $registration->photo_display_url }}" alt="Photo" class="card-photo-img">
                @else
                    <div class="card-photo-placeholder"><i class="fas fa-user"></i></div>
                @endif
            </div>

            <div class="card-name">{{ $registration->name_bn ?: $registration->name }}</div>
            <div class="card-reg">REG NO: {{ $registration->reg_no }}</div>

            <div class="info-grid">
                <div class="info-item">
                    <span>ব্যাচ (BATCH)</span>
                    <strong>{{ $registration->batch }}</strong>
                </div>
                <div class="info-item">
                    <span>রক্তের গ্রুপ (BLOOD)</span>
                    <strong>{{ $registration->blood_group }}</strong>
                </div>
                <div class="info-item">
                    <span>টি-শার্ট সাইজ (T-SHIRT)</span>
                    <strong>{{ $registration->tshirt_size }}</strong>
                </div>
                <div class="info-item">
                    <span>টাইপ (TYPE)</span>
                    <strong>{{ $registration->registration_type == 'alumnus' ? 'প্রাক্তন শিক্ষার্থী' : 'অতিথি' }}</strong>
                </div>
            </div>

            <div class="card-footer">
                <div class="footer-tagline">গৌরবের ১০০ বছর — পুনর্মিলনী ২০২৬</div>
                <div class="footer-quote">"শিকড়ের সন্ধানে, স্মৃতির মোহনায়"</div>
                <div class="bg-badge">100</div>
            </div>
        </div>

        <div class="action-area no-print">
            <button onclick="downloadCard()" class="btn btn-primary btn-lg" id="downloadBtn" style="padding: 12px 30px; border-radius: 50px;">
                <i class="fas fa-download"></i> কার্ড ডাউনলোড
            </button>
            <button onclick="window.print()" class="btn btn-outline btn-lg" style="padding: 12px 30px; border-radius: 50px;">
                <i class="fas fa-print"></i> প্রিন্ট করুন
            </button>
        </div>
        
        <div class="no-print" style="margin-top: 25px;">
            <a href="{{ route('home') }}" style="color: #666; text-decoration: none; font-weight: 600;">
                <i class="fas fa-arrow-left"></i> হোম পেজে ফিরুন
            </a>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script>
        function downloadCard() {
            const card = document.getElementById('reunion-card');
            const downloadBtn = document.getElementById('downloadBtn');

            downloadBtn.disabled = true;
            downloadBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> প্রসেসিং হচ্ছে...';

            html2canvas(card, {
                scale: 3, 
                backgroundColor: '#ffffff',
                useCORS: true,
                logging: false,
                borderRadius: 24
            }).then(canvas => {
                const link = document.createElement('a');
                link.download = 'Reunion-Card-{{ $registration->reg_no }}.png';
                link.href = canvas.toDataURL('image/png', 1.0);
                link.click();

                downloadBtn.disabled = false;
                downloadBtn.innerHTML = '<i class="fas fa-download"></i> কার্ড ডাউনলোড';
            }).catch(err => {
                console.error('Download failed:', err);
                alert('কার্ড ডাউনলোড করতে সমস্যা হয়েছে। দয়া করে আবার চেষ্টা করুন।');
                downloadBtn.disabled = false;
                downloadBtn.innerHTML = '<i class="fas fa-download"></i> কার্ড ডাউনলোড';
            });
        }
    </script>
@endsection
