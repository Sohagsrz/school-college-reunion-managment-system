@extends('layouts.app')

@section('title', 'শতবর্ষ পুনর্মিলনী ২০২৬')

@section('styles')
    <style>
        .reunion-section {
            padding: 60px 0;
        }

        .content-box {
            background: white;
            padding: 40px;
            border-radius: var(--radius);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.06);
            line-height: 1.8;
        }

        .reunion-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .reunion-header h1 {
            font-size: 2.2rem;
            color: var(--primary);
            font-weight: 800;
            margin-bottom: 10px;
        }

        .reunion-header h2 {
            font-size: 1.5rem;
            color: #555;
        }

        .budget-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        .budget-table th,
        .budget-table td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            text-align: center;
        }

        .budget-table th {
            background: #f8fbf9;
            color: var(--primary);
        }

        .schedule-wrap {
            margin-top: 40px;
        }

        .schedule-item {
            border-left: 4px solid var(--primary);
            padding-left: 20px;
            margin-bottom: 30px;
            position: relative;
        }

        .schedule-item::before {
            content: '';
            position: absolute;
            width: 12px;
            height: 12px;
            background: var(--primary);
            border-radius: 50%;
            left: -8px;
            top: 5px;
        }

        .schedule-time {
            font-weight: 800;
            color: var(--primary);
            font-size: 1.1rem;
        }
    </style>
@endsection

@section('content')
    <div class="page-header">
        <h1>পুনর্মিলনী অনুষ্ঠান সংক্রান্ত তথ্য</h1>
        <p>দক্ষিণ শ্রীপুর কুশলিয়া উচ্চ মাধ্যমিক বিদ্যালয় — শতবর্ষ উদযাপন</p>
    </div>

    <section class="reunion-section">
        <div class="container">
            <div class="content-box">
                <div class="reunion-header">
                    <h1>শতবর্ষ পুনর্মিলনী ২০২৬</h1>
                    <h2>দক্ষিণ শ্রীপুর কুশলিয়া উচ্চ মাধ্যমিক বিদ্যালয়</h2>
                </div>

                <div style="max-width: 800px; margin: 0 auto;">
                    <h3 style="text-align: center; text-decoration: underline; margin-bottom: 30px;"><strong>অনুষ্ঠান
                            সংক্রান্ত তথ্য</strong></h3>

                    <div
                        style="background: rgba(11,93,59,0.05); padding: 25px; border-radius: 12px; margin-bottom: 40px; border: 1px solid rgba(11,93,59,0.1); text-align: center;">
                        <span style="font-size: 1.2rem; font-weight: 800; color: var(--primary);">📅 তারিখ:
                            {{ $eventDateText }}</span><br>
                        <span style="font-size: 1rem; color: #555;">📍 স্থান: দক্ষিণ শ্রীপুর কুশলিয়া উচ্চ মাধ্যমিক
                            বিদ্যালয় মাঠ</span>
                    </div>

                    <h4>💰 রেজিস্ট্রেশন ফি (Registration Fee)</h4>
                    <ul style="margin-bottom: 20px; list-style: none; padding: 0;">
                        <li>✅ <strong>প্রাক্তন শিক্ষার্থী:</strong> {{ $feeAlumni }} টাকা</li>
                        <li>✅ <strong>পিতা-মাতা / স্ত্রী / সন্তান:</strong> {{ $feeOthers }} টাকা</li>
                    </ul>

                    <h4 style="margin-top: 30px;">🎁 উপহার সামগ্রী (Registration Kits & Gifts)</h4>
                    <table class="budget-table">
                        <thead>
                            <tr>
                                <th>ক্রমিক নং</th>
                                <th>উপহার সামগ্রী</th>
                                <th>নির্ধারিত মূল্য</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>১</td>
                                <td>জন প্রতি ১টি টি-শার্ট</td>
                                <td>২৫০ টাকা</td>
                            </tr>
                            <tr>
                                <td>২</td>
                                <td>জন প্রতি দুপুরের খাবার</td>
                                <td>২০০ টাকা</td>
                            </tr>
                            <tr>
                                <td>৩</td>
                                <td>ডেলিগেট কার্ড ও কলম</td>
                                <td>৫০ টাকা</td>
                            </tr>
                            <tr>
                                <td>৪</td>
                                <td>বিশেষ স্যুভেনির কি-রিং</td>
                                <td>৫০ টাকা</td>
                            </tr>
                            <tr>
                                <td>৫</td>
                                <td>আকর্ষণীয় ক্যাপ (Cap)</td>
                                <td>৫০ টাকা</td>
                            </tr>
                        </tbody>
                    </table>
                    <p
                        style="text-align: right; font-weight: 700; color: var(--primary); font-size: 1.1rem; margin-bottom: 5px;">
                        মোট কিট মূল্য: {{ $feeAlumni }} টাকা</p>
                    <p style="text-align: right; font-size: 13px; color: #666;">বিশেষ দ্রষ্টব্য: প্রাক্তন শিক্ষার্থীদের জন্য
                        উপহার সামগ্রীসহ {{ $feeAlumni }} টাকা এবং অন্যান্যদের জন্য {{ $feeOthers }} টাকা নির্ধারণ করা হয়েছে।</p>

                    <hr style="margin: 40px 0;">

                    <h3 style="text-align: center; text-decoration: underline; margin-bottom: 30px;"><strong>অনুষ্ঠান
                            সূচি</strong></h3>

                    <div class="schedule-wrap">
                        <h4>🌅 সকাল (Morning Session)</h4>
                        <div class="schedule-item">
                            <div class="schedule-time">০৮:০০ – ১০:০০</div>
                            <p>রেজিস্ট্রেশন কার্যক্রম ও নাস্তা বিতরণ</p>
                        </div>
                        <div class="schedule-item">
                            <div class="schedule-time">১০:০০ – ১০:৩০</div>
                            <p>জাতীয় সংগীত, জাতীয় পতাকা উত্তোলন ও অনুষ্ঠানের শুভ উদ্বোধন</p>
                        </div>
                        <div class="schedule-item">
                            <div class="schedule-time">১০:৩০ – ১১:৩০</div>
                            <p>আমন্ত্রিত অতিথিদের বক্তব্য ও প্রবীণ শিক্ষক সম্মাননা প্রদান</p>
                        </div>
                        <div class="schedule-item">
                            <div class="schedule-time">১১:৩০ – ১২:৩০</div>
                            <p>প্রাক্তন শিক্ষার্থীদের স্মৃতিচারণ ও গ্রুপ আড্ডা</p>
                        </div>

                        <h4>☀️ দুপুর ও বিকেল (Noon & Afternoon Session)</h4>
                        <div class="schedule-item">
                            <div class="schedule-time">১২:৩০ – ০২:০০</div>
                            <p>যোহরের নামাযের বিরতি ও মধ্যাহ্নভোজ (খাবার বিতরণ)</p>
                        </div>
                        <div class="schedule-item">
                            <div class="schedule-time">০২:০০ – ০৫:৩০</div>
                            <p>সাংস্কৃতিক প্রতিযোগিতা ও আনন্দ আয়োজন</p>
                        </div>
                        <div class="schedule-item">
                            <div class="schedule-time">০৫:৩০ – ০৬:৩০</div>
                            <p>মাগরিবের নামায ও চা-চক্রের বিরতি</p>
                        </div>

                        <h4>🌙 সন্ধ্যা ও রাত (Evening Session)</h4>
                        <div class="schedule-item">
                            <div class="schedule-time">০৬:৩০ – ০৭:৩০</div>
                            <p>ভিডিও ডকুমেন্টারি প্রদর্শন (প্রতিষ্ঠানের ইতিহাস ও শতবর্ষের পথচলা)</p>
                        </div>
                        <div class="schedule-item">
                            <div class="schedule-time">০৭:৩০ – ১০:০০</div>
                            <p>জমকালো সাংস্কৃতিক অনুষ্ঠান, র‍্যাফেল ড্র ও সমাপনী ভাষণ</p>
                        </div>
                    </div>

                    <div
                        style="background: rgba(240,165,0,0.1); padding: 20px; border-radius: 12px; margin-top: 40px; text-align: center;">
                        <p><strong>✨ আকর্ষণীয় আয়োজন:</strong> জমকাল র‍্যাফেল ড্র (Raffle Draw) এবং প্রখ্যাত শিল্পীদের
                            অংশগ্রহণে কনসার্ট।</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection