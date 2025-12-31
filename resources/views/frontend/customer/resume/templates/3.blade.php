<div style="width: 842px; background-color: white; margin: 0 auto; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
    <!-- Header -->
    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 40px 45px;">
        <h1 style="font-size: 36px; font-weight: 700; margin: 0 0 10px 0;">{{ $resume->first_name }} {{ $resume->last_name }}</h1>
        <p style="font-size: 18px; margin: 0; opacity: 0.9;">{{ $resume->resumeExperiences->first()->job_title ?? 'Professional' }}</p>
        <div style="margin-top: 20px; display: flex; gap: 30px; font-size: 14px;">
            <span>📧 {{ $resume->email }}</span>
            @if($resume->phone)<span>📞 {{ $resume->phone }}</span>@endif
            @if($resume->address)<span>📍 {{ $resume->address }}</span>@endif
        </div>
    </div>

    <div style="display: flex;">
        <!-- Left Column -->
        <div style="width: 300px; background: #f8f9fa; padding: 30px;">
            @if($resume->summary)
            <div style="margin-bottom: 30px;">
                <h3 style="color: #667eea; font-size: 16px; margin: 0 0 15px 0; text-transform: uppercase;">About</h3>
                <p style="font-size: 14px; line-height: 1.6; color: #555;">{{ $resume->summary }}</p>
            </div>
            @endif

            @if($resume->resumeSkills->count() > 0)
            <div style="margin-bottom: 30px;">
                <h3 style="color: #667eea; font-size: 16px; margin: 0 0 15px 0; text-transform: uppercase;">Skills</h3>
                @foreach($resume->resumeSkills as $skill)
                <div style="margin-bottom: 10px;">
                    <span style="background: #667eea; color: white; padding: 4px 8px; border-radius: 12px; font-size: 12px;">{{ $skill->name }}</span>
                </div>
                @endforeach
            </div>
            @endif

            @if($resume->resumeLanguages->count() > 0)
            <div>
                <h3 style="color: #667eea; font-size: 16px; margin: 0 0 15px 0; text-transform: uppercase;">Languages</h3>
                @foreach($resume->resumeLanguages as $language)
                <div style="margin-bottom: 8px; font-size: 14px; color: #555;">
                    <strong>{{ $language->name }}</strong> - {{ ucfirst($language->proficiency) }}
                </div>
                @endforeach
            </div>
            @endif
        </div>

        <!-- Right Column -->
        <div style="flex: 1; padding: 30px;">
            @if($resume->resumeExperiences->count() > 0)
            <div style="margin-bottom: 40px;">
                <h3 style="color: #667eea; font-size: 18px; margin: 0 0 20px 0; text-transform: uppercase; border-bottom: 2px solid #667eea; padding-bottom: 5px;">Experience</h3>
                @foreach($resume->resumeExperiences as $experience)
                <div style="margin-bottom: 25px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                        <h4 style="margin: 0; font-size: 16px; color: #333;">{{ $experience->job_title }}</h4>
                        <span style="font-size: 14px; color: #667eea;">{{ $experience->start_date ? $experience->start_date->format('M Y') : '' }} - {{ $experience->is_current ? 'Present' : ($experience->end_date ? $experience->end_date->format('M Y') : '') }}</span>
                    </div>
                    <p style="margin: 0 0 8px 0; font-weight: 600; color: #764ba2;">{{ $experience->company_name }}</p>
                    @if($experience->description)
                    <p style="font-size: 14px; line-height: 1.5; color: #555; margin: 0;">{{ $experience->description }}</p>
                    @endif
                </div>
                @endforeach
            </div>
            @endif

            @if($resume->resumeEducations->count() > 0)
            <div>
                <h3 style="color: #667eea; font-size: 18px; margin: 0 0 20px 0; text-transform: uppercase; border-bottom: 2px solid #667eea; padding-bottom: 5px;">Education</h3>
                @foreach($resume->resumeEducations as $education)
                <div style="margin-bottom: 20px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                        <h4 style="margin: 0; font-size: 16px; color: #333;">{{ $education->degree }}</h4>
                        <span style="font-size: 14px; color: #667eea;">{{ $education->start_date ? $education->start_date->format('Y') : '' }} - {{ $education->is_current ? 'Present' : ($education->end_date ? $education->end_date->format('Y') : '') }}</span>
                    </div>
                    <p style="margin: 0; font-weight: 600; color: #764ba2;">{{ $education->institution }}</p>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>