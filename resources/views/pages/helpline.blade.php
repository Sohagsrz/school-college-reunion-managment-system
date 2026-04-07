@extends('layouts.app')

@section('title', 'হেল্পলাইন')

@section('styles')
<style>
    .helpline-section { padding: 50px 0; }
    .contacts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 20px;
    }
    .contact-card {
        background: white;
        border-radius: var(--radius);
        padding: 28px;
        box-shadow: var(--shadow);
        border-top: 4px solid var(--primary);
        transition: transform 0.2s;
    }
    .contact-card:hover { transform: translateY(-4px); }
    .contact-avatar {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: rgba(11,93,59,0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        color: var(--primary);
        margin-bottom: 16px;
    }
    .contact-name { font-size: 1.1rem; font-weight: 700; color: var(--text); margin-bottom: 4px; }
    .contact-designation { font-size: 13px; color: var(--text-muted); margin-bottom: 12px; }
    .contact-phone {
        display: flex;
        align-items: center;
        gap: 10px;
        background: rgba(11,93,59,0.06);
        padding: 12px 16px;
        border-radius: var(--radius-sm);
        text-decoration: none;
        color: var(--primary);
        font-weight: 700;
        font-size: 16px;
        font-family: monospace;
        transition: background 0.2s;
    }
    .contact-phone:hover { background: rgba(11,93,59,0.14); }
    .contact-area {
        margin-top: 10px;
        font-size: 12px;
        color: var(--text-muted);
    }
    .contact-social {
        margin-top: 12px;
        display: flex;
        gap: 8px;
    }
    .contact-social a {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #1877f2;
        color: white;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        text-decoration: none;
        font-weight: 600;
    }

    .helpline-notice {
        background: linear-gradient(135deg, rgba(11,93,59,0.06), rgba(22,179,109,0.04));
        border: 1.5px solid rgba(11,93,59,0.15);
        border-radius: var(--radius);
        padding: 24px;
        margin-bottom: 30px;
        display: flex;
        gap: 16px;
        align-items: flex-start;
    }
    .helpline-notice i { font-size: 2rem; color: var(--primary); flex-shrink: 0; }
    .helpline-notice p { color: var(--text); font-size: 15px; line-height: 1.7; }
</style>
@endsection

@section('content')
    <div class="page-header">
        <h1>হেল্পলাইন</h1>
        <p>যেকোনো সমস্যায় নিচের যেকোনো কমিটি সদস্যের সাথে যোগাযোগ করুন</p>
    </div>

    <section class="helpline-section">
        <div class="container">
            <div class="helpline-notice">
                <i class="fas fa-info-circle"></i>
                <p>রেজিস্ট্রেশন সংক্রান্ত যেকোনো সমস্যা, পেমেন্ট ইস্যু বা অন্যান্য প্রয়োজনে এই পৃষ্ঠার যেকোনো ব্যক্তির সাথে যোগাযোগ করুন।</p>
            </div>

            @if($contacts->isEmpty())
                <p style="text-align:center; color: var(--text-muted); padding: 60px;">কোনো হেল্পলাইন তথ্য এখনো যুক্ত করা হয়নি।</p>
            @else
                <div class="contacts-grid">
                    @foreach($contacts as $contact)
                        <div class="contact-card">
                            <div class="contact-avatar">
                                <i class="fas fa-user-tie"></i>
                            </div>
                            <div class="contact-name">{{ $contact->name }}</div>
                            @if($contact->designation)
                                <div class="contact-designation">{{ $contact->designation }}</div>
                            @endif
                            <a href="tel:{{ $contact->mobile }}" class="contact-phone">
                                <i class="fas fa-phone"></i> {{ $contact->mobile }}
                            </a>
                            @if($contact->area)
                                <div class="contact-area">📍 {{ $contact->area }}</div>
                            @endif
                            @if($contact->facebook_url)
                                <div class="contact-social">
                                    <a href="{{ $contact->facebook_url }}" target="_blank">
                                        <i class="fab fa-facebook-f"></i> Facebook
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
