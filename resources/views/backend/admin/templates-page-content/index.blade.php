@extends('backend.admin.layouts.app')

@section('title', 'Templates Page Content')

@section('content')
<div class="container-fluid mt-5 p-0">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">Templates Page Content</h1>
                    <p class="text-muted mb-0">Manage content sections for the templates page</p>
                </div>
            </div>

            <div class="card shadow">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Section</th>
                                    <th>Items</th>
                                    <th>Last Updated</th>
                                    <th width="120">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($contents as $section => $items)
                                <tr>
                                    <td>
                                        <h6 class="mb-1">{{ ucfirst(str_replace('_', ' ', $section)) }}</h6>
                                        <small class="text-muted">{{ $items->count() }} items</small>
                                    </td>
                                    <td>
                                        @foreach($items->take(3) as $item)
                                            <span class="badge bg-secondary me-1">{{ $item->key }}</span>
                                        @endforeach
                                        @if($items->count() > 3)
                                            <span class="text-muted">+{{ $items->count() - 3 }} more</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $items->first()->updated_at->format('M d, Y H:i') }}</small>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.templates-page-content.edit', $section) }}" class="btn btn-primary btn-sm">
                                            <i class="bi bi-pencil me-1"></i>Edit
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection