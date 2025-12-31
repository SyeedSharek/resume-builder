<div style="width: 842px; height: 1191px; background-color: white; margin: 0 auto; display: flex; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
    
    <!-- Left Column -->
    <div style="width: 300px; background: linear-gradient(135deg, #e8e8e8 0%, #d0d0d0 100%); padding: 40px 30px; box-sizing: border-box;">
        
        <!-- Profile Image -->
        <div style="width: 200px; height: 200px; border-radius: 100px; overflow: hidden; margin: 0 auto 30px auto; border: 8px solid white; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
            <img src="{{asset('assets/images/profile.jpg')}}" style="width: 100%; height: 100%; object-fit: cover;" alt="{{ $resume->first_name }} {{ $resume->last_name }}">
        </div>

        <!-- Education Section -->
        @if($resume->resumeEducations->count() > 0)
        <div style="margin-bottom: 35px;">
            <h2 style="color: #333; font-size: 18px; font-weight: 600; margin: 0 0 20px 0; text-transform: uppercase; letter-spacing: 0.5px; position: relative;">
                EDUCATION
                <div style="width: 60px; height: 2px; background-color: #666; margin-top: 8px;"></div>
            </h2>
            
            @foreach($resume->resumeEducations as $education)
            <div style="margin-bottom: 20px;">
                <div style="color: #333; font-weight: 600; font-size: 13px; margin-bottom: 3px;">
                    {{ $education->start_date ? $education->start_date->format('Y') : '' }} - {{ $education->is_current ? 'Present' : ($education->end_date ? $education->end_date->format('Y') : '') }}
                </div>
                <div style="color: #333; font-weight: 700; font-size: 14px; line-height: 1.3; margin-bottom: 8px;">
                    {{ strtoupper($education->degree) }}<br>{{ strtoupper($education->institution) }}
                </div>
                @if($education->description)
                <ul style="margin: 0; padding-left: 15px; color: #555; font-size: 13px;">
                    <li style="margin-bottom: 3px;">{{ $education->description }}</li>
                </ul>
                @endif
            </div>
            @endforeach
        </div>
        @endif

        <!-- Skills Section -->
        @if($resume->resumeSkills->count() > 0)
        <div style="margin-bottom: 35px;">
            <h2 style="color: #333; font-size: 18px; font-weight: 600; margin: 0 0 20px 0; text-transform: uppercase; letter-spacing: 0.5px; position: relative;">
                SKILLS
                <div style="width: 60px; height: 2px; background-color: #666; margin-top: 8px;"></div>
            </h2>
            
            <ul style="margin: 0; padding-left: 15px; color: #555; font-size: 14px; line-height: 1.6;">
                @foreach($resume->resumeSkills as $skill)
                <li style="margin-bottom: 8px;">{{ $skill->name }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Languages Section -->
        @if($resume->resumeLanguages->count() > 0)
        <div style="margin-bottom: 35px;">
            <h2 style="color: #333; font-size: 18px; font-weight: 600; margin: 0 0 20px 0; text-transform: uppercase; letter-spacing: 0.5px; position: relative;">
                LANGUAGES
                <div style="width: 60px; height: 2px; background-color: #666; margin-top: 8px;"></div>
            </h2>
            
            <ul style="margin: 0; padding-left: 15px; color: #555; font-size: 14px; line-height: 1.6;">
                @foreach($resume->resumeLanguages as $language)
                <li style="margin-bottom: 8px;">{{ $language->name }} ({{ $language->proficiency }})</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Contact Section -->
        <div>
            <h2 style="color: #333; font-size: 18px; font-weight: 600; margin: 0 0 20px 0; text-transform: uppercase; letter-spacing: 0.5px; position: relative;">
                CONTACT
                <div style="width: 60px; height: 2px; background-color: #666; margin-top: 8px;"></div>
            </h2>
            
            <div style="color: #555; font-size: 13px; line-height: 1.8;">
                @if($resume->phone)
                <div style="margin-bottom: 12px; display: flex; align-items: center;">
                    <span style="margin-right: 8px;">📞</span>
                    {{ $resume->phone }}
                </div>
                @endif
                <div style="margin-bottom: 12px; display: flex; align-items: center;">
                    <span style="margin-right: 8px;">✉️</span>
                    {{ $resume->email }}
                </div>
                @if($resume->address)
                <div style="margin-bottom: 12px; display: flex; align-items: center;">
                    <span style="margin-right: 8px;">📍</span>
                    {{ $resume->address }}{{ $resume->city ? ', ' . $resume->city : '' }}
                </div>
                @endif
                @if($resume->website_url)
                <div style="display: flex; align-items: center;">
                    <span style="margin-right: 8px;">🌐</span>
                    {{ $resume->website_url }}
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Right Column -->
    <div style="width: 542px; background: linear-gradient(135deg, #777 0%, #555 100%); padding: 40px 45px; box-sizing: border-box; color: white; position: relative;">
        
        <!-- Header -->
        <div style="margin-bottom: 40px;">
            <h1 style="font-size: 42px; font-weight: 300; margin: 0; letter-spacing: 3px; text-transform: uppercase; line-height: 1.1;">
                {{ strtoupper($resume->first_name) }}<br>{{ strtoupper($resume->last_name) }}
            </h1>
            <div style="font-size: 16px; font-weight: 400; margin-top: 15px; letter-spacing: 1px; opacity: 0.9;">
                {{ $resume->resumeExperiences->first()?->job_title ?? 'Professional' }}
            </div>
        </div>

        <!-- Profile Info -->
        @if($resume->summary)
        <div style="margin-bottom: 40px;">
            <h2 style="font-size: 18px; font-weight: 600; margin: 0 0 20px 0; text-transform: uppercase; letter-spacing: 0.5px; position: relative;">
                PROFILE INFO
                <div style="width: 80px; height: 2px; background-color: white; margin-top: 8px; opacity: 0.8;"></div>
            </h2>
            <p style="color: rgba(255,255,255,0.9); font-size: 14px; line-height: 1.6; margin: 0; text-align: justify;">
                {{ $resume->summary }}
            </p>
        </div>
        @endif

        <!-- Experience -->
        @if($resume->resumeExperiences->count() > 0)
        <div style="margin-bottom: 40px;">
            <h2 style="font-size: 18px; font-weight: 600; margin: 0 0 25px 0; text-transform: uppercase; letter-spacing: 0.5px; position: relative;">
                EXPERIENCE
                <div style="width: 80px; height: 2px; background-color: white; margin-top: 8px; opacity: 0.8;"></div>
            </h2>
            
            @foreach($resume->resumeExperiences as $experience)
            <div style="display: flex; margin-bottom: 30px; position: relative;">
                <div style="width: 16px; height: 16px; border-radius: 8px; background-color: white; margin-right: 20px; margin-top: 2px; flex-shrink: 0; position: relative; z-index: 2;"></div>
                <div style="flex: 1;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">
                        <div>
                            <div style="font-weight: 700; font-size: 15px; margin-bottom: 2px;">{{ strtoupper($experience->job_title) }}</div>
                            <div style="font-weight: 600; font-size: 13px; opacity: 0.9;">{{ strtoupper($experience->company_name) }}</div>
                        </div>
                        <div style="font-size: 13px; font-weight: 500; opacity: 0.8; white-space: nowrap;">
                            {{ $experience->start_date ? $experience->start_date->format('Y') : '' }} - {{ $experience->is_current ? 'Present' : ($experience->end_date ? $experience->end_date->format('Y') : '') }}
                        </div>
                    </div>
                    @if($experience->description)
                    <p style="color: rgba(255,255,255,0.85); font-size: 13px; line-height: 1.5; margin: 0; text-align: justify;">
                        {{ $experience->description }}
                    </p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>