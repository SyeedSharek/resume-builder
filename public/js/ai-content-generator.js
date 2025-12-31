// Ensure CSRF token is available
if (!document.querySelector('meta[name="csrf-token"]')) {
    const meta = document.createElement('meta');
    meta.name = 'csrf-token';
    meta.content = document.querySelector('input[name="_token"]')?.value || '';
    document.head.appendChild(meta);
}

// AI Content Generator
const AIContentGenerator = {
    apiUrl: '/api/ai/generate-content',
    
    async generateContent(type) {
        const promptInput = document.getElementById(`ai-prompt-input-${type}`);
        const prompt = promptInput.value.trim();
        
        if (!prompt) {
            this.showError(type, 'Please enter a description first');
            return;
        }
        
        this.showLoading(type, true);
        
        try {
            const response = await fetch(this.apiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ prompt, type })
            });
            
            const result = await response.json();
            
            if (result.success) {
                this.fillFormFields(type, result.data);
                this.showSuccess(type, 'Content generated successfully!');
            } else {
                this.showError(type, result.error || 'Failed to generate content');
            }
        } catch (error) {
            this.showError(type, 'Network error. Please try again.');
        } finally {
            this.showLoading(type, false);
        }
    },
    
    fillFormFields(type, data) {
        const form = document.getElementById(`${type}Form`) || document.getElementById(`${type}sForm`);
        if (!form) return;
        
        Object.keys(data).forEach(key => {
            const field = form.querySelector(`[name="${key}"]`);
            if (field && data[key]) {
                if (field.type === 'checkbox') {
                    field.checked = data[key];
                } else {
                    field.value = data[key];
                }
            }
        });
    },
    
    showLoading(type, show) {
        const loading = document.getElementById(`ai-loading-${type}`);
        if (loading) {
            loading.style.display = show ? 'block' : 'none';
        }
    },
    
    showSuccess(type, message) {
        this.showMessage(type, message, 'success');
    },
    
    showError(type, message) {
        this.showMessage(type, message, 'danger');
    },
    
    showMessage(type, message, alertType) {
        const container = document.getElementById(`ai-prompt-${type}`);
        if (!container) return;
        
        // Remove existing alerts
        const existingAlert = container.querySelector('.alert');
        if (existingAlert) {
            existingAlert.remove();
        }
        
        const alert = document.createElement('div');
        alert.className = `alert alert-${alertType} alert-dismissible fade show mt-2`;
        alert.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        container.appendChild(alert);
        
        // Auto-remove success messages
        if (alertType === 'success') {
            setTimeout(() => {
                if (alert.parentNode) {
                    alert.remove();
                }
            }, 3000);
        }
    }
};

// Global functions for blade templates
function toggleAIPrompt(type) {
    const content = document.getElementById(`ai-prompt-${type}`);
    const icon = document.getElementById(`ai-toggle-${type}`);
    
    if (content.style.display === 'none') {
        content.style.display = 'block';
        icon.className = 'bi bi-chevron-up';
    } else {
        content.style.display = 'none';
        icon.className = 'bi bi-chevron-down';
    }
}

function generateAIContent(type) {
    AIContentGenerator.generateContent(type);
}

function clearAIContent(type) {
    const promptInput = document.getElementById(`ai-prompt-input-${type}`);
    if (promptInput) {
        promptInput.value = '';
    }
    
    // Clear any existing messages
    const container = document.getElementById(`ai-prompt-${type}`);
    if (container) {
        const alert = container.querySelector('.alert');
        if (alert) {
            alert.remove();
        }
    }
}

function fillSample(type, sample) {
    const promptInput = document.getElementById(`ai-prompt-input-${type}`);
    if (promptInput) {
        promptInput.value = sample;
    }
}