<div style="width: 842px; background: #0d1117; color: #c9d1d9; margin: 0 auto; box-shadow: 0 4px 20px rgba(0,0,0,0.3); font-family: 'Fira Code', monospace;">
    <!-- Header -->
    <div style="background: linear-gradient(135deg, #21262d 0%, #161b22 100%); padding: 40px; border-bottom: 1px solid #30363d;">
        <div style="display: flex; align-items: center; gap: 20px;">
            <div style="width: 80px; height: 80px; background: #238636; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: bold; color: white;">
                {{ substr($resume->first_name, 0, 1) }}{{ substr($resume->last_name, 0, 1) }}
            </div>
            <div>
                <h1 style="font-size: 28px; font-weight: 600; margin: 0 0 5px 0; color: #f0f6fc;">{{ $resume->first_name }} {{ $resume->last_name }}</h1>
                <p style="font-size: 16px; margin: 0 0 10px 0; color: #7c3aed;">{{ $resume->resumeExperiences->first()->job_title ?? 'Software Engineer' }}</p>
                <div style="font-size: 14px; color: #8b949e;">
                    <span style="color: #f85149;">></span> {{ $resume->email }} 
                    @if($resume->phone)<span style="color: #f85149;">|</span> {{ $resume->phone }}@endif
                    @if($resume->address)<span style="color: #f85149;">|</span> {{ $resume->address }}@endif
                </div>
            </div>
        </div>
    </div>

    <div style="padding: 30px 40px;">
        @if($resume->summary)
        <div style="margin-bottom: 30px;">
            <h2 style="font-size: 16px; font-weight: 600; color: #58a6ff; margin: 0 0 15px 0; border-bottom: 1px solid #30363d; padding-bottom: 8px;">
                <span style="color: #f85149;">//</span> About
            </h2>
            <p style="font-size: 14px; line-height: 1.7; color: #c9d1d9; margin: 0; background: #161b22; padding: 15px; border-radius: 6px; border-left: 3px solid #238636;">{{ $resume->summary }}</p>
        </div>
        @endif

        @if($resume->resumeExperiences->count() > 0)
        <div style="margin-bottom: 30px;">
            <h2 style="font-size: 16px; font-weight: 600; color: #58a6ff; margin: 0 0 20px 0; border-bottom: 1px solid #30363d; padding-bottom: 8px;">
                <span style="color: #f85149;">//</span> Experience
            </h2>
            @foreach($resume->resumeExperiences as $experience)
            <div style="margin-bottom: 20px; background: #161b22; padding: 20px; border-radius: 6px; border: 1px solid #30363d;">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 10px;">
                    <div>
                        <h3 style="margin: 0 0 5px 0; font-size: 15px; color: #f0f6fc; font-weight: 600;">
                            <span style="color: #ff7b72;">function</span> {{ str_replace(' ', '_', strtolower($experience->job_title)) }}() {
                        </h3>
                        <p style="margin: 0; font-size: 14px; color: #7c3aed; font-weight: 500;">{{ $experience->company_name }}</p>
                    </div>
                    <span style="font-size: 12px; color: #8b949e; background: #21262d; padding: 4px 8px; border-radius: 4px; font-family: monospace;">{{ $experience->start_date ? $experience->start_date->format('M Y') : '' }} - {{ $experience->is_current ? 'Present' : ($experience->end_date ? $experience->end_date->format('M Y') : '') }}</span>
                </div>
                @if($experience->description)
                <p style="font-size: 13px; line-height: 1.6; color: #c9d1d9; margin: 0 0 10px 20px;">{{ $experience->description }}</p>
                @endif
                <div style="color: #ff7b72; font-size: 14px;">}</div>
            </div>
            @endforeach
        </div>
        @endif

        <div style="display: flex; gap: 40px;">
            <div style="flex: 1;">
                @if($resume->resumeEducations->count() > 0)
                <div style="margin-bottom: 25px;">
                    <h2 style="font-size: 16px; font-weight: 600; color: #58a6ff; margin: 0 0 15px 0; border-bottom: 1px solid #30363d; padding-bottom: 8px;">
                        <span style="color: #f85149;">//</span> Education
                    </h2>
                    @foreach($resume->resumeEducations as $education)
                    <div style="margin-bottom: 15px; background: #161b22; padding: 15px; border-radius: 6px; border-left: 3px solid #f85149;">
                        <h3 style="margin: 0 0 3px 0; font-size: 14px; color: #f0f6fc; font-weight: 600;">{{ $education->degree }}</h3>
                        <p style="margin: 0 0 3px 0; font-size: 13px; color: #7c3aed;">{{ $education->institution }}</p>
                        <span style="font-size: 12px; color: #8b949e;">{{ $education->start_date ? $education->start_date->format('Y') : '' }} - {{ $education->is_current ? 'Present' : ($education->end_date ? $education->end_date->format('Y') : '') }}</span>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            <div style="flex: 1;">
                @if($resume->resumeSkills->count() > 0)
                <div>
                    <h2 style="font-size: 16px; font-weight: 600; color: #58a6ff; margin: 0 0 15px 0; border-bottom: 1px solid #30363d; padding-bottom: 8px;">
                        <span style="color: #f85149;">//</span> Tech Stack
                    </h2>
                    <div style="background: #161b22; padding: 15px; border-radius: 6px; border: 1px solid #30363d;">
                        @foreach($resume->resumeSkills as $skill)
                        <div style="margin-bottom: 8px; font-size: 13px; font-family: monospace;">
                            <span style="color: #ff7b72;">const</span> 
                            <span style="color: #79c0ff;">{{ str_replace(' ', '_', strtolower($skill->name)) }}</span> 
                            <span style="color: #c9d1d9;">=</span> 
                            <span style="color: #a5d6ff;">"{{ $skill->level ?? 'advanced' }}"</span><span style="color: #c9d1d9;">;</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>