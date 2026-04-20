@extends('layouts.app')

@section('title', 'হোম — শতবর্ষ পুনর্মিলনী ২০২৬')

@section('styles')
    <style>
        .hero-section {
            background: linear-gradient(rgba(11, 93, 59, 0.85), rgba(11, 93, 59, 0.85)), url('{{ $heroImage }}');
            background-size: cover;
            background-position: center;
            min-height: 550px;
            display: flex;
            align-items: center;
            text-align: center;
            color: white;
            padding: 60px 0;
        }

        @media(max-width: 768px) {
            .hero-section {
                min-height: 400px;
                padding: 40px 0;
            }

            .hero-content h1 {
                font-size: 1.8rem;
                padding: 0 10px;
            }

            .hero-content p {
                font-size: 1.1rem;
            }
        }

        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            text-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }

        .hero-content p {
            font-size: 1.5rem;
            opacity: 0.9;
            margin-bottom: 40px;
        }

        /* Countdown */
        .countdown-section {
            background: #f0f7f3;
            padding: 50px 0;
            text-align: center;
        }

        .countdown-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 25px;
        }

        .countdown-wrap {
            display: flex;
            justify-content: center;
            gap: 20px;
        }

        .countdown-item {
            background: white;
            padding: 20px 10px;
            min-width: 100px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.05);
        }

        .countdown-item span {
            display: block;
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary);
        }

        .countdown-item label {
            font-size: 14px;
            color: #777;
            text-transform: uppercase;
            font-weight: 600;
        }

        /* Sections */
        .about-school {
            padding: 80px 0;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-top: 50px;
        }

        .info-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            border: 1px solid var(--border);
            transition: transform 0.3s;
        }

        .info-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary-light);
        }

        .info-card h3 {
            color: var(--primary);
            margin-bottom: 15px;
            font-weight: 800;
        }

        @media(max-width: 768px) {
            .hero-content h1 {
                font-size: 2.2rem;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .countdown-wrap {
                gap: 10px;
                flex-wrap: wrap;
            }

            .countdown-item {
                min-width: 70px;
                padding: 10px 5px;
            }

            .countdown-item span {
                font-size: 1.5rem;
            }
        }
    </style>
@endsection

@section('content')
    <!-- Hero -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <h1>দক্ষিণ শ্রীপুর কুশলিয়া উচ্চ মাধ্যমিক বিদ্যালয়</h1>
                <p>শতবর্ষ পুনর্মিলনী — Reunion 2026</p>
                <a href="{{ route('register.form') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-graduation-cap"></i> Registration for 2026 Reunion
                </a>
            </div>
        </div>
    </section>
    
    @if($showNotice)
    <section class="notice-section" style="background: #fff9e6; border-bottom: 1px solid #ffecb3; padding: 25px 0;">
        <div class="container">
            <div class="notice-wrap" style="display: flex; align-items: center; justify-content: space-between; gap: 20px; flex-wrap: wrap;">
                <div style="display: flex; align-items: center; gap: 20px; flex: 1; min-width: 300px;">
                    <div style="width: 60px; height: 60px; background: #ffc107; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; color: white; box-shadow: 0 4px 10px rgba(255,193,7,0.3);">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <div>
                        <h4 style="margin: 0 0 5px; color: #856404; font-weight: 800; font-size: 20px;">{{ $notice['title'] }}</h4>
                        <p style="margin: 0; color: #92700e; font-size: 16px; font-weight: 500;">{{ $notice['content'] }}</p>
                    </div>
                </div>
                <div class="notice-cta">
                    <a href="{{ $notice['cta_link'] }}" class="btn btn-primary btn-lg" style="background: #f59f00; border-color: #f59f00; border-radius: 50px; padding: 12px 35px; box-shadow: 0 5px 15px rgba(245,159,0,0.3);">
                        {{ $notice['cta_text'] }}
                    </a>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- Countdown -->
    <section class="countdown-section">
        <div class="container">
            <h2 class="countdown-title">Countdown to Reunion 2026</h2>
            <div class="countdown-wrap" id="countdown">
                <div class="countdown-item"><span id="days">00</span><label>Days</label></div>
                <div class="countdown-item"><span id="hours">00</span><label>Hours</label></div>
                <div class="countdown-item"><span id="minutes">00</span><label>Minutes</label></div>
                <div class="countdown-item"><span id="seconds">00</span><label>Seconds</label></div>
            </div>
        </div>
    </section>

    <!-- About -->
    <section class="about-school">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <div style="padding-right: 40px;">
                        <h2 class="section-title">আমাদের বিদ্যালয়</h2>
                        <p style="font-size: 18px; line-height: 1.8; color: #444; margin-bottom: 20px;">
                            <strong>দক্ষিণ শ্রীপুর কুশলিয়া উচ্চ মাধ্যমিক বিদ্যালয়</strong> অঞ্চলের একটি ঐতিহ্যবাহী,
                            সুনামধন্য ও গৌরবময় শিক্ষা প্রতিষ্ঠান। এই প্রতিষ্ঠানটি দীর্ঘ ১০০ বছর ধরে অগণিত মেধাবী শিক্ষার্থী
                            গড়ে তুলে সমাজ ও রাষ্ট্রের বিভিন্ন ক্ষেত্রে গুরুত্বপূর্ণ অবদান রেখে চলেছে।
                        </p>
                        <p style="font-size: 17px; line-height: 1.8; color: #555;">
                            বিদ্যালয়ের প্রাক্তন শিক্ষার্থীদের স্মৃতি, বন্ধুত্ব ও আত্মিক সম্পর্ককে নতুন করে জাগ্রত করার
                            লক্ষ্যে এই শতবর্ষ পুনর্মিলন আয়োজন করা হয়েছে। এই মিলনমেলার মাধ্যমে পুরোনো দিনের স্মৃতিচারণা,
                            শিক্ষক-শিক্ষার্থীদের পুনর্মিলন এবং প্রজন্মের পর প্রজন্মের মধ্যে সৌহার্দ্য ও ঐক্য আরও সুদৃঢ় হবে।
                        </p>
                    </div>
                </div>
                <div class="col-md-5">
                    <img src="{{ $schoolImage }}" alt="School Photo"
                        style="width:100%; height: 350px; object-fit: cover; border-radius: 20px; box-shadow: 0 15px 40px rgba(0,0,0,0.12);">
                </div>
            </div>

            <div class="info-grid">
                <!-- Reunion Info -->
                <div class="info-card">
                    <h3>Reunion Information</h3>
                    <p>📅 তারিখ: {{ $eventDateText }}</p>
                    <p>📍 স্থান: বিদ্যালয় মাঠ প্রাঙ্গণ</p>
                    <p>💰 রেজিস্ট্রেশন ফি: {{ $feeOthers }}-{{ $feeAlumni }} টাকা (জনপ্রতি)</p>
                    <div style="margin-top: 20px;">
                        <a href="{{ route('reunion') }}" class="btn btn-primary">Read More</a>
                    </div>
                </div>

                <!-- Story's Writing -->
                <div class="info-card">
                    <h3>Story's Writing</h3>
                    <p>বিদ্যালয়ের শতবর্ষ প্রতিষ্ঠাবার্ষিকী ও পুনর্মিলনী–২০২৬ উপলক্ষে প্রকাশিতব্য স্মারক ম্যাগাজিনের জন্য
                        বিদ্যালয়ের সকল প্রাক্তন শিক্ষার্থীদের নিকট থেকে স্মৃতিচারণ, প্রবন্ধ, গল্প, কবিতা ও শুভেচ্ছা বার্তা
                        আহ্বান করা হচ্ছে।</p>
                    <div style="margin-top: 20px;">
                        <a href="{{ route('memories') }}" class="btn btn-primary">Read More</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats -->
    <section class="stats-section"
        style="background: linear-gradient(135deg, var(--primary), var(--primary-light)); padding: 80px 0; position: relative; overflow: hidden;">
        <div
            style="position: absolute; width: 300px; height: 300px; background: rgba(255,255,255,0.05); border-radius: 50%; top: -100px; right: -50px;">
        </div>
        <div
            style="position: absolute; width: 200px; height: 200px; background: rgba(255,255,255,0.03); border-radius: 50%; bottom: -50px; left: -20px;">
        </div>

        <div class="container">
            <div class="stats-grid"
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px;">
                <!-- Card 1 -->
                <div class="stat-card"
                    style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2); border-radius: 24px; padding: 40px; color: white; transition: transform 0.3s ease;">
                    <div
                        style="width: 60px; height: 60px; background: rgba(255,255,255,0.2); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 1.5rem;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div style="font-size: 3.5rem; font-weight: 900; line-height: 1; margin-bottom: 10px;">
                        {{ $total_verified }}</div>
                    <div style="font-size: 1.1rem; font-weight: 500; opacity: 0.9;">যাচাইকৃত রেজিস্ট্রেশন</div>
                </div>

                <!-- Card 2 -->
                <div class="stat-card"
                    style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2); border-radius: 24px; padding: 40px; color: white; transition: transform 0.3s ease;">
                    <div
                        style="width: 60px; height: 60px; background: rgba(255,255,255,0.2); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 1.5rem;">
                        <i class="fas fa-users"></i>
                    </div>
                    <div style="font-size: 3.5rem; font-weight: 900; line-height: 1; margin-bottom: 10px;">
                        {{ $total_registrations }}</div>
                    <div style="font-size: 1.1rem; font-weight: 500; opacity: 0.9;">মোট আবেদনকারী</div>
                </div>

                <!-- Card 3 -->
                <div class="stat-card"
                    style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2); border-radius: 24px; padding: 40px; color: white; transition: transform 0.3s ease;">
                    <div
                        style="width: 60px; height: 60px; background: rgba(255,255,255,0.2); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 1.5rem;">
                        <i class="fas fa-history"></i>
                    </div>
                    <div style="font-size: 3.5rem; font-weight: 900; line-height: 1; margin-bottom: 10px;">১০০</div>
                    <div style="font-size: 1.1rem; font-weight: 500; opacity: 0.9;">গৌরবময় বছর</div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script>
        // Countdown Logic
        const targetDate = new Date("{{ $eventDate }}").getTime();

        function updateCountdown() {
            const now = new Date().getTime();
            const distance = targetDate - now;

            if (distance < 0) {
                document.getElementById("countdown").innerHTML = "Event Started";
                return;
            }

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById("days").innerText = days.toString().padStart(2, '0');
            document.getElementById("hours").innerText = hours.toString().padStart(2, '0');
            document.getElementById("minutes").innerText = minutes.toString().padStart(2, '0');
            document.getElementById("seconds").innerText = seconds.toString().padStart(2, '0');
        }

        setInterval(updateCountdown, 1000);
        updateCountdown();
    </script>
@endsection