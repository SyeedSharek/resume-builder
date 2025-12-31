<div style="width: 842px; background-color: white; margin: 0 auto; box-shadow: 0 2px 10px rgba(0,0,0,0.1); padding: 60px;">
    <!-- Header -->
    <div style="margin-bottom: 50px;">
        <h1 style="font-size: 28px; font-weight: 300; margin: 0 0 5px 0; color: #333; letter-spacing: 1px;">{{ $resume->first_name }} {{ $resume->last_name }}</h1>
        <p style="font-size: 14px; margin: 0 0 20px 0; color: #666; text-transform: uppercase; letter-spacing: 2px;">{{ $resume->resumeExperiences->first()->job_title ?? 'Professional' }}</p>
        <div style="height: 1px; background: #ddd; margin: 20px 0;"></div>
        <div style="font-size: 13px; color: #666; line-height: 1.8;">
            {{ $resume->email }} @if($resume->phone)• {{ $resume->phone }}@endif @if($resume->address)• {{ $resume->address }}@endif
        </div>
    </div>

    @if($resume->summary)
    <div style="margin-bottom: 40px;">
        <h2 style="font-size: 14px; font-weight: 600; color: #333; margin: 0 0 15px 0; text-transform: uppercase; letter-spacing: 1px;">Profile</h2>
        <p style="font-size: 14px; line-height: 1.7; color: #555; margin: 0;">{{ $resume->summary }}</p>
    </div>
    @endif

    @if($resume->resumeExperiences->count() > 0)
    <div style="margin-bottom: 40px;">
        <h2 style="font-size: 14px; font-weight: 600; color: #333; margin: 0 0 20px 0; text-transform: uppercase; letter-spacing: 1px;">Experience</h2>
        @foreach($resume->resumeExperiences as $experience)
        <div style="margin-bottom: 30px;">
            <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 5px;">
                <h3 style="margin: 0; font-size: 15px; color: #333; font-weight: 500;">{{ $experience->job_title }}</h3>
                <span style="font-size: 12px; color: #999;">{{ $experience->start_date ? $experience->start_date->format('M Y') : '' }} - {{ $experience->is_current ? 'Present' : ($experience->end_date ? $experience->end_date->format('M Y') : '') }}</span>
            </div>
            <p style="margin: 0 0 8px 0; font-size: 13px; color: #666; font-style: italic;">{{ $experience->company_name }}</p>
            @if($experience->description)
            <p style="font-size: 13px; line-height: 1.6; color: #555; margin: 0;">{{ $experience->description }}</p>
            @endif
        </div>
        @endforeach
    </div>
    @endif

    <div style="display: flex; gap: 60px;">
        <div style="flex: 1;">
            @if($resume->resumeEducations->count() > 0)
            <div style="margin-bottom: 30px;">
                <h2 style="font-size: 14px; font-weight: 600; color: #333; margin: 0 0 15px 0; text-transform: uppercase; letter-spacing: 1px;">Education</h2>
                @foreach($resume->resumeEducations as $education)
                <div style="margin-bottom: 15px;">
                    <h3 style="margin: 0 0 3px 0; font-size: 14px; color: #333; font-weight: 500;">{{ $education->degree }}</h3>
                    <p style="margin: 0 0 3px 0; font-size: 13px; color: #666; font-style: italic;">{{ $education->institution }}</p>
                    <span style="font-size: 12px; color: #999;">{{ $education->start_date ? $education->start_date->format('Y') : '' }} - {{ $education->is_current ? 'Present' : ($education->end_date ? $education->end_date->format('Y') : '') }}</span>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        <div style="flex: 1;">
            @if($resume->resumeSkills->count() > 0)
            <div>
                <h2 style="font-size: 14px; font-weight: 600; color: #333; margin: 0 0 15px 0; text-transform: uppercase; letter-spacing: 1px;">Skills</h2>
                <div style="line-height: 1.8;">
                    @foreach($resume->resumeSkills as $skill)
                    <span style="font-size: 13px; color: #555;">{{ $skill->name }}@if(!$loop->last), @endif</span>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>