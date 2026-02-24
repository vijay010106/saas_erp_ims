@extends('layouts.app')
@section('title', 'Event Photo Gallery')

@push('styles')
<style>
.gallery-wrap { columns: 4 200px; column-gap: 12px; }
@media(max-width:768px){ .gallery-wrap { columns: 2 150px; } }
.gallery-item { break-inside: avoid; margin-bottom: 12px; position: relative; border-radius: 10px; overflow: hidden; cursor: pointer; }
.gallery-item img { width: 100%; display: block; transition:.25s; }
.gallery-item:hover img { transform: scale(1.04); }
.gallery-overlay { position: absolute; inset: 0; background: linear-gradient(transparent 50%, rgba(0,0,0,.7)); opacity: 0; transition:.2s; display: flex; flex-direction: column; justify-content: flex-end; padding: 10px; }
.gallery-item:hover .gallery-overlay { opacity: 1; }
.gallery-overlay .caption { color: white; font-size: .75rem; }
.gallery-action { position: absolute; top: 6px; right: 6px; display: flex; gap: 4px; opacity: 0; transition:.2s; }
.gallery-item:hover .gallery-action { opacity: 1; }
.cover-badge { position: absolute; top: 6px; left: 6px; background: #3D5EE1; color: white; font-size: .6rem; padding: 2px 6px; border-radius: 10px; }
.album-header { border-left: 4px solid #3D5EE1; padding-left: 10px; }
.lightbox { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.92); z-index: 3000; align-items: center; justify-content: center; }
.lightbox.show { display: flex; }
.lightbox img { max-width: 90vw; max-height: 85vh; border-radius: 10px; object-fit: contain; }
.lightbox-nav { position: absolute; top: 50%; transform: translateY(-50%); background: rgba(255,255,255,.15); border: none; color: white; font-size: 1.5rem; padding: 10px 16px; border-radius: 8px; cursor: pointer; }
.lightbox-nav:hover { background: rgba(255,255,255,.3); }
.stat-box { border-radius: 12px; padding: 14px; color: white; text-align: center; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">📸 Event Photo Gallery</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('events.index') }}">Events</a></li>
                <li class="breadcrumb-item active">Gallery</li>
            </ul>
        </div>
        <div class="col-auto">
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#uploadModal">
                <i class="fas fa-upload me-1"></i> Upload Photos
            </button>
        </div>
    </div>
</div>

@if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif

{{-- STATS --}}
<div class="row g-3 mb-3">
    @foreach([
        ['Total Photos', $stats['total'],  '#3D5EE1', 'fas fa-images'],
        ['Albums',       $stats['albums'], '#28a745', 'fas fa-folder-open'],
        ['Events',       $stats['events'], '#fd7e14', 'fas fa-calendar'],
        ['Storage',      $stats['size'],   '#6f42c1', 'fas fa-hdd'],
    ] as [$lbl,$val,$clr,$icon])
    <div class="col-6 col-md-3">
        <div class="stat-box" style="background:linear-gradient(135deg,{{ $clr }},{{ $clr }}cc)">
            <i class="{{ $icon }} fa-lg mb-1 d-block"></i>
            <div class="fs-3 fw-bold">{{ $val }}</div>
            <div class="small opacity-75">{{ $lbl }}</div>
        </div>
    </div>
    @endforeach
</div>

{{-- EVENT FILTER --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="d-flex gap-2 align-items-center flex-wrap">
            <select name="event_id" class="form-select form-select-sm" style="max-width:280px" onchange="this.form.submit()">
                <option value="">All Events</option>
                @foreach($events as $ev)
                <option value="{{ $ev->id }}" {{ request('event_id')===$ev->id?'selected':'' }}>{{ $ev->title }}</option>
                @endforeach
            </select>
            @if(request('event_id'))
            <a href="{{ route('events.gallery') }}" class="btn btn-outline-secondary btn-sm">✕ All</a>
            @endif
        </form>
    </div>
</div>

@if($photos->isEmpty())
<div class="text-center py-5 text-muted">
    <i class="fas fa-images fa-3x mb-3 d-block opacity-25"></i>
    <h5>No photos yet</h5>
    <button class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#uploadModal">Upload First Photos →</button>
</div>
@else

{{-- GALLERY PER ALBUM --}}
@foreach($albums as $eventId => $albumPhotos)
@php $ev = $albumPhotos->first()->event; @endphp
<div class="mb-4">
    <div class="album-header d-flex justify-content-between align-items-center mb-2">
        <div>
            <h6 class="mb-0 fw-bold">{{ optional($ev)->title ?? 'General' }}</h6>
            <div class="small text-muted">{{ $albumPhotos->count() }} photo{{ $albumPhotos->count()>1?'s':'' }}</div>
        </div>
        @if($ev)
        <a href="{{ route('events.show', optional($ev)->id) }}" class="btn btn-outline-primary btn-sm">View Event</a>
        @endif
    </div>

    <div class="gallery-wrap">
        @foreach($albumPhotos as $photo)
        <div class="gallery-item" onclick="openLightbox('{{ $photo->url }}', '{{ addslashes($photo->caption ?? $photo->file_name) }}')">
            <img src="{{ $photo->url }}" alt="{{ $photo->caption ?? $photo->file_name }}" loading="lazy">
            @if($photo->is_cover)<div class="cover-badge">⭐ Cover</div>@endif
            <div class="gallery-overlay">
                <div class="caption">{{ $photo->caption ?? $photo->file_name }}</div>
                <div class="text-muted" style="font-size:.65rem;color:#ccc">{{ $photo->file_size_human }}</div>
            </div>
            <div class="gallery-action" onclick="event.stopPropagation()">
                @if(!$photo->is_cover)
                <form action="{{ route('events.photo.cover', $photo->id) }}" method="POST">
                    @csrf
                    <button class="btn btn-xs btn-sm btn-warning" title="Set cover">⭐</button>
                </form>
                @endif
                <form action="{{ route('events.photo.delete', $photo->id) }}" method="POST">
                    @csrf @method('DELETE')
                    <button class="btn btn-xs btn-sm btn-danger" onclick="return confirm('Delete?')" title="Delete">✕</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endforeach
@endif

{{-- LIGHTBOX --}}
<div class="lightbox" id="lightbox" onclick="closeLightbox()">
    <button class="lightbox-nav" style="left:16px" onclick="event.stopPropagation();prevPhoto()">‹</button>
    <div onclick="event.stopPropagation()" class="text-center">
        <img id="lightboxImg" src="" alt="">
        <div id="lightboxCaption" class="text-white mt-2 small"></div>
    </div>
    <button class="lightbox-nav" style="right:16px" onclick="event.stopPropagation();nextPhoto()">›</button>
    <button onclick="closeLightbox()" class="btn-close btn-close-white position-absolute top-0 end-0 m-3"></button>
</div>

{{-- UPLOAD MODAL --}}
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h6 class="modal-title"><i class="fas fa-upload me-2"></i>Upload Event Photos</h6>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('events.photo.upload') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Event <span class="text-danger">*</span></label>
                        <select name="event_id" class="form-select" required>
                            <option value="">Select Event...</option>
                            @foreach($events as $ev)
                            <option value="{{ $ev->id }}">{{ $ev->title }} ({{ $ev->start_date->format('d M Y') }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Photos <span class="text-danger">*</span></label>
                        <input type="file" name="photos[]" class="form-control" multiple accept="image/*" required>
                        <div class="form-text">Multiple files. Max 5MB each. JPEG, PNG, WebP accepted.</div>
                    </div>
                    <div id="modalPreview" class="d-flex flex-wrap gap-2 mt-2"></div>
                </div>
                <div class="modal-footer py-2">
                    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-upload me-1"></i>Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let allImages = [], currentIdx = 0;

document.addEventListener('DOMContentLoaded', function() {
    allImages = Array.from(document.querySelectorAll('.gallery-item img')).map(img => ({
        src: img.src, caption: img.alt
    }));

    document.querySelector('#uploadModal input[type=file]').addEventListener('change', function() {
        const p = document.getElementById('modalPreview');
        p.innerHTML = '';
        Array.from(this.files).slice(0, 8).forEach(f => {
            const r = new FileReader();
            r.onload = e => {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.style.cssText = 'width:60px;height:60px;object-fit:cover;border-radius:6px';
                p.appendChild(img);
            };
            r.readAsDataURL(f);
        });
    });
});

function openLightbox(src, caption) {
    currentIdx = allImages.findIndex(i => i.src === src);
    document.getElementById('lightboxImg').src = src;
    document.getElementById('lightboxCaption').textContent = caption;
    document.getElementById('lightbox').classList.add('show');
}
function closeLightbox() { document.getElementById('lightbox').classList.remove('show'); }
function prevPhoto() { currentIdx = (currentIdx - 1 + allImages.length) % allImages.length; updateLightbox(); }
function nextPhoto() { currentIdx = (currentIdx + 1) % allImages.length; updateLightbox(); }
function updateLightbox() {
    const img = allImages[currentIdx];
    document.getElementById('lightboxImg').src = img.src;
    document.getElementById('lightboxCaption').textContent = img.caption;
}
document.addEventListener('keydown', e => {
    if (!document.getElementById('lightbox').classList.contains('show')) return;
    if (e.key === 'ArrowLeft') prevPhoto();
    if (e.key === 'ArrowRight') nextPhoto();
    if (e.key === 'Escape') closeLightbox();
});
</script>
@endpush
