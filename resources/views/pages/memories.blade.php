@extends('layouts.app')

@section('title', 'স্মৃতি — ফটো গ্যালারি')

@section('styles')
<style>
    .memories-section { padding: 50px 0; }
    .gallery-grid {
        columns: 3 200px;
        column-gap: 20px;
    }
    .gallery-item {
        break-inside: avoid;
        margin-bottom: 20px;
        border-radius: var(--radius);
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        cursor: pointer;
        transition: transform 0.2s;
        position: relative;
    }
    .gallery-item:hover { transform: scale(1.02); }
    .gallery-item img {
        width: 100%;
        height: auto;
        display: block;
    }
    .gallery-item .overlay {
        position: absolute;
        bottom: 0; left: 0; right: 0;
        background: linear-gradient(to top, rgba(11,93,59,0.9), transparent);
        color: white;
        padding: 16px;
        transform: translateY(100%);
        transition: transform 0.2s;
    }
    .gallery-item:hover .overlay { transform: translateY(0); }
    .gallery-item .overlay .title { font-weight: 700; font-size: 14px; }
    .gallery-item .overlay .year { font-size: 12px; opacity: 0.8; }

    .no-memories { text-align: center; padding: 80px; color: var(--text-muted); }

    .upload-btn-wrap {
        text-align: center;
        margin-bottom: 40px;
    }
    .btn-upload {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: var(--primary);
        color: white;
        padding: 14px 28px;
        border-radius: 50px;
        font-weight: 700;
        box-shadow: 0 10px 25px rgba(11,93,59,0.2);
        transition: all 0.3s;
    }
    .btn-upload:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 30px rgba(11,93,59,0.3);
        background: #16b36d;
    }

    /* Modal Styling */
    .modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.7);
        z-index: 10000;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .modal.active { display: flex; }
    .modal-content {
        background: white;
        width: 100%;
        max-width: 500px;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 25px 60px rgba(0,0,0,0.2);
        position: relative;
    }
    .modal-header {
        margin-bottom: 25px;
        text-align: center;
    }
    .modal-header h3 { font-size: 1.5rem; color: var(--primary); font-weight: 800; }
    .close-modal {
        position: absolute;
        right: 20px; top: 20px;
        font-size: 1.5rem;
        cursor: pointer;
        color: #999;
    }

    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; font-weight: 700; color: #444; margin-bottom: 8px; font-size: 14px; }
    .form-control {
        width: 100%;
        padding: 12px 18px;
        border: 1.5px solid #e0e0e0;
        border-radius: 10px;
        font-size: 14px;
        outline: none;
    }
    .form-control:focus { border-color: var(--primary); }

    /* Lightbox */
    .lightbox {
        display: none;
        position: fixed; inset: 0;
        background: rgba(0,0,0,0.92);
        z-index: 9999;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .lightbox.active { display: flex; }
    .lightbox img {
        max-width: 90%;
        max-height: 90vh;
        border-radius: var(--radius);
        object-fit: contain;
    }
    .lightbox-close {
        position: absolute;
        top: 20px; right: 20px;
        color: white;
        font-size: 2rem;
        cursor: pointer;
        background: rgba(255,255,255,0.1);
        width: 44px; height: 44px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>
@endsection

@section('content')
    <div class="page-header">
        <h1>স্মৃতি</h1>
        <p>পুরনো দিনের ছবি ও স্মৃতির সংকলন</p>
    </div>

    <section class="memories-section">
        <div class="container">
            
            <div class="upload-btn-wrap">
                <button class="btn btn-upload" onclick="openModal()">
                    <i class="fas fa-camera"></i> পুরনো স্মৃতি আপলোড করুন
                </button>
            </div>

            @if(session('success'))
                <div class="alert alert-success" style="background:#e6fffa; border-left:5px solid #38b2ac; padding:20px; border-radius:10px; margin-bottom:30px; text-align:center; font-weight:700;">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" style="background:#fff5f5; border-left:5px solid #f56565; padding:20px; border-radius:10px; margin-bottom:30px;">
                    <ul style="margin:0; padding-left:20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($memories->isEmpty())
                <div class="no-memories">
                    <i class="fas fa-images" style="font-size: 4rem; opacity: 0.3; display:block; margin-bottom: 16px;"></i>
                    <p>এখনো কোনো ছবি যুক্ত করা হয়নি।</p>
                </div>
            @else
                <div class="gallery-grid">
                    @foreach($memories as $memory)
                        <div class="gallery-item" onclick="openLightbox('{{ $memory->image_url }}')">
                            <img src="{{ $memory->image_url }}" alt="{{ $memory->title }}" loading="lazy">
                            <div class="overlay">
                                <div class="title">{{ $memory->title }}</div>
                                @if($memory->batch_year)
                                    <div class="year">{{ $memory->batch_year }} সাল</div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- Upload Modal -->
    <div class="modal" id="uploadModal">
        <div class="modal-content">
            <div class="close-modal" onclick="closeModal()">✕</div>
            <div class="modal-header">
                <h3>পুরনো স্মৃতি শেয়ার করুন</h3>
                <p style="font-size:14px; color:#666;">আপনার আপলোড করা ছবি এডমিন অনুমোদনের পর গ্যালারিতে দেখাবে।</p>
            </div>
            
            <form action="{{ route('memories.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label>ছবির শিরোনাম (Title) *</label>
                    <input type="text" name="title" class="form-control" placeholder="উদাঃ স্কুল পিকনিক ১৯৯৮" required>
                </div>
                
                <div class="form-group">
                    <label>সাল (Batch Year) *</label>
                    <input type="number" name="batch_year" class="form-control" placeholder="উদাঃ ১৯৯৮" required>
                </div>

                <div class="form-group">
                    <label>আপনার নাম *</label>
                    <input type="text" name="uploaded_by" class="form-control" placeholder="আপনার নাম লিখুন" required>
                </div>

                <div class="form-group">
                    <label>ছোট বর্ণনা (Description)</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="ছবির পেছনের গল্প..."></textarea>
                </div>

                <div class="form-group">
                    <label>ছবি সিলেক্ট করুন *</label>
                    <input type="file" name="photo" class="form-control" accept="image/*" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%; padding:14px; font-weight:800; border-radius:10px; margin-top:10px;">
                    জমা দিন (Submit Memory)
                </button>
            </form>
        </div>
    </div>

    <!-- Lightbox -->
    <div class="lightbox" id="lightbox" onclick="closeLightbox()">
        <div class="lightbox-close" onclick="closeLightbox()">✕</div>
        <img id="lightbox-img" src="" alt="">
    </div>
@endsection

@section('scripts')
<script>
function openModal() { document.getElementById('uploadModal').classList.add('active'); }
function closeModal() { document.getElementById('uploadModal').classList.remove('active'); }

function openLightbox(src) {
    document.getElementById('lightbox-img').src = src;
    document.getElementById('lightbox').classList.add('active');
}
function closeLightbox() {
    document.getElementById('lightbox').classList.remove('active');
}
document.addEventListener('keydown', e => { 
    if (e.key === 'Escape') {
        closeLightbox();
        closeModal();
    }
});
</script>
@endsection
