@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                <h6>Global Module Management (Add-ons)</h6>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-0">
                    <table class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Module Name</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Description</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Active Schools</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Configuration</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                                <th class="text-secondary opacity-7"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($modules as $module)
                                <tr>
                                    <td>
                                        <div class="d-flex px-3 py-1">
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm">{{ $module->name }}</h6>
                                                <p class="text-xs text-secondary mb-0 border-radius-md px-1 py-0 d-inline-block">{{ $module->slug }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <p class="text-xs font-weight-bold mb-0 text-wrap" style="max-width: 250px;">{{ Str::limit($module->description, 50) }}</p>
                                    </td>
                                    <td class="align-middle text-center text-sm">
                                        <span class="badge badge-sm bg-gradient-info">{{ $module->schools_count }} Schools</span>
                                    </td>
                                    <td class="align-middle text-center">
                                        <p class="text-xs font-weight-bold mb-0">v{{ $module->version }}</p>
                                        @if($module->is_beta)
                                            <span class="badge badge-sm bg-gradient-warning" style="font-size: 0.6rem;">BETA</span>
                                        @endif
                                    </td>
                                    <td class="align-middle text-center text-sm">
                                        @if($module->status === 'active')
                                            <span class="badge badge-sm bg-gradient-success">Enabled</span>
                                        @else
                                            <span class="badge badge-sm bg-gradient-secondary">Disabled</span>
                                        @endif
                                    </td>
                                    <td class="align-middle">
                                        <a href="{{ route('superadmin.modules.edit', $module) }}" class="btn btn-link text-secondary mb-0">
                                            <i class="fas fa-edit text-xs"></i> Edit
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <p class="text-secondary text-sm mb-0">No modules found. Please run database seeders.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer px-4 pb-0 pt-0">
                {{ $modules->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
