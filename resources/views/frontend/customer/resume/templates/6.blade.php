<div style="width: 842px; background-color: white; margin: 0 auto; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
    <!-- Header -->
    <div style="background: #1a365d; color: white; padding: 40px 50px;">
        <h1 style="font-size: 30px; font-weight: 700; margin: 0 0 8px 0;">{{ $resume->first_name }} {{ $resume->last_name }}</h1>
        <p style="font-size: 16px; margin: 0 0 20px 0; opacity: 0.9;">{{ $resume->resumeExperiences->first()->job_title ?? 'Corporate Professional' }}</p>
        <div style="display: flex; gap: 25px; font-size: 14px; opacity: 0.8;">
            <span>✉ {{ $resume->email }}</span>
            @if($resume->phone)<span>☎ {{ $resume->phone }}</span>@endif
            @if($resume->address)<span>⌂ {{ $resume->address }}</span>@endif
        </div>
    </div>

    <div style="padding: 40px 50px;">
        @if($resume->summary)
        <div style="margin-bottom: 35px;">
            <h2 style="font-size: 16px; font-weight: 700; color: #1a365d; margin: 0 0 15px 0; text-transform: uppercase; border-bottom: 2px solid #1a365d; padding-bottom: 5px; display: inline-block;">Professional Summary</h2>
            <p style="font-size: 14px; line-height: 1.7; color: #4a5568; margin: 0;">{{ $resume->summary }}</p>
        </div>
        @endif

        @if($resume->resumeExperiences->count() > 0)
        <div style="margin-bottom: 35px;">
            <h2 style="font-size: 16px; font-weight: 700; color: #1a365d; margin: 0 0 20px 0; text-transform: uppercase; border-bottom: 2px solid #1a365d; padding-bottom: 5px; display: inline-block;">Professional Experience</h2>
            @foreach($resume->resumeExperiences as $experience)
            <div style="margin-bottom: 25px; border-left: 3px solid #e2e8f0; padding-left: 20px;">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 8px;">
                    <div>
                        <h3 style="margin: 0 0 3px 0; font-size: 15px; color: #1a365d; font-weight: 600;">{{ $experience->job_title }}</h3>
                        <p style="margin: 0; font-size: 14px; color: #2d3748; font-weight: 500;">{{ $experience->company_name }}</p>
                    </div>
                    <span style="font-size: 13px; color: #718096; font-weight: 500; background: #f7fafc; padding: 4px 8px; border-radius: 4px;">{{ $experience->start_date ? $experience->start_date->format('M Y') : '' }} - {{ $experience->is_current ? 'Present' : ($experience->end_date ? $experience->end_date->format('M Y') : '') }}</span>
                </div>
                @if($experience->description)
                <p style="font-size: 14px; line-height: 1.6; color: #4a5568; margin: 0;">{{ $experience->description }}</p>
                @endif
            </div>
            @endforeach
        </div>
        @endif

        <div style="display: flex; gap: 50px;">
            <div style="flex: 1;">
                @if($resume->resumeEducations->count() > 0)
                <div style="margin-bottom: 30px;">
                    <h2 style="font-size: 16px; font-weight: 700; color: #1a365d; margin: 0 0 15px 0; text-transform: uppercase; border-bottom: 2px solid #1a365d; padding-bottom: 5px; display: inline-block;">Education</h2>
                    @foreach($resume->resumeEducations as $education)
                    <div style="margin-bottom: 15px;">
                        <h3 style="margin: 0 0 3px 0; font-size: 14px; color: #1a365d; font-weight: 600;">{{ $education->degree }}</h3>
                        <p style="margin: 0 0 3px 0; font-size: 13px; color: #2d3748;">{{ $education->institution }}</p>
                        <span style="font-size: 12px; color: #718096;">{{ $education->start_date ? $education->start_date->format('Y') : '' }} - {{ $education->is_current ? 'Present' : ($education->end_date ? $education->end_date->format('Y') : '') }}</span>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            <div style="flex: 1;">
                @if($resume->resumeSkills->count() > 0)
                <div>
                    <h2 style="font-size: 16px; font-weight: 700; color: #1a365d; margin: 0 0 15px 0; text-transform: uppercase; border-bottom: 2px solid #1a365d; padding-bottom: 5px; display: inline-block;">Key Skills</h2>
                    <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                        @foreach($resume->resumeSkills as $skill)
                        <span style="background: #edf2f7; color: #2d3748; padding: 6px 12px; border-radius: 6px; font-size: 13px; font-weight: 500; border: 1px solid #e2e8f0;">{{ $skill->name }}</span>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>