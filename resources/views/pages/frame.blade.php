@extends('layouts.app')

@section('title', 'শতবর্ষ পুনর্মিলনী ফটো ফ্রেম')

@section('styles')
    <style>
        .generator-wrap {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .generator-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            padding: 40px;
        }

        /* Round Frame Preview Area */
        .preview-container {
            position: relative;
            width: 100%;
            max-width: 500px;
            margin: 0 auto 40px;
            background: #f8f9fa;
            border-radius: 20px;
            padding: 30px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        #capture-area {
            width: 450px;
            height: 450px;
            aspect-ratio: 1 / 1;
            flex-shrink: 0;
            position: relative;
            border-radius: 50%;
            overflow: hidden;
            background: #eee;
            box-shadow: 0 0 0 10px white, 0 0 0 15px var(--primary), 0 0 0 20px #d4af37;
            margin: 20px;
        }

        #user-photo {
            position: absolute;
            top: 50%;
            left: 50%;
            cursor: move;
            transform-origin: center;
            user-select: none;
        }

        /* CSS Decorative Overlay */
        .frame-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            pointer-events: none;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            z-index: 10;
            border: 20px solid rgba(11, 93, 59, 0.4);
        }

        .frame-overlay::before {
            content: '';
            position: absolute;
            inset: -10px;
            border-radius: 50%;
            border: 4px solid #d4af37;
        }

        /* Top and Bottom Banners */
        .top-banner {
            width: 100%;
            padding: 30px 10px 15px;
            background: linear-gradient(to bottom, rgba(11, 93, 59, 0.8), transparent);
            color: white;
            text-align: center;
            z-index: 20;
        }

        .bottom-banner {
            width: 100%;
            padding: 15px 10px 35px;
            background: linear-gradient(to top, rgba(11, 93, 59, 0.9), transparent);
            color: white;
            text-align: center;
            z-index: 20;
        }

        .frame-school-name {
            font-size: 18px;
            font-weight: 800;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
            line-height: 1.2;
        }

        .frame-event-name {
            font-size: 26px;
            font-weight: 900;
            color: #f0a500;
            text-shadow: 0 2px 5px rgba(0, 0, 0, 0.8);
        }

        .frame-year {
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 2px;
            background: #d4af37;
            color: #1a1a2e;
            padding: 2px 15px;
            border-radius: 20px;
            display: inline-block;
            margin-top: 5px;
        }

        .controls-panel {
            background: #fdfdfd;
            border: 1px solid #eee;
            padding: 30px;
            border-radius: 20px;
            margin-top: 30px;
        }

        .control-row {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 20px;
        }

        .control-row label {
            min-width: 100px;
            font-weight: 600;
            font-size: 14px;
            color: #444;
        }

        .control-row input[type="range"] {
            flex: 1;
            accent-color: var(--primary);
        }

        .upload-btn-large {
            background: var(--bg);
            border: 2px dashed var(--primary);
            padding: 50px;
            text-align: center;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .upload-btn-large:hover {
            background: rgba(11, 93, 59, 0.05);
            border-style: solid;
        }
    </style>
@endsection

@section('content')
    <div class="page-header">
        <h1>অফিসিয়াল ফটো ফ্রেম</h1>
        <p>আপনার ছবিকে রাউন্ড ফ্রেমে সাজান এবং প্রোফাইল পিচার হিসেবে ব্যবহার করুন</p>
    </div>

    <div class="generator-wrap">
        <div class="generator-card">
            <!-- Step 1: Upload -->
            <div id="upload-step">
                <div class="upload-btn-large" onclick="document.getElementById('inputImage').click()">
                    <i class="fas fa-camera-retro" style="font-size: 3rem; color: var(--primary); margin-bottom: 15px;"></i>
                    <h2>একটি ছবি বাছাই করুন</h2>
                    <p>আপনার মোবাইল বা কম্পিউটার থেকে নিজের পছন্দমতো ছবি আপলোড দিন</p>
                    <input type="file" id="inputImage" accept="image/*" style="display:none">
                </div>
            </div>

            <!-- Step 2: Editor -->
            <div id="editor-step" style="display: none;">
                <div class="preview-container">
                    <div id="capture-area">
                        <img id="user-photo" src="" alt="User Photo">
                        <div class="frame-overlay">
                            <img src="{{ asset('images/logo.jpg') }}" alt="School Logo"
                                style="position: absolute;top: 22px;right: 94px;width: 60px;height: 60px;border-radius: 50%;border: 3px solid #d4af37;z-index: 30;box-shadow: 0 4px 10px rgba(0,0,0,0.3);">
                            <div class="top-banner">
                                <div class="frame-school-name" style="padding-right: 60px;">দক্ষিণ শ্রীপুর কুশলিয়া<br>উচ্চ
                                    মাধ্যমিক বিদ্যালয়</div>
                            </div>
                            <div class="bottom-banner" style="background: none; padding: 0;">
                                <img src="{{ asset('images/frame_bottom.png') }}" alt="Frame Bottom"
                                    style="width: 178px; left: 120px; display: block; position: absolute; bottom: -20px; margin-top: -10px;">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="controls-panel">
                    <div class="control-row">
                        <label>জুম (Zoom)</label>
                        <input type="range" id="zoom" min="0.1" max="2" step="0.01" value="1">
                    </div>
                    <div class="control-row">
                        <label>রোটেট (Rotate)</label>
                        <input type="range" id="rotate" min="0" max="360" step="1" value="0">
                    </div>
                    <div style="display: flex; gap: 10px; justify-content: center; margin-top: 20px;">
                        <button id="downloadBtn" class="btn btn-primary" style="padding: 15px 40px; font-size: 1.1rem;">
                            <i class="fas fa-check-circle"></i> ফ্রেম ডাউনলোড করুন
                        </button>
                        <button onclick="location.reload()" class="btn btn-outline">ছবি পরিবর্তন করুন</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
    <script>
        const inputImage = document.getElementById('inputImage');
        const userPhoto = document.getElementById('user-photo');
        const captureArea = document.getElementById('capture-area');
        const zoomInput = document.getElementById('zoom');
        const rotateInput = document.getElementById('rotate');

        let scale = 1;
        let rotation = 0;
        let posX = 0;
        let posY = 0;
        let isDragging = false;
        let startX, startY;

        inputImage.onchange = function (e) {
            const file = e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (event) {
                userPhoto.src = event.target.result;
                document.getElementById('upload-step').style.display = 'none';
                document.getElementById('editor-step').style.display = 'block';

                // Initial center
                userPhoto.onload = function () {
                    resetPhoto();
                };
            };
            reader.readAsDataURL(file);
        };

        function resetPhoto() {
            const parent = captureArea;
            const scaleW = parent.offsetWidth / userPhoto.naturalWidth;
            const scaleH = parent.offsetHeight / userPhoto.naturalHeight;
            scale = Math.max(scaleW, scaleH);
            zoomInput.value = scale;

            posX = 0;
            posY = 0;
            rotation = 0;
            rotateInput.value = 0;
            updateTransform();
        }

        function updateTransform() {
            userPhoto.style.transform = `translate(calc(-50% + ${posX}px), calc(-50% + ${posY}px)) rotate(${rotation}deg) scale(${scale})`;
        }

        zoomInput.oninput = function () {
            scale = parseFloat(this.value);
            updateTransform();
        };

        rotateInput.oninput = function () {
            rotation = parseInt(this.value);
            updateTransform();
        };

        // Dragging Logic
        captureArea.onmousedown = function (e) {
            isDragging = true;
            startX = e.clientX - posX;
            startY = e.clientY - posY;
            captureArea.style.cursor = 'grabbing';
        };

        window.onmousemove = function (e) {
            if (!isDragging) return;
            posX = e.clientX - startX;
            posY = e.clientY - startY;
            updateTransform();
        };

        window.onmouseup = function () {
            isDragging = false;
            captureArea.style.cursor = 'default';
        };

        // Touch Support
        captureArea.ontouchstart = function (e) {
            isDragging = true;
            startX = e.touches[0].clientX - posX;
            startY = e.touches[0].clientY - posY;
        };

        window.ontouchmove = function (e) {
            if (!isDragging) return;
            posX = e.touches[0].clientX - startX;
            posY = e.touches[0].clientY - startY;
            updateTransform();
        };

        window.ontouchend = function () {
            isDragging = false;
        };

        // Download Logic
        document.getElementById('downloadBtn').onclick = function () {
            const btn = this;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Rendering...';
            btn.disabled = true;

            html2canvas(document.querySelector("#capture-area"), {
                backgroundColor: null,
                useCORS: true,
                scale: 2, // High resolution
                borderRadius: '50%',
            }).then(canvas => {
                const link = document.createElement('a');
                link.download = 'reunion-profile-frame.png';
                link.href = canvas.toDataURL("image/png");
                link.click();

                btn.innerHTML = '<i class="fas fa-check-circle"></i> ফ্রেম ডাউনলোড করুন';
                btn.disabled = false;
            });
        };
    </script>
@endsection