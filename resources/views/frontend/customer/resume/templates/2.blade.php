<div style="width: 842px; background-color: white; margin: 0 auto; display: flex; box-shadow: 0 4px 20px rgba(0,0,0,0.1); position: relative;">
    
    <!-- Blue Triangle Background -->
    <div style="position: absolute; top: 0; left: 0; width: 0; height: 0; border-left: 400px solid #6B9BD2; border-bottom: 300px solid transparent; z-index: 1;"></div>
    
    <!-- Left Column -->
    <div style="width: 350px; background-color: #F8F8F8; padding: 40px 30px; box-sizing: border-box; position: relative; z-index: 2;">
        
        <!-- Profile Image -->
        <div style="width: 180px; height: 180px; border-radius: 90px; overflow: hidden; margin: 20px auto 30px auto; border: 6px solid white; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
            <img src="{{asset('assets/images/profile.jpg')}}" style="width: 100%; height: 100%; object-fit: cover;" alt="{{ $resume->first_name }} {{ $resume->last_name }}">
        </div>

        <!-- Name and Title -->
        <div style="text-align: center; margin-bottom: 40px;">
            <h1 style="font-size: 48px; font-weight: 300; margin: 0; color: #6B9BD2; letter-spacing: 2px;">
                {{ $resume->first_name }}<br>{{ $resume->last_name }}
            </h1>
            <div style="font-size: 16px; color: #666; margin-top: 10px; font-weight: 400;">
                {{ $resume->resumeExperiences->first()->job_title ?? 'Professional' }}
            </div>
        </div>

        <!-- Contact Section -->
        <div style="margin-bottom: 40px;">
            <h2 style="color: #333; font-size: 18px; font-weight: 600; margin: 0 0 15px 0; display: flex; align-items: center;">
                <span style="margin-right: 10px; font-size: 20px;">📞</span>
                Contact
            </h2>
            <div style="width: 100%; height: 1px; background-color: #ddd; margin-bottom: 20px;"></div>
            
            @if($resume->phone)
            <div style="margin-bottom: 15px; display: flex; align-items: center; color: #666; font-size: 14px;">
                <span style="margin-right: 12px; color: #6B9BD2; font-size: 16px;">📞</span>
                {{ $resume->phone }}
            </div>
            @endif
            <div style="margin-bottom: 15px; display: flex; align-items: center; color: #666; font-size: 14px;">
                <span style="margin-right: 12px; color: #6B9BD2; font-size: 16px;">✉️</span>
                {{ $resume->email }}
            </div>
            @if($resume->address)
            <div style="margin-bottom: 15px; display: flex; align-items: center; color: #666; font-size: 14px;">
                <span style="margin-right: 12px; color: #6B9BD2; font-size: 16px;">📍</span>
                {{ $resume->address }}{{ $resume->city ? ', ' . $resume->city : '' }}
            </div>
            @endif
        </div>

        <!-- About Me Section -->
        @if($resume->summary)
        <div style="margin-bottom: 40px;">
            <h2 style="color: #333; font-size: 18px; font-weight: 600; margin: 0 0 15px 0; display: flex; align-items: center;">
                <span style="margin-right: 10px; font-size: 20px;">👤</span>
                About Me
            </h2>
            <div style="width: 100%; height: 1px; background-color: #ddd; margin-bottom: 20px;"></div>
            
            <p style="color: #666; font-size: 13px; line-height: 1.6; margin: 0; text-align: justify;">
                {{ $resume->summary }}
            </p>
        </div>
        @endif

        <!-- Skills Section -->
        @if($resume->resumeSkills->count() > 0)
        <div>
            <h2 style="color: #333; font-size: 18px; font-weight: 600; margin: 0 0 15px 0; display: flex; align-items: center;">
                <span style="margin-right: 10px; font-size: 20px;">⚙️</span>
                Skills
            </h2>
            <div style="width: 100%; height: 1px; background-color: #ddd; margin-bottom: 20px;"></div>
            
            <ul style="margin: 0; padding: 0; list-style: none; color: #666; font-size: 14px; line-height: 1.8;">
                @foreach($resume->resumeSkills as $skill)
                <li style="margin-bottom: 8px; position: relative; padding-left: 15px;">
                    <span style="position: absolute; left: 0; color: #6B9BD2; font-weight: bold;">•</span>
                    {{ $skill->name }}
                </li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>

    <!-- Right Column -->
    <div style="width: 492px; background-color: white; padding: 40px 45px; box-sizing: border-box; color: #333; position: relative; z-index: 2;">
        
        <!-- Education Section -->
        @if($resume->resumeEducations->count() > 0)
        <div style="margin-bottom: 45px;">
            <h2 style="font-size: 24px; font-weight: 600; margin: 0 0 20px 0; color: #333; display: flex; align-items: center;">
                <span style="margin-right: 15px; color: #666; font-size: 24px;">🎓</span>
                Education
            </h2>
            <div style="width: 100%; height: 1px; background-color: #ddd; margin-bottom: 25px;"></div>
            
            @foreach($resume->resumeEducations as $education)
            <div style="margin-bottom: 30px; position: relative; padding-left: 25px;">
                <div style="position: absolute; left: 0; top: 5px; width: 12px; height: 12px; border-radius: 6px; background-color: #6B9BD2;"></div>
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 5px;">
                    <div>
                        <div style="font-weight: 600; font-size: 16px; color: #333; margin-bottom: 2px;">{{ $education->degree }}</div>
                        <div style="font-style: italic; font-size: 14px; color: #666;">{{ $education->institution }}</div>
                    </div>
                    <div style="font-size: 14px; color: #666; white-space: nowrap; margin-left: 20px;">
                        {{ $education->start_date ? $education->start_date->format('Y') : '' }} - {{ $education->is_current ? 'Present' : ($education->end_date ? $education->end_date->format('Y') : '') }}
                    </div>
                </div>
                @if($education->description)
                <p style="color: #666; font-size: 13px; line-height: 1.5; margin: 8px 0 0 0; text-align: justify;">
                    {{ $education->description }}
                </p>
                @endif
            </div>
            @endforeach
        </div>
        @endif

        <!-- Experience Section -->
        @if($resume->resumeExperiences->count() > 0)
        <div style="margin-bottom: 45px;">
            <h2 style="font-size: 24px; font-weight: 600; margin: 0 0 20px 0; color: #333; display: flex; align-items: center;">
                <span style="margin-right: 15px; color: #666; font-size: 24px;">💼</span>
                Experience
            </h2>
            <div style="width: 100%; height: 1px; background-color: #ddd; margin-bottom: 25px;"></div>
            
            @foreach($resume->resumeExperiences as $experience)
            <div style="margin-bottom: 25px; position: relative; padding-left: 25px;">
                <div style="position: absolute; left: 0; top: 5px; width: 12px; height: 12px; border-radius: 6px; background-color: #6B9BD2;"></div>
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 5px;">
                    <div>
                        <div style="font-weight: 600; font-size: 16px; color: #333; margin-bottom: 2px;">{{ $experience->job_title }}</div>
                        <div style="font-style: italic; font-size: 14px; color: #666;">{{ $experience->company_name }}</div>
                    </div>
                    <div style="font-size: 14px; color: #666; white-space: nowrap; margin-left: 20px;">
                        {{ $experience->start_date ? $experience->start_date->format('Y') : '' }} - {{ $experience->is_current ? 'Present' : ($experience->end_date ? $experience->end_date->format('Y') : '') }}
                    </div>
                </div>
                @if($experience->description)
                <p style="color: #666; font-size: 13px; line-height: 1.5; margin: 8px 0 0 0; text-align: justify;">
                    {{ $experience->description }}
                </p>
                @endif
            </div>
            @endforeach
        </div>
        @endif

        <!-- References Section -->
        @if($resume->resumeReferences->count() > 0)
        <div>
            <h2 style="font-size: 24px; font-weight: 600; margin: 0 0 20px 0; color: #333; display: flex; align-items: center;">
                <span style="margin-right: 15px; color: #666; font-size: 24px;">📋</span>
                References
            </h2>
            <div style="width: 100%; height: 1px; background-color: #ddd; margin-bottom: 25px;"></div>
            
            <div style="display: flex; gap: 30px; flex-wrap: wrap;">
                @foreach($resume->resumeReferences->take(2) as $reference)
                <div style="flex: 1; min-width: 200px;">
                    <div style="font-weight: 600; font-size: 16px; color: #333; margin-bottom: 3px;">{{ $reference->name }}</div>
                    <div style="font-size: 14px; color: #666; margin-bottom: 8px;">{{ $reference->title }}{{ $reference->company ? ' / ' . $reference->company : '' }}</div>
                    @if($reference->phone)
                    <div style="font-size: 13px; color: #666; margin-bottom: 3px;"><strong>Phone:</strong> {{ $reference->phone }}</div>
                    @endif
                    @if($reference->email)
                    <div style="font-size: 13px; color: #666;"><strong>Email:</strong> {{ $reference->email }}</div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>