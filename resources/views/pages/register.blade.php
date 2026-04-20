@extends('layouts.app')

@section('title', 'শতবর্ষ পুনর্মিলনী ২০২৬ — রেজিস্ট্রেশন ফরম')

@section('styles')
    <style>
        .registration-section {
            padding: 60px 0;
            background: #f8fbf9;
        }

        .form-container {
            max-width: 850px;
            margin: 0 auto;
            background: white;
            padding: 50px;
            border-radius: 20px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.08);
        }

        .form-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .form-header h2 {
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .form-section-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary);
            margin: 40px 0 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            font-weight: 700;
            color: #444;
            margin-bottom: 8px;
            font-size: 15px;
        }

        .form-control {
            width: 100%;
            padding: 12px 18px;
            border: 1.5px solid #e0e0e0;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s;
            outline: none;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(11, 93, 59, 0.08);
        }

        .form-control.is-invalid {
            border-color: #f56565 !important;
            background-color: #fffafb;
        }

        .error-msg {
            color: #e53e3e;
            font-size: 12px;
            font-weight: 600;
            margin-top: 5px;
            display: block;
        }

        /* Photo Upload */
        .photo-upload-container {
            position: relative;
            border: 2px dashed #cbd5e0;
            border-radius: 15px;
            background: #f7fafc;
            padding: 40px 20px;
            text-align: center;
            cursor: pointer;
        }

        .photo-upload-container.drag-over {
            border-color: var(--primary);
            background: #f0fdf4;
        }

        .photo-upload-icon {
            font-size: 2.5rem;
            color: #a0aec0;
            margin-bottom: 15px;
        }

        #photo-preview-wrap {
            display: none;
            position: relative;
            width: 150px;
            height: 150px;
            margin: 0 auto;
            border-radius: 50%;
            overflow: hidden;
            border: 4px solid white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        #photo-preview {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .remove-preview {
            position: absolute;
            top: 5px;
            right: 5px;
            background: #e53e3e;
            color: white;
            width: 25px;
            height: 25px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .payment-instruction-box {
            background: #fff9f0;
            border: 1px solid #ffe8cc;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
        }

        .payment-instruction-box h4 {
            color: #d97706;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .btn-submit {
            width: 100%;
            padding: 16px;
            font-size: 1.1rem;
            font-weight: 800;
            margin-top: 30px;
            background: linear-gradient(135deg, var(--primary), #16b36d);
            border: none;
            box-shadow: 0 10px 25px rgba(11, 93, 59, 0.25);
            color: white;
            border-radius: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s;
        }

        .btn-submit:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none !important;
        }

        .spinner {
            display: none;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, .3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .registration-type-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 25px;
        }

        .type-option {
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            padding: 15px;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
        }

        .type-option.active {
            border-color: var(--primary);
            background: #f0fdf4;
        }

        .type-option input {
            position: absolute;
            opacity: 0;
        }

        .type-option .title {
            font-weight: 800;
            display: block;
            margin-bottom: 5px;
            color: #111;
        }

        .type-option .price {
            font-size: 20px;
            color: var(--primary);
            font-weight: 900;
        }

        #sender-number-group {
            display: none;
        }

        @media(max-width: 768px) {

            .form-grid,
            .registration-type-grid {
                grid-template-columns: 1fr;
            }

            .form-container {
                padding: 30px 20px;
            }
        }

        /* Error Alert Styling */
        .error-alert {
            background: #fff5f5;
            border-left: 5px solid #f56565;
            color: #c53030;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 30px;
            animation: shake 0.4s ease-in-out;
        }

        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            25% {
                transform: translateX(-5px);
            }

            75% {
                transform: translateX(5px);
            }
        }
    </style>
@endsection

@section('content')
    <div class="page-header">
        <h1>রেজিস্ট্রেশন ফরম</h1>
        <p>দক্ষিণ শ্রীপুর কুশলিয়া উচ্চ মাধ্যমিক বিদ্যালয় — শতবর্ষ উদযাপন ২০২৬</p>
    </div>

    <section class="registration-section">
        <div class="container">
            <div class="form-container">
                <div class="form-header">
                    <h2>নিবন্ধন ফরম</h2>
                </div>

                @if ($errors->any())
                    <div class="error-alert">
                        <div style="font-weight: 800; margin-bottom: 10px; display: flex; align-items: center; gap: 8px;">
                            <i class="fas fa-exclamation-circle"></i> নিচের তথ্যগুলো সঠিকভবে পূরণ করুন:
                        </div>
                        <ul style="margin:0; padding-left:20px; font-size: 14px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form id="registrationForm" action="{{ route('register.store') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf

                    <div class="form-section-title">
                        <i class="fas fa-tag"></i> রেজিষ্ট্রেশনের ধরণ নির্বাচন করুন *
                    </div>

                    <div class="registration-type-grid">
                        <label class="type-option active" onclick="selectType('alumnus')">
                            <input type="radio" name="registration_type" value="alumnus" checked>
                            <span class="title">প্রাক্তন শিক্ষার্থী</span>
                            <span class="price">৳{{ $feeAlumni }} টাকা</span>
                        </label>
                        <label class="type-option" onclick="selectType('other')">
                            <input type="radio" name="registration_type" value="other">
                            <span class="title">পিতা-মাতা/স্ত্রী/সন্তান</span>
                            <span class="price">৳{{ $feeOthers }} টাকা</span>
                        </label>
                    </div>

                    <!-- Personal Information -->
                    <div class="form-section-title">
                        <i class="fas fa-user-circle"></i> ব্যক্তিগত তথ্য (Personal Information)
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label>সদস্যের নাম (বাংলায়) *</label>
                            <input type="text" name="name_bn" class="form-control @error('name_bn') is-invalid @enderror"
                                value="{{ old('name_bn') }}" required placeholder="উদাঃ আবদূর রহমান">
                            @error('name_bn') <span class="error-msg">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label>লিঙ্গ *</label>
                            <select name="gender" class="form-control @error('gender') is-invalid @enderror" required>
                                <option value="">নির্বাচন করুন</option>
                                <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>পুরুষ (Male)</option>
                                <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>মহিলা (Female)
                                </option>
                                <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>অন্যান্য (Other)
                                </option>
                            </select>
                            @error('gender') <span class="error-msg">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label>বর্তমান / স্থায়ী ঠিকানা *</label>
                        <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="3"
                            required placeholder="আপনার পূর্ণ ঠিকানা লিখুন">{{ old('address') }}</textarea>
                        @error('address') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label>রক্তের গ্রুপ *</label>
                            <select name="blood_group" class="form-control @error('blood_group') is-invalid @enderror"
                                required>
                                <option value="">নির্বাচন করুন</option>
                                @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bg)
                                    <option value="{{ $bg }}" {{ old('blood_group') == $bg ? 'selected' : '' }}>{{ $bg }}</option>
                                @endforeach
                            </select>
                            @error('blood_group') <span class="error-msg">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label>টি-শার্ট সাইজ *</label>
                            <select name="tshirt_size" class="form-control @error('tshirt_size') is-invalid @enderror"
                                required>
                                <option value="">নির্বাচন করুন</option>
                                @foreach(['S', 'M', 'L', 'XL', 'XXL', 'XXXL'] as $size)
                                    <option value="{{ $size }}" {{ old('tshirt_size') == $size ? 'selected' : '' }}>{{ $size }}
                                    </option>
                                @endforeach
                            </select>
                            @error('tshirt_size') <span class="error-msg">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label>সদস্যের ছবি (Member Photo) *</label>
                        <div id="dropZone" class="photo-upload-container @error('photo') is-invalid @enderror">
                            <input type="file" name="photo" id="photoInput" class="form-control" accept="image/*"
                                style="display:none;" @if(!old('name_bn')) required @endif>
                            <div id="uploadPlaceholder">
                                <div class="photo-upload-icon"><i class="fas fa-cloud-upload-alt"></i></div>
                                <div class="photo-upload-text">ছবি এখানে টেনে আনুন অথবা ক্লিক করুন</div>
                                <div class="photo-upload-hint">পাসপোর্ট সাইজের ছবি (Max 10MB)</div>
                            </div>
                            <div id="photo-preview-wrap">
                                <img id="photo-preview" src="#" alt="Preview">
                                <div class="remove-preview" id="removeBtn" title="ছবি পরিবর্তন করুন"><i
                                        class="fas fa-times"></i></div>
                            </div>
                        </div>
                        @error('photo') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>

                    <!-- Academic Information -->
                    <div class="form-section-title">
                        <i class="fas fa-graduation-cap"></i> শিক্ষা সংক্রান্ত তথ্য (Academic Information)
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label>প্রতিষ্ঠান থেকে সর্বশেষ শিক্ষাগত যোগ্যতা *</label>
                            <select name="latest_qualification"
                                class="form-control @error('latest_qualification') is-invalid @enderror" required>
                                <option value="">নির্বাচন করুন</option>
                                <option value="School" {{ old('latest_qualification') == 'School' ? 'selected' : '' }}>স্কুল
                                </option>
                                <option value="College" {{ old('latest_qualification') == 'College' ? 'selected' : '' }}>কলেজ
                                </option>
                            </select>
                            @error('latest_qualification') <span class="error-msg">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label>ব্যাচ (SSC/HSC Batch) *</label>
                            <input type="text" name="batch" class="form-control @error('batch') is-invalid @enderror"
                                value="{{ old('batch') }}" required placeholder="উদাঃ ২০২৪">
                            @error('batch') <span class="error-msg">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="form-section-title">
                        <i class="fas fa-phone"></i> যোগাযোগ এবং অন্যান্য (Contact & Others)
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label>মোবাইল নং *</label>
                            <input type="text" name="mobile" class="form-control @error('mobile') is-invalid @enderror"
                                value="{{ old('mobile') }}" required placeholder="01XXX-XXXXXX">
                            @error('mobile') <span class="error-msg">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label>ই-মেইল (ঐচ্ছিক)</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}" placeholder="example@mail.com">
                            @error('email') <span class="error-msg">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label>আপনার মন্তব্য</label>
                        <textarea name="remarks" class="form-control @error('remarks') is-invalid @enderror" rows="2"
                            placeholder="কিছু লিখতে চাইলে এখানে লিখুন">{{ old('remarks') }}</textarea>
                    </div>

                    <!-- Payment Information -->
                    <div class="form-section-title">
                        <i class="fas fa-money-check-alt"></i> পেমেন্ট তথ্য (Payment Details)
                    </div>

                    <div class="payment-instruction-box">
                        <h4 style="margin-bottom:15px; color:#d97706;">পেমেন্ট নির্দেশনা :</h4>
                        <div class="payment-row" style="margin-bottom:15px; font-size:15px;">
                            <strong>মোবাইল ব্যাংকিং:</strong> bKash / Nagad / Rocket এর মাধ্যমে
                            <span
                                style="background:var(--primary); color:white; padding:2px 8px; border-radius:5px; font-weight:700;">
                                {{ \App\Models\Setting::get('bkash_number', '+88 01712 203055') }}
                            </span> নাম্বারে টাকা পাঠান।
                        </div>
                        <div class="bank-info" style="border-top:1px dashed #ccc; padding-top:15px; font-size:14px;">
                            <strong>ব্যাংক একাউন্ট:</strong><br>
                            {{ \App\Models\Setting::get('bank_account_type', 'Islami Bank Bangladesh PLC') }}<br>
                            Account Name: <span
                                style="font-weight:700;">{{ \App\Models\Setting::get('bank_account_name', 'DAKSHIN SRIPUR KUSHLIA HIGHER SECONDARY SCHOOL') }}</span><br>
                            Account No: <span
                                style="font-weight:700; color:#0b5d3b;">{{ \App\Models\Setting::get('bank_account_no', '20507770232860116') }}</span><br>
                            Branch:
                            {{ \App\Models\Setting::get('bank_branch', '186-Kaligonj Br Satkhira (JIRONGACHA BAZAR)') }}
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label>পেমেন্ট মাধ্যম *</label>
                            <select name="payment_method" id="payment_method"
                                class="form-control @error('payment_method') is-invalid @enderror" required
                                onchange="toggleSenderNumber()">
                                <option value="bkash">bKash</option>
                                <option value="nagad">Nagad</option>
                                <option value="rocket">Rocket</option>
                                <option value="bank">Bank</option>
                            </select>
                        </div>
                        <div class="form-group" id="sender-number-group">
                            <label>যে নম্বর থেকে টাকা পাঠিয়েছেন *</label>
                            <input type="text" name="sender_number"
                                class="form-control @error('sender_number') is-invalid @enderror"
                                value="{{ old('sender_number') }}" placeholder="যে নম্বর থেকে টাকা গেছে">
                            @error('sender_number') <span class="error-msg">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label>Transaction ID (TrxID) লিখুন *</label>
                            <input type="text" name="payment_trx_id"
                                class="form-control @error('payment_trx_id') is-invalid @enderror"
                                value="{{ old('payment_trx_id') }}" required placeholder="উদাঃ 8N7S6D5F">
                            @error('payment_trx_id') <span class="error-msg">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn-submit" id="submitBtn">
                        <span id="btnText">নিবন্ধন সম্পন্ন করুন (Complete Registration)</span>
                        <div class="spinner" id="btnSpinner"></div>
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script>
        function selectType(type) {
            document.querySelectorAll('.type-option').forEach(opt => opt.classList.remove('active'));
            const input = document.querySelector(`input[name="registration_type"][value="${type}"]`);
            const activeOpt = input.parentElement;
            activeOpt.classList.add('active');
            input.checked = true;
        }

        function toggleSenderNumber() {
            const method = document.getElementById('payment_method').value;
            const group = document.getElementById('sender-number-group');
            const input = group.querySelector('input');
            if (['bkash', 'nagad', 'rocket'].includes(method)) {
                group.style.display = 'block';
                input.setAttribute('required', 'required');
            } else {
                group.style.display = 'none';
                input.removeAttribute('required');
            }
        }

        // Submit animation
        document.getElementById('registrationForm').addEventListener('submit', function (e) {
            const btn = document.getElementById('submitBtn');
            const text = document.getElementById('btnText');
            const spinner = document.getElementById('btnSpinner');

            btn.disabled = true;
            text.innerText = 'অপেক্ষা করুন... (Registering...)';
            spinner.style.display = 'block';
        });

        // Initialize state
        document.addEventListener('DOMContentLoaded', toggleSenderNumber);

        const dropZone = document.getElementById('dropZone');
        const photoInput = document.getElementById('photoInput');
        const previewWrap = document.getElementById('photo-preview-wrap');
        const previewImg = document.getElementById('photo-preview');
        const placeholder = document.getElementById('uploadPlaceholder');
        const removeBtn = document.getElementById('removeBtn');

        dropZone.addEventListener('click', () => photoInput.click());
        photoInput.addEventListener('change', function () { handleFiles(this.files); });
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(n => dropZone.addEventListener(n, e => { e.preventDefault(); e.stopPropagation(); }));
        ['dragenter', 'dragover'].forEach(n => dropZone.addEventListener(n, () => dropZone.classList.add('drag-over')));
        ['dragleave', 'drop'].forEach(n => dropZone.addEventListener(n, () => dropZone.classList.remove('drag-over')));
        dropZone.addEventListener('drop', e => { photoInput.files = e.dataTransfer.files; handleFiles(e.dataTransfer.files); });

        function handleFiles(files) {
            if (files.length > 0 && files[0].type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = e => { previewImg.src = e.target.result; placeholder.style.display = 'none'; previewWrap.style.display = 'block'; }
                reader.readAsDataURL(files[0]);
            }
        }
        removeBtn.addEventListener('click', e => { e.stopPropagation(); photoInput.value = ''; previewWrap.style.display = 'none'; placeholder.style.display = 'block'; });
    </script>
@endsection