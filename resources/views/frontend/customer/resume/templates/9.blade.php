<div style="width: 842px; background-color: white; margin: 0 auto; box-shadow: 0 4px 20px rgba(0,0,0,0.1); padding: 50px; font-family: 'Times New Roman', serif;">
    <!-- Header -->
    <div style="text-align: center; margin-bottom: 40px; border-bottom: 2px solid #000; padding-bottom: 20px;">
        <h1 style="font-size: 32px; font-weight: bold; margin: 0 0 10px 0; color: #000; text-transform: uppercase; letter-spacing: 2px;">{{ $resume->first_name }} {{ $resume->last_name }}</h1>
        <p style="font-size: 16px; margin: 0 0 15px 0; color: #333; font-style: italic;">{{ $resume->resumeExperiences->first()->job_title ?? 'Professional' }}</p>
        <div style="font-size: 14px; color: #666;">
            {{ $resume->email }} @if($resume->phone)• {{ $resume->phone }}@endif @if($resume->address)• {{ $resume->address }}{{ $resume->city ? ', ' . $resume->city : '' }}@endif
        </div>
    </div>

    @if($resume->summary)
    <div style="margin-bottom: 30px;">
        <h2 style="font-size: 16px; font-weight: bold; color: #000; margin: 0 0 10px 0; text-transform: uppercase; text-align: center; border-bottom: 1px solid #ccc; padding-bottom: 5px;">Objective</h2>
        <p style="font-size: 14px; line-height: 1.8; color: #333; margin: 0; text-align: justify; text-indent: 30px;">{{ $resume->summary }}</p>
    </div>
    @endif

    @if($resume->resumeExperiences->count() > 0)
    <div style="margin-bottom: 30px;">
        <h2 style="font-size: 16px; font-weight: bold; color: #000; margin: 0 0 15px 0; text-transform: uppercase; text-align: center; border-bottom: 1px solid #ccc; padding-bottom: 5px;">Professional Experience</h2>
        @foreach($resume->resumeExperiences as $experience)
        <div style="margin-bottom: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 5px;">
                <h3 style="margin: 0; font-size: 15px; color: #000; font-weight: bold;">{{ $experience->job_title }}</h3>
                <span style="font-size: 13px; color: #666; font-style: italic;">{{ $experience->start_date ? $experience->start_date->format('M Y') : '' }} - {{ $experience->is_current ? 'Present' : ($experience->end_date ? $experience->end_date->format('M Y') : '') }}</span>
            </div>
            <p style="margin: 0 0 8px 0; font-size: 14px; color: #333; font-style: italic;">{{ $experience->company_name }}{{ $experience->location ? ', ' . $experience->location : '' }}</p>
            @if($experience->description)
            <p style="font-size: 13px; line-height: 1.7; color: #333; margin: 0; text-align: justify;">{{ $experience->description }}</p>
            @endif
        </div>
        @endforeach
    </div>
    @endif

    <div style="display: flex; gap: 50px;">
        <div style="flex: 1;">
            @if($resume->resumeEducations->count() > 0)
            <div style="margin-bottom: 25px;">
                <h2 style="font-size: 16px; font-weight: bold; color: #000; margin: 0 0 15px 0; text-transform: uppercase; text-align: center; border-bottom: 1px solid #ccc; padding-bottom: 5px;">Education</h2>
                @foreach($resume->resumeEducations as $education)
                <div style="margin-bottom: 15px;">
                    <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 3px;">
                        <h3 style="margin: 0; font-size: 14px; color: #000; font-weight: bold;">{{ $education->degree }}</h3>
                        <span style="font-size: 12px; color: #666; font-style: italic;">{{ $education->start_date ? $education->start_date->format('Y') : '' }} - {{ $education->is_current ? 'Present' : ($education->end_date ? $education->end_date->format('Y') : '') }}</span>
                    </div>
                    <p style="margin: 0; font-size: 13px; color: #333; font-style: italic;">{{ $education->institution }}</p>
                    @if($education->grade)
                    <p style="margin: 0; font-size: 12px; color: #666;">{{ $education->grade }}</p>
                    @endif
                </div>
                @endforeach
            </div>
            @endif

            @if($resume->resumeLanguages->count() > 0)
            <div>
                <h2 style="font-size: 16px; font-weight: bold; color: #000; margin: 0 0 15px 0; text-transform: uppercase; text-align: center; border-bottom: 1px solid #ccc; padding-bottom: 5px;">Languages</h2>
                @foreach($resume->resumeLanguages as $language)
                <div style="margin-bottom: 8px; font-size: 13px; color: #333;">
                    <strong>{{ $language->name }}</strong> - {{ ucfirst($language->proficiency) }}
                </div>
                @endforeach
            </div>
            @endif
        </div>

        <div style="flex: 1;">
            @if($resume->resumeSkills->count() > 0)
            <div style="margin-bottom: 25px;">
                <h2 style="font-size: 16px; font-weight: bold; color: #000; margin: 0 0 15px 0; text-transform: uppercase; text-align: center; border-bottom: 1px solid #ccc; padding-bottom: 5px;">Skills</h2>
                <ul style="margin: 0; padding-left: 20px; color: #333; font-size: 13px; line-height: 1.8;">
                    @foreach($resume->resumeSkills as $skill)
                    <li style="margin-bottom: 5px;">{{ $skill->name }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            @if($resume->resumeCertifications->count() > 0)
            <div>
                <h2 style="font-size: 16px; font-weight: bold; color: #000; margin: 0 0 15px 0; text-transform: uppercase; text-align: center; border-bottom: 1px solid #ccc; padding-bottom: 5px;">Certifications</h2>
                @foreach($resume->resumeCertifications as $cert)
                <div style="margin-bottom: 12px;">
                    <h3 style="margin: 0 0 3px 0; font-size: 13px; color: #000; font-weight: bold;">{{ $cert->name }}</h3>
                    <p style="margin: 0; font-size: 12px; color: #666; font-style: italic;">{{ $cert->issuing_organization }}{{ $cert->issue_date ? ', ' . $cert->issue_date->format('Y') : '' }}</p>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>