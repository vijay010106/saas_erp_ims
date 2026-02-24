@php
    $priorityBorder = ['urgent'=>'#dc3545','high'=>'#fd7e14','normal'=>'#28a745'];
    $catBg          = ['academic'=>'#3D5EE120','exam'=>'#dc354520','fee'=>'#fd7e1420','holiday'=>'#28a74520','urgent'=>'#dc354530','circular'=>'#6f42c120','general'=>'#3D5EE110'];
    $border = $priorityBorder[$notice->priority] ?? '#28a745';
@endphp
<div class="notice-card p-3 mb-2 bg-white shadow-sm priority-{{ $notice->priority }} {{ $notice->is_pinned ? 'notice-pinned' : '' }}"
     style="border-left-color:{{ $border }}">
    <div class="d-flex gap-3 align-items-start">
        {{-- CATEGORY ICON --}}
        <div class="cat-icon" style="background:{{ $catBg[$notice->category] ?? '#3D5EE110' }}">
            <i class="{{ $notice->category_icon }}" style="color:{{ $border }}"></i>
        </div>

        <div class="flex-grow-1 min-w-0">
            <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
                <div>
                    <div class="fw-bold d-flex align-items-center gap-2">
                        {{ $notice->title }}
                        @if($notice->is_pinned)<i class="fas fa-thumbtack text-warning" title="Pinned"></i>@endif
                        @if($notice->is_expired)<span class="notice-badge bg-secondary">Expired</span>@endif
                    </div>
                    <div class="d-flex flex-wrap gap-1 mt-1">
                        <span class="notice-badge" style="background:{{ $border }};color:white">{{ ucfirst($notice->priority) }}</span>
                        <span class="notice-badge bg-light text-dark border">{{ ucfirst($notice->category) }}</span>
                        <span class="notice-badge bg-light text-dark border">{{ ucfirst($notice->target_audience) }}</span>
                    </div>
                </div>
                <div class="text-end flex-shrink-0">
                    <div class="small text-muted">📅 {{ $notice->published_at->format('d M Y') }}</div>
                    @if($notice->expires_at)
                    <div class="small {{ $notice->is_expired ? 'text-danger' : 'text-warning' }}">
                        ⏰ Expires: {{ $notice->expires_at->format('d M Y') }}
                    </div>
                    @endif
                    <div class="views-badge"><i class="fas fa-eye me-1"></i>{{ $notice->views }} views</div>
                </div>
            </div>

            <p class="small text-muted mb-1 mt-1" style="white-space:pre-line">{{ Str::limit($notice->content, 200) }}</p>

            @if($notice->attachment_path)
            <a href="{{ asset('storage/'.$notice->attachment_path) }}" target="_blank"
               class="btn btn-xs btn-sm bg-info-light me-1">
                <i class="fas fa-paperclip me-1"></i>{{ $notice->attachment_name }}
            </a>
            @endif
        </div>
    </div>

    {{-- ACTION BAR --}}
    <div class="d-flex gap-2 mt-2 pt-2 border-top align-items-center">
        <form action="{{ route('events.notices.destroy', $notice->id) }}" method="POST" class="d-inline">
            @csrf
            <input type="hidden" name="is_pinned" value="{{ $notice->is_pinned ? '0' : '1' }}">
        </form>
        <a href="{{ route('events.notices.edit', $notice->id) }}" class="btn btn-xs btn-sm bg-success-light">
            <i class="feather-edit me-1"></i>Edit
        </a>
        <form action="{{ route('events.notices.destroy', $notice->id) }}" method="POST" class="d-inline">
            @csrf @method('DELETE')
            <button class="btn btn-xs btn-sm bg-danger-light" onclick="return confirm('Delete this notice?')">
                <i class="feather-trash me-1"></i>Delete
            </button>
        </form>
        <span class="ms-auto text-muted" style="font-size:.68rem">ID: {{ substr($notice->id, 0, 8) }}</span>
    </div>
</div>
