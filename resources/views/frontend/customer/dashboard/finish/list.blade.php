@include('frontend.layout.header2')

<main>

    <div class="dashboard-area section-padding-3">
        <div class="container-fluid mlr-100">
            @include('frontend.layout.menu.dashboard-menu')
            <div class="row ">
                <div class="col-xxl-9">
                    <div class="common-wrapper mb-4">
                        <div
                            class="ready-cv d-flex flex-column gap-3 justify-content-center align-items-center text-center">
                            <div class="cv-info-top">
                                <div class="cv-info-name">
                                    <h3>{{ $profile->user->name }}</h3>
                                </div>
                                <div class="cv-info-more">
                                    <a href="#"><i class="fa-solid fa-location-dot"></i>
                                        {{ $profile->address_line_1 }}</a>
                                    <a href="#"><i class="fa-solid fa-envelope"></i>
                                        {{ $profile?->user?->email ?? 'No email found' }} </a>
                                    <a href="#"><i class="fa-solid fa-phone"></i> {{ $profile->phone }} </a>
                                </div>
                            </div>
                        </div>

                        <div class="cv-summary mb-4">
                            <h4 class="mb-2 border-bottom">Summary</h4>
                            <p>{{ $summary->summary ?? 'No summary available.' }}</p>
                        </div>

                        <div class="experience">
                            <h4 class="mb-3 border-bottom">Experience</h4>
                        </div>

                        <div class="cv-body p-3 bg-white rounded-1">
                            @foreach ($experiences as $exp)
                                <div class="cv-body-text mb-4">
                                    <h5>{{ $exp->job_title ?? 'Job Title' }}</h5>
                                    <div class="d-flex justify-content-between align-items-center">

                                        <span>{{ $exp->company_name }}</span> <span
                                            class="color-theme">{{ $exp->start_formatted }} - {{ $exp->end_formatted }},
                                            {{ $exp->location ?? '' }} ,{{ $exp->employment_type ?? '' }} </span>

                                    </div>
                                    <div class="cv-info-dec">
                                        <ul>
                                            <li>{{ $exp->description }}</li>
                                        </ul>
                                    </div>
                                </div>
                            @endforeach




                        </div>
                        <div class="cv-summary mb-4 pt-4">
                            <h4 class="mb-2 border-bottom">Education</h4>
                            @foreach ($educations as $edu)
                                <div class="cv-summary mb-4 pt-4">
                                    <h5>{{ $edu->degree }}</h5>
                                    <p>{{ $edu->institution_name }} • {{ $edu->location }},
                                        {{ $edu->field_of_study }}</p>
                                    <p>Passing Year: {{ $edu->start_formatted }} - {{ $edu->end_formatted }} </p>
                                </div>
                            @endforeach

                        </div>

                          <div class="cv-summary mb-4 pt-4">
                            <h4 class="mb-2 border-bottom">Certification</h4>
                            @foreach ($certifications as $certifiacte)
                                <div class="cv-summary mb-4 pt-4">
                                    <h5>{{ $certifiacte->name }}</h5>
                                    <p>{{ $certifiacte->issuing_organization }} •  {{ $certifiacte->credential_id ?? '' }},
                                        </p>
                                     <p>Issue Date: {{ $certifiacte->start_formatted ?? '' }} - Expired Date: {{ $certifiacte->end_formatted ?? '' }}</p>
                                </div>
                            @endforeach

                        </div>

                        <div class="cv-summary mb-4 pt-4">
                            <h4 class="mb-2 border-bottom">Project</h4>
                            <div class="row">
                                @foreach ($projects as $project)
                                    <div class="col-md-4 mb-3">
                                        <div class="cv-summary p-2 border">
                                            <h5>{{ $project->title }}</h5>
                                            <h5>Status: {{ $project->status }}</h5>
                                            <p>Role : {{ $project->role }}</p>
                                            @php
                                                $technologies = is_array($project->technologies)
                                                    ? $project->technologies
                                                    : json_decode($project->technologies, true);
                                            @endphp

                                            @if (!empty($technologies))
                                                <p> Technology:
                                                    {{ implode(', ', $technologies) }}
                                                </p>
                                            @endif
                                            @if ($project->description)
                                                <p>Description : {{ $project->description }}</p>
                                            @endif

                                            <p>Duration : {{ $project->start_formatted }} - {{ $project->end_formatted }}</p>

                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="cv-summary mb-4 pt-4">
                            <h4 class="mb-2 border-bottom">Skill</h4>
                            <div class="row">
                                @foreach ($skills as $skill)
                                    <div class="col-md-4 mb-3">
                                        <div class="cv-summary p-2 border">
                                            <h5>{{ $skill->name }}</h5>
                                            <p>{{ $skill->category->name }}</p>
                                            <p>{{ $skill->proficiency }}</p>
                                            @if ($skill->description)
                                                <p>{{ $skill->description }}</p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>



                    </div>

                </div>
                <div class="col-xxl-3">
                    <div class="score-card profile-wrap mb-4">
                        <div class="chart-container">
                            <canvas id="myGaugeChart" class="chat-flow" width="300" height="150"></canvas>

                            <div class="score-text">
                                <h3>90</h3>
                                <span>Excellent</span>
                            </div>
                        </div>
                        <div class="chart-labels">
                            <span>0</span>
                            <span>100</span>
                        </div>
                        <div
                            class="common-btn mt-4 w-100 d-flex justify-content-center text-center align-items-center text-align-content-center">
                            <a href="#">Explore My Score</a>
                        </div>

                    </div>
                    <div class="profile-wrap">
                        <div class="profile-score d-flex gap-3 align-items-center pb-3 mb-3 border-bottom">

                            <div class="profile-content">
                                <h4 class="mb-3">AI Keyword Targeting</h4>
                                <p>It helps you get more interviews by optimizing your resume with important
                                    keywords in the job description. It's super
                                    easy - let's start by adding a job description.</p>
                            </div>
                        </div>

                        <div class="label-wrap d-flex justify-content-between align-items-center gap-3 pt-3 mb-2">
                            <label class="input-label">Job Title</label>
                            <div class="toggle-switch">
                                <span>from resume</span>
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span class="slider round"></span>
                                </label>
                            </div>
                        </div>
                        <div class="input-item">
                            <input type="text" placeholder="Senior UI Designer">
                        </div>
                    </div>
                </div>

            </div>
            <div class="common-btn">
                <a href="{{ route('customer.jobs.index') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none">
                        <path
                            d="M22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12Z"
                            stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M12 8V16M16 12H8" stroke="white" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                    Next Page</a>
            </div>
        </div>
    </div>


</main>

<script>
    const gaugeDottedLine = {
        id: 'gaugeDottedLine',
        afterDraw: (chart) => {
            const {
                ctx,
                chartArea: {
                    left,
                    top,
                    width,
                    height
                }
            } = chart;
            const centerX = left + width / 2;
            const centerY = top + height;
            const radius = chart.getDatasetMeta(0).data[0].innerRadius - 5;

            ctx.save();
            ctx.beginPath();
            ctx.setLineDash([3, 5]);
            ctx.strokeStyle = '#c0c8d1';
            ctx.lineWidth = 2;
            ctx.arc(centerX, centerY, radius, Math.PI, 0);
            ctx.stroke();
            ctx.restore();
        }
    };


    const ctx = document.getElementById('myGaugeChart').getContext('2d');
    const myGaugeChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            datasets: [{
                data: [80, 10, 10],
                backgroundColor: [
                    '#8ab4f8',
                    '#3b82f6',
                    'transparent'
                ],
                borderColor: '#ffffff',
                borderWidth: 3,
                circumference: 180,
                rotation: -90,
                cutout: '75%',
                borderRadius: 5,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    enabled: false
                }
            }
        },
    });
</script>

<script>
    function setupCustomSelect(wrapper) {
        const display = wrapper.querySelector('.custom-select-display');
        const selectedText = wrapper.querySelector('.selected-text');
        const optionsList = wrapper.querySelector('.select-options');
        const options = wrapper.querySelectorAll('.select-options li');
        display.addEventListener('click', (event) => {
            event.stopPropagation();

            closeAllSelects(wrapper);

            wrapper.classList.toggle('open');
            optionsList.style.display = wrapper.classList.contains('open') ? 'block' : 'none';
        });

        options.forEach(option => {
            option.addEventListener('click', function() {

                selectedText.textContent = this.textContent;
                wrapper.classList.remove('open');
                optionsList.style.display = 'none';
            });
        });
    }

    function closeAllSelects(currentSelect = null) {
        document.querySelectorAll('.custom-select-wrapper').forEach(wrapper => {
            if (wrapper !== currentSelect) {
                wrapper.classList.remove('open');
                wrapper.querySelector('.select-options').style.display = 'none';
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.custom-select-wrapper').forEach(setupCustomSelect);

        window.addEventListener('click', () => {
            closeAllSelects();
        });
    });
</script>
@include('frontend.layout.footer')
