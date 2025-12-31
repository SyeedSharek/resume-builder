<!DOCTYPE html>
<html>
<head>
    <title>AI Test</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>AI Content Generator Test</h2>
        
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Type:</label>
                    <select class="form-control" id="testType">
                        <option value="experience">Experience</option>
                        <option value="education">Education</option>
                        <option value="project">Project</option>
                        <option value="skill">Skill</option>
                        <option value="certification">Certification</option>
                        <option value="award">Award</option>
                        <option value="volunteering">Volunteering</option>
                        <option value="publication">Publication</option>
                        <option value="reference">Reference</option>
                        <option value="hobby">Hobby</option>
                        <option value="language">Language</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Prompt:</label>
                    <textarea class="form-control" id="testPrompt" rows="3" placeholder="Enter your prompt here...">Senior software engineer at Google</textarea>
                </div>
                
                <button class="btn btn-primary" onclick="testAI()">Test AI Generation</button>
                
                <div id="loading" style="display: none;" class="mt-3">
                    <div class="spinner-border text-primary" role="status"></div>
                    <span class="ms-2">Generating content...</span>
                </div>
            </div>
            
            <div class="col-md-6">
                <h5>Generated Content:</h5>
                <pre id="result" class="bg-light p-3" style="min-height: 200px;"></pre>
            </div>
        </div>
    </div>

    <script>
        async function testAI() {
            const type = document.getElementById('testType').value;
            const prompt = document.getElementById('testPrompt').value;
            const loading = document.getElementById('loading');
            const result = document.getElementById('result');
            
            loading.style.display = 'block';
            result.textContent = '';
            
            try {
                const response = await fetch('/api/ai/generate-content', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ prompt, type })
                });
                
                const data = await response.json();
                result.textContent = JSON.stringify(data, null, 2);
            } catch (error) {
                result.textContent = 'Error: ' + error.message;
            } finally {
                loading.style.display = 'none';
            }
        }
    </script>
</body>
</html>