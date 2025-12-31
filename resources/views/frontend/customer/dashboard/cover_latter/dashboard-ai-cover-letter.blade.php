@include('frontend.layout.header2')

<main>

    <div class="dashboard-area section-padding-3">
        <div class="container-fluid mlr-100">
               @include('frontend.layout.menu.dashboard-menu')
            <div class="row">
                <div class="col-xxl-9 col-xl-8 col-lg-8 col-md-12">
                    <div class="common-wrapper mb-4">
                        <div class="ready-cv d-flex flex-column gap-3 justify-content-center align-items-center text-center">
                            <div class="cv-info-top">
                                <div class="cv-info-name">
                                    <h3>AI Cover Letter Generator</h3>
                                </div>
                                <div class="cv-info-more">
                                    <p>Generate a personalized cover letter using AI based on your resume and job description.</p>
                                </div>
                            </div>
                        </div>
                        <div class="cv-summary mb-4">
                            <h4 class="mb-2 border-bottom">Job Details</h4>
                            <form>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="jobTitle" class="form-label">Job Title</label>
                                        <input type="text" class="form-control" id="jobTitle" placeholder="e.g., Software Engineer">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="companyName" class="form-label">Company Name</label>
                                        <input type="text" class="form-control" id="companyName" placeholder="e.g., Tech Corp">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="jobDescription" class="form-label">Job Description</label>
                                    <textarea class="form-control" id="jobDescription" rows="4" placeholder="Paste the job description here..."></textarea>
                                </div>
                                <button type="button" class="btn btn-primary" id="generateBtn">Generate Cover Letter</button>
                            </form>
                        </div>
                        <div class="experience">
                            <h4 class="mb-3 border-bottom">Generated Cover Letter</h4>
                        </div>
                        <div class="cv-body p-3 bg-white rounded-1" id="coverLetterOutput" style="display: none;">
                            <div class="cv-body-text mb-4">
                                <h5>Your Personalized Cover Letter</h5>
                                <div id="coverLetterContent">
                                    <!-- AI-generated content will be inserted here -->
                                </div>
                            </div>
                            <div class="d-flex justify-content-between">
                                <button class="btn btn-secondary" id="editBtn">Edit</button>
                                <button class="btn btn-success" id="downloadBtn">Download PDF</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-xl-4 col-lg-4 col-md-12">
                    <div class="score-card profile-wrap mb-4">
                        <div class="chart-container">
                            <canvas id="aiScoreChart" class="chat-flow" width="300" height="150"></canvas>
                            <div class="score-text">
                                <h3 id="aiScore">85</h3>
                                <span>AI Match Score</span>
                            </div>
                        </div>
                        <div class="chart-labels">
                            <span>0</span>
                            <span>100</span>
                        </div>
                        <div class="common-btn mt-4 w-100 d-flex justify-content-center text-center align-items-center">
                            <a href="#">View Details</a>
                        </div>
                    </div>
                    <div class="profile-wrap">
                        <div class="profile-score d-flex gap-3 align-items-center pb-3 mb-3 border-bottom">
                            <div class="profile-content">
                                <h4 class="mb-3">AI Suggestions</h4>
                                <p>Get tailored suggestions to improve your cover letter's effectiveness based on the job description.</p>
                            </div>
                        </div>
                        <div class="suggestions-list">
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="fa-solid fa-lightbulb text-warning"></i> Highlight relevant experience</li>
                                <li class="mb-2"><i class="fa-solid fa-lightbulb text-warning"></i> Use keywords from job description</li>
                                <li class="mb-2"><i class="fa-solid fa-lightbulb text-warning"></i> Keep it concise and professional</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="common-btn">
                <a href="{{ route('customer.finished.index') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M12 8V16M16 12H8" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    Back to Resume</a>
            </div>
        </div>
    </div>

</main>

<script>
    // AI Score Chart
    const aiCtx = document.getElementById('aiScoreChart').getContext('2d');
    const aiGaugeChart = new Chart(aiCtx, {
        type: 'doughnut',
        data: {
            datasets: [{
                data: [75, 15, 10],
                backgroundColor: [
                    '#10b981',
                    '#34d399',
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

    // Simple AI Cover Letter Generation (Placeholder)
    document.getElementById('generateBtn').addEventListener('click', function() {
        const jobTitle = document.getElementById('jobTitle').value;
        const companyName = document.getElementById('companyName').value;
        const jobDescription = document.getElementById('jobDescription').value;

        if (!jobTitle || !companyName || !jobDescription) {
            alert('Please fill in all fields.');
            return;
        }

        // Placeholder AI-generated content
        const coverLetter = `
        <p>Dear Hiring Manager,</p>
        <p>I am excited to apply for the ${jobTitle} position at ${companyName}. With my background in [Your Field], I am confident in my ability to contribute to your team.</p>
        <p>Based on the job description, I noticed the emphasis on [Key Skill from JD]. In my previous role, I [Relevant Experience].</p>
        <p>I would welcome the opportunity to discuss how my skills and experiences align with the needs of ${companyName}.</p>
        <p>Thank you for considering my application.</p>
        <p>Best regards,<br>[Your Name]</p>
    `;

        document.getElementById('coverLetterContent').innerHTML = coverLetter;
        document.getElementById('coverLetterOutput').style.display = 'block';
        document.getElementById('aiScore').textContent = '90'; // Update score
    });
</script>

@include('frontend.layout.footer')
