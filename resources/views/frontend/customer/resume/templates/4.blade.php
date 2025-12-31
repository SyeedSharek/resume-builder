<div style="width: 842px; background-color: white; margin: 0 auto; box-shadow: 0 4px 20px rgba(0,0,0,0.1); padding: 50px;">
    <!-- Header -->
    <div style="text-align: center; margin-bottom: 40px; border-bottom: 3px solid #2c3e50; padding-bottom: 30px;">
        <h1 style="font-size: 32px; font-weight: 700; margin: 0 0 10px 0; color: #2c3e50; letter-spacing: 2px;">{{ strtoupper($resume->first_name . ' ' . $resume->last_name) }}</h1>
        <p style="font-size: 16px; margin: 0 0 15px 0; color: #7f8c8d; font-weight: 500;">{{ $resume->resumeExperiences->first()->job_title ?? 'Executive Professional' }}</p>
        <div style="display: flex; justify-content: center; gap: 30px; font-size: 14px; color: #34495e;">
            <span>{{ $resume->email }}</span>
            @if($resume->phone)<span>{{ $resume->phone }}</span>@endif
            @if($resume->address)<span>{{ $resume->address }}{{ $resume->city ? ', ' . $resume->city : '' }}</span>@endif
        </div>
    </div>

    @if($resume->summary)
    <div style="margin-bottom: 35px;">
        <h2 style="font-size: 18px; font-weight: 600; color: #2c3e50; margin: 0 0 15px 0; text-transform: uppercase; letter-spacing: 1px;">Executive Summary</h2>
        <p style="font-size: 15px; line-height: 1.7; color: #34495e; text-align: justify;">{{ $resume->summary }}</p>
    </div>
    @endif

    @if($resume->resumeExperiences->count() > 0)
    <div style="margin-bottom: 35px;">
        <h2 style="font-size: 18px; font-weight: 600; color: #2c3e50; margin: 0 0 20px 0; text-transform: uppercase; letter-spacing: 1px;">Professional Experience</h2>
        @foreach($resume->resumeExperiences as $experience)
        <div style="margin-bottom: 25px; padding: 20px; border-left: 4px solid #3498db; background: #f8f9fa;">
            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 8px;">
                <div>
                    <h3 style="margin: 0 0 5px 0; font-size: 16px; color: #2c3e50; font-weight: 600;">{{ $experience->job_title }}</h3>
                    <p style="margin: 0; font-size: 14px; color: #3498db; font-weight: 500;">{{ $experience->company_name }}</p>
                </div>
                <span style="font-size: 13px; color: #7f8c8d; font-weight: 500;">{{ $experience->start_date ? $experience->start_date->format('M Y') : '' }} - {{ $experience->is_current ? 'Present' : ($experience->end_date ? $experience->end_date->format('M Y') : '') }}</span>
            </div>
            @if($experience->description)
            <p style="font-size: 14px; line-height: 1.6; color: #34495e; margin: 0;">{{ $experience->description }}</p>
            @endif
        </div>
        @endforeach
    </div>
    @endif

    <div style="display: flex; gap: 40px;">
        <div style="flex: 1;">
            @if($resume->resumeEducations->count() > 0)
            <div style="margin-bottom: 30px;">
                <h2 style="font-size: 18px; font-weight: 600; color: #2c3e50; margin: 0 0 15px 0; text-transform: uppercase; letter-spacing: 1px;">Education</h2>
                @foreach($resume->resumeEducations as $education)
                <div style="margin-bottom: 15px;">
                    <h3 style="margin: 0 0 3px 0; font-size: 15px; color: #2c3e50; font-weight: 600;">{{ $education->degree }}</h3>
                    <p style="margin: 0 0 3px 0; font-size: 14px; color: #3498db;">{{ $education->institution }}</p>
                    <span style="font-size: 13px; color: #7f8c8d;">{{ $education->start_date ? $education->start_date->format('Y') : '' }} - {{ $education->is_current ? 'Present' : ($education->end_date ? $education->end_date->format('Y') : '') }}</span>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        <div style="flex: 1;">
            @if($resume->resumeSkills->count() > 0)
            <div>
                <h2 style="font-size: 18px; font-weight: 600; color: #2c3e50; margin: 0 0 15px 0; text-transform: uppercase; letter-spacing: 1px;">Core Competencies</h2>
                <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                    @foreach($resume->resumeSkills as $skill)
                    <span style="background: #34495e; color: white; padding: 6px 12px; border-radius: 4px; font-size: 13px; font-weight: 500;">{{ $skill->name }}</span>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>