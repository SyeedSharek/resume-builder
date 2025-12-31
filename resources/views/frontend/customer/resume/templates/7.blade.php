<div style="width: 842px; background: linear-gradient(135deg, #ff6b6b 0%, #feca57 100%); margin: 0 auto; box-shadow: 0 4px 20px rgba(0,0,0,0.1); position: relative; overflow: hidden;">
    <!-- Decorative Elements -->
    <div style="position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
    <div style="position: absolute; bottom: -30px; left: -30px; width: 150px; height: 150px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
    
    <div style="position: relative; z-index: 2; background: rgba(255,255,255,0.95); margin: 20px; border-radius: 15px; overflow: hidden;">
        <!-- Header -->
        <div style="background: linear-gradient(135deg, #ff6b6b 0%, #feca57 100%); color: white; padding: 40px; text-align: center;">
            <h1 style="font-size: 32px; font-weight: 700; margin: 0 0 10px 0; text-shadow: 0 2px 4px rgba(0,0,0,0.1);">{{ $resume->first_name }} {{ $resume->last_name }}</h1>
            <p style="font-size: 18px; margin: 0 0 20px 0; opacity: 0.9;">{{ $resume->resumeExperiences->first()->job_title ?? 'Creative Professional' }}</p>
            <div style="background: rgba(255,255,255,0.2); padding: 15px; border-radius: 10px; display: inline-block;">
                <div style="font-size: 14px; opacity: 0.9;">
                    {{ $resume->email }} @if($resume->phone)• {{ $resume->phone }}@endif @if($resume->address)• {{ $resume->address }}@endif
                </div>
            </div>
        </div>

        <div style="padding: 40px;">
            @if($resume->summary)
            <div style="margin-bottom: 35px; text-align: center;">
                <h2 style="font-size: 20px; font-weight: 600; color: #ff6b6b; margin: 0 0 15px 0;">Creative Vision</h2>
                <p style="font-size: 15px; line-height: 1.7; color: #555; max-width: 600px; margin: 0 auto;">{{ $resume->summary }}</p>
            </div>
            @endif

            @if($resume->resumeExperiences->count() > 0)
            <div style="margin-bottom: 35px;">
                <h2 style="font-size: 20px; font-weight: 600; color: #ff6b6b; margin: 0 0 25px 0; text-align: center;">Experience</h2>
                @foreach($resume->resumeExperiences as $experience)
                <div style="margin-bottom: 25px; background: #f8f9fa; padding: 25px; border-radius: 10px; border-left: 5px solid #feca57;">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 10px;">
                        <div>
                            <h3 style="margin: 0 0 5px 0; font-size: 16px; color: #333; font-weight: 600;">{{ $experience->job_title }}</h3>
                            <p style="margin: 0; font-size: 14px; color: #ff6b6b; font-weight: 500;">{{ $experience->company_name }}</p>
                        </div>
                        <span style="font-size: 13px; color: #666; background: white; padding: 5px 10px; border-radius: 15px; border: 1px solid #ddd;">{{ $experience->start_date ? $experience->start_date->format('M Y') : '' }} - {{ $experience->is_current ? 'Present' : ($experience->end_date ? $experience->end_date->format('M Y') : '') }}</span>
                    </div>
                    @if($experience->description)
                    <p style="font-size: 14px; line-height: 1.6; color: #555; margin: 0;">{{ $experience->description }}</p>
                    @endif
                </div>
                @endforeach
            </div>
            @endif

            <div style="display: flex; gap: 40px;">
                <div style="flex: 1;">
                    @if($resume->resumeEducations->count() > 0)
                    <div style="margin-bottom: 30px;">
                        <h2 style="font-size: 18px; font-weight: 600; color: #ff6b6b; margin: 0 0 20px 0; text-align: center;">Education</h2>
                        @foreach($resume->resumeEducations as $education)
                        <div style="margin-bottom: 15px; text-align: center; background: #f8f9fa; padding: 15px; border-radius: 8px;">
                            <h3 style="margin: 0 0 5px 0; font-size: 15px; color: #333; font-weight: 600;">{{ $education->degree }}</h3>
                            <p style="margin: 0 0 3px 0; font-size: 14px; color: #feca57; font-weight: 500;">{{ $education->institution }}</p>
                            <span style="font-size: 12px; color: #666;">{{ $education->start_date ? $education->start_date->format('Y') : '' }} - {{ $education->is_current ? 'Present' : ($education->end_date ? $education->end_date->format('Y') : '') }}</span>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>

                <div style="flex: 1;">
                    @if($resume->resumeSkills->count() > 0)
                    <div>
                        <h2 style="font-size: 18px; font-weight: 600; color: #ff6b6b; margin: 0 0 20px 0; text-align: center;">Skills</h2>
                        <div style="display: flex; flex-wrap: wrap; gap: 10px; justify-content: center;">
                            @foreach($resume->resumeSkills as $skill)
                            <span style="background: linear-gradient(135deg, #ff6b6b 0%, #feca57 100%); color: white; padding: 8px 15px; border-radius: 20px; font-size: 13px; font-weight: 500; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">{{ $skill->name }}</span>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>