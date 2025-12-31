@extends('backend.admin.layouts.app')

@section('title', 'SEO & Analytics Settings')

@section('content')
<div class="container-fluid mt-5 p-5">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="bi bi-graph-up me-2"></i>SEO & Analytics Settings</h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('admin.settings.seo-analytics.update', 1) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="meta_title" class="form-label">Meta Title</label>
                            <input type="text" class="form-control" id="meta_title" name="meta_title" 
                                   value="{{ $settings['meta_title'] ?? '' }}" maxlength="60">
                            <small class="text-muted">Recommended: 50-60 characters</small>
                        </div>

                        <div class="mb-3">
                            <label for="meta_description" class="form-label">Meta Description</label>
                            <textarea class="form-control" id="meta_description" name="meta_description" rows="3" maxlength="160">{{ $settings['meta_description'] ?? '' }}</textarea>
                            <small class="text-muted">Recommended: 150-160 characters</small>
                        </div>

                        <div class="mb-3">
                            <label for="meta_keywords" class="form-label">Meta Keywords</label>
                            <input type="text" class="form-control" id="meta_keywords" name="meta_keywords" 
                                   value="{{ $settings['meta_keywords'] ?? '' }}">
                            <small class="text-muted">Separate keywords with commas</small>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="google_analytics_id" class="form-label">Google Analytics ID</label>
                                    <input type="text" class="form-control" id="google_analytics_id" name="google_analytics_id" 
                                           value="{{ $settings['google_analytics_id'] ?? '' }}" placeholder="GA-XXXXXXXXX">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="google_tag_manager_id" class="form-label">Google Tag Manager ID</label>
                                    <input type="text" class="form-control" id="google_tag_manager_id" name="google_tag_manager_id" 
                                           value="{{ $settings['google_tag_manager_id'] ?? '' }}" placeholder="GTM-XXXXXXX">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="robots_txt_content" class="form-label">Robots.txt Content</label>
                            <textarea class="form-control" id="robots_txt_content" name="robots_txt_content" rows="5">{{ $settings['robots_txt_content'] ?? '' }}</textarea>
                            <small class="text-muted">Define crawling rules for search engines</small>
                        </div>

                        <div class="mb-3">
                            <label for="sitemap_url" class="form-label">Sitemap URL</label>
                            <input type="url" class="form-control" id="sitemap_url" name="sitemap_url" 
                                   value="{{ $settings['sitemap_url'] ?? '' }}" placeholder="/sitemap.xml">
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-2"></i>Update Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection