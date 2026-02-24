@extends('layouts.app')
@section('title', __('Language') . ' & ' . __('Settings'))

@push('styles')
<style>
:root {
    --lang-primary: #3D5EE1;
    --lang-success: #28a745;
}
.lang-card {
    border-radius: 14px;
    border: 2px solid #e8eeff;
    transition: .2s;
    cursor: pointer;
    position: relative;
    overflow: hidden;
}
.lang-card:hover { border-color: var(--lang-primary); box-shadow: 0 4px 16px rgba(61,94,225,.12); transform: translateY(-1px); }
.lang-card.active-lang { border-color: var(--lang-primary); background: linear-gradient(135deg,#eef0ff,#fff); }
.lang-card .rtl-badge { position: absolute; top: 8px; right: 8px; font-size: .65rem; background: #fd7e14; color: white; border-radius: 10px; padding: 1px 7px; font-weight: 700; }
.coverage-bar { height: 6px; border-radius: 3px; background: #e9ecef; overflow: hidden; margin-top: 4px; }
.coverage-fill { height: 100%; border-radius: 3px; }
.trans-table { font-size: .82rem; }
.trans-table th { background: #f8f9ff; font-size: .75rem; text-transform: uppercase; letter-spacing: .5px; }
.trans-table td:first-child { color: #888; font-family: monospace; font-size: .75rem; max-width: 180px; word-break: break-word; }
.custom-override { background: #fffdf0 !important; }
.locale-tab { border: none; background: none; padding: 8px 16px; border-radius: 8px; font-size: .85rem; transition: .15s; }
.locale-tab.active { background: var(--lang-primary); color: white; font-weight: 600; }
.locale-tab:not(.active):hover { background: #e8eeff; }
.flag { font-size: 1.1rem; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">🌐 {{ __('Language') }} & Translation Manager</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">{{ __('Dashboard') }}</a></li>
                <li class="breadcrumb-item active">{{ __('Language') }}</li>
            </ul>
        </div>
    </div>
</div>

@if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif
@if(session('error'))<div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif

{{-- LANGUAGE SELECTOR CARDS --}}
<div class="row g-3 mb-4">
    @foreach($supported as $code => $info)
    <div class="col-md-3 col-6">
        <form action="{{ route('language.switch') }}" method="POST">
            @csrf
            <input type="hidden" name="locale" value="{{ $code }}">
            <button type="submit" class="w-100 border-0 p-0 bg-transparent">
                <div class="lang-card p-3 text-start {{ $currentLocale === $code ? 'active-lang' : '' }}">
                    @if($info['rtl'])
                    <span class="rtl-badge">RTL</span>
                    @endif
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="flag">{{ $info['flag'] }}</span>
                        <div>
                            <div class="fw-bold">{{ $info['name'] }}</div>
                            <div class="text-muted small" style="font-family:sans-serif">{{ $info['native'] }}</div>
                        </div>
                        @if($currentLocale === $code)
                        <span class="badge bg-primary ms-auto">✓ Active</span>
                        @endif
                    </div>
                    {{-- COVERAGE BAR --}}
                    @if(isset($coverage[$code]))
                    <div class="mt-1">
                        <div class="d-flex justify-content-between" style="font-size:.7rem">
                            <span class="text-muted">Coverage</span>
                            <span class="fw-bold {{ $coverage[$code]>=80?'text-success':($coverage[$code]>=50?'text-warning':'text-danger') }}">{{ $coverage[$code] }}%</span>
                        </div>
                        <div class="coverage-bar">
                            <div class="coverage-fill" style="width:{{ $coverage[$code] }}%;background:{{ $coverage[$code]>=80?'#28a745':($coverage[$code]>=50?'#ffc107':'#dc3545') }}"></div>
                        </div>
                    </div>
                    @endif
                </div>
            </button>
        </form>
    </div>
    @endforeach
</div>

{{-- TRANSLATION EDITOR --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h5 class="mb-0 fw-bold">🏷️ Label Translation Editor</h5>
            <div class="small text-muted">{{ count($masterKeys) }} labels · Custom school overrides highlighted</div>
        </div>
        {{-- IMPORT / EXPORT --}}
        <div class="d-flex gap-2 flex-wrap align-items-center">
            <select id="exportLocale" class="form-select form-select-sm" style="width:auto">
                @foreach($supported as $code => $info)
                <option value="{{ $code }}" {{ $currentLocale === $code ? 'selected' : '' }}>{{ $info['flag'] }} {{ $info['name'] }}</option>
                @endforeach
            </select>
            <a id="exportBtn" href="{{ route('language.export', $currentLocale) }}" class="btn btn-outline-info btn-sm">
                <i class="fas fa-download me-1"></i>Export JSON
            </a>
            <button class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="fas fa-upload me-1"></i>Import JSON
            </button>
        </div>
    </div>

    {{-- LANGUAGE TABS --}}
    <div class="card-body border-bottom py-2">
        <div class="d-flex flex-wrap gap-1" id="localeTabs">
            @foreach($supported as $code => $info)
            <button class="locale-tab {{ $currentLocale === $code ? 'active' : '' }}"
                    onclick="switchLocaleTab('{{ $code }}', this)">
                {{ $info['flag'] }} {{ $info['name'] }}
                @if(isset($customOverrides[$code]) && $customOverrides[$code]->count())
                <span class="badge ms-1" style="background:#fd7e14;font-size:.65rem">{{ $customOverrides[$code]->count() }}</span>
                @endif
            </button>
            @endforeach
        </div>
    </div>

    {{-- TRANSLATION TABLE PER LOCALE --}}
    @foreach($supported as $code => $info)
    <div id="tab-{{ $code }}" class="locale-tab-content" style="{{ $currentLocale !== $code ? 'display:none' : '' }}">
        <form action="{{ route('language.save_custom') }}" method="POST">
            @csrf
            <input type="hidden" name="locale" value="{{ $code }}">

            {{-- RTL PREVIEW BANNER --}}
            @if($info['rtl'])
            <div class="alert alert-warning border-0 rounded-0 py-2 mb-0 d-flex align-items-center gap-2">
                <i class="fas fa-align-right fa-lg text-warning"></i>
                <strong>RTL Mode Active</strong> — The interface will automatically flip to right-to-left for {{ $info['native'] }}.
            </div>
            @endif

            <div class="card-body pb-2 pt-2">
                <div class="input-group input-group-sm mb-3" style="max-width:350px">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input type="text" class="form-control" placeholder="Filter labels..." id="filterInput-{{ $code }}" oninput="filterTable('{{ $code }}', this.value)">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover trans-table mb-0" id="transTable-{{ $code }}">
                    <thead>
                        <tr>
                            <th style="width:25%">#&nbsp;Key (English)</th>
                            <th style="width:30%">Default Translation</th>
                            <th style="width:35%">
                                🏫 School Override
                                <span class="badge bg-warning text-dark ms-1" style="font-size:.65rem">custom</span>
                            </th>
                            <th style="width:10%"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($masterKeys as $key)
                        @php
                            $defaultVal  = $translations[$code][$key] ?? ($translations['en'][$key] ?? $key);
                            $customVal   = isset($customOverrides[$code]) ? ($customOverrides[$code][$key] ?? null) : null;
                            $hasCustom   = $customVal !== null;
                        @endphp
                        <tr class="{{ $hasCustom ? 'custom-override' : '' }}" data-key="{{ strtolower($key) }}">
                            <td>
                                <code>{{ $key }}</code>
                                @if($hasCustom)<span class="badge ms-1" style="background:#fd7e14;font-size:.6rem">custom</span>@endif
                            </td>
                            <td {{ $info['rtl'] ? 'dir=rtl' : '' }} class="{{ $info['rtl'] ? 'text-end' : '' }}">
                                {{ $defaultVal }}
                            </td>
                            <td>
                                <input type="text"
                                       name="translations[{{ $key }}]"
                                       class="form-control form-control-sm {{ $hasCustom ? 'border-warning' : '' }}"
                                       value="{{ $customVal ?? '' }}"
                                       placeholder="{{ $defaultVal }}"
                                       {{ $info['rtl'] ? 'dir=rtl' : '' }}>
                            </td>
                            <td>
                                @if($hasCustom)
                                <form action="{{ route('language.delete_custom') }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="locale" value="{{ $code }}">
                                    <input type="hidden" name="key" value="{{ $key }}">
                                    <button class="btn btn-xs btn-sm bg-danger-light" title="Remove override"><i class="feather-trash" style="font-size:.8rem"></i></button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer text-end">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i>Save Custom Labels for {{ $info['name'] }}
                </button>
            </div>
        </form>
    </div>
    @endforeach
</div>

{{-- IMPORT MODAL --}}
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h6 class="modal-title"><i class="fas fa-upload me-2"></i>Import Translation JSON</h6>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="importForm" action="" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Target Language</label>
                        <select name="locale_for_import" class="form-select" onchange="updateImportAction(this)">
                            @foreach($supported as $code => $info)
                            <option value="{{ $code }}">{{ $info['flag'] }} {{ $info['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">JSON File</label>
                        <input type="file" name="json_file" class="form-control" accept=".json" required>
                        <div class="form-text">Must be a valid JSON file with key→value pairs matching the English keys.</div>
                    </div>
                    <div class="alert alert-warning py-2 small">
                        <i class="fas fa-exclamation-triangle me-1"></i>
                        This will <strong>overwrite</strong> the existing lang file for the selected language.
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button class="btn btn-success btn-sm"><i class="fas fa-upload me-1"></i>Import</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function switchLocaleTab(code, btn) {
    // Hide all tab contents
    document.querySelectorAll('.locale-tab-content').forEach(el => el.style.display = 'none');
    // Remove active from all tab buttons
    document.querySelectorAll('.locale-tab').forEach(el => el.classList.remove('active'));
    // Show selected
    document.getElementById('tab-' + code).style.display = 'block';
    btn.classList.add('active');
    // Update export button
    document.getElementById('exportBtn').href = '/language/export/' + code;
}

function filterTable(code, query) {
    const q = query.toLowerCase();
    document.querySelectorAll('#transTable-' + code + ' tbody tr').forEach(row => {
        const key = row.getAttribute('data-key') || '';
        row.style.display = key.includes(q) ? '' : 'none';
    });
}

function updateImportAction(sel) {
    const locale = sel.value;
    document.getElementById('importForm').action = '/language/import/' + locale;
}

// Set initial import action
document.addEventListener('DOMContentLoaded', function () {
    const sel = document.querySelector('[name="locale_for_import"]');
    if (sel) updateImportAction(sel);

    // Setup export locale select
    document.getElementById('exportLocale')?.addEventListener('change', function() {
        document.getElementById('exportBtn').href = '/language/export/' + this.value;
    });
});
</script>
@endpush
