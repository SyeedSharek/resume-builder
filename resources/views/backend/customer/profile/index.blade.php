@extends('backend.customer.layouts.app')

@section('content')
<div class="container">
    <h1>My Profile</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <ul class="nav nav-tabs" id="profileTabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="basic-tab" data-toggle="tab" href="#basic" role="tab">Basic</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="experience-tab" data-toggle="tab" href="#experience" role="tab">Experience</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="education-tab" data-toggle="tab" href="#education" role="tab">Education</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="skills-tab" data-toggle="tab" href="#skills" role="tab">Skills</a>
        </li>
    </ul>

    <div class="tab-content mt-3">
        <div class="tab-pane fade show active" id="basic" role="tabpanel">
            @include('backend.customer.profile.partials.basic-form')
        </div>

        <div class="tab-pane fade" id="experience" role="tabpanel">
            @include('backend.customer.profile.partials.experience-form')
        </div>

        <div class="tab-pane fade" id="education" role="tabpanel">
            @include('backend.customer.profile.partials.education-form')
        </div>

        <div class="tab-pane fade" id="skills" role="tabpanel">
            @include('backend.customer.profile.partials.skills-form')
        </div>
    </div>
</div>
@endsection