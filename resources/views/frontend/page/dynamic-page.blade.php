@extends('frontend.layout.app')

@push('head')
    @if($page->meta_title)
    <title>@yield('title', ($page->meta_title ?? 'talent-Hub - AI Resume Builder, Job Marketplace & LMS'))</title>
    @endif
    @if($page->meta_description)
        <meta name="description" content="{{ $page->meta_description }}">
    @endif
    @if($page->meta_keywords)
        <meta name="keywords" content="{{ $page->meta_keywords }}">
    @endif
    @if($page->canonical_url)
        <link rel="canonical" href="{{ $page->canonical_url }}">
    @endif
    @if($page->meta_image)
        <meta property="og:image" content="{{ $page->meta_image }}">
    @endif
@endpush

@section('content')
<section class="banner-section section-bg-1 p-4">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('frontend.index') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $page->title }}</li>
                    </ol>
                </nav>
            </div> 
        </div>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-content" style="color: #333; line-height: 1.6;">
                    {!! $page->body !!}
                </div>
            </div>
        </div>
    </div>
</section>
@endsection