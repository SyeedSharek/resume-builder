// Dashboard page custom scripts (migrated from index.blade.php)

// Chart data from backend
const chartData = window.dashboardChartData || [];

// Resume actions
function deleteResume(id) {
	if (confirm('Are you sure you want to delete this resume?')) {
		fetch(`/customer/resumes/${id}`, {
			method: 'DELETE',
			headers: {
				'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
				'Accept': 'application/json'
			}
		})
		.then(response => response.json())
		.then(data => {
			if (data.success) {
				showSuccess('Resume deleted successfully!');
				setTimeout(() => location.reload(), 1000);
			} else {
				showError('Failed to delete resume');
			}
		})
		.catch(error => {
			showError('An error occurred');
		});
	}
}

// Event form submission
document.getElementById('eventForm')?.addEventListener('submit', function(e) {
	e.preventDefault();
	const formData = new FormData(this);
	fetch(this.action, {
		method: 'POST',
		body: formData,
		headers: {
			'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
			'Accept': 'application/json'
		}
	})
	.then(response => response.json())
	.then(data => {
		if (data.success) {
			showSuccess(data.message || 'Event created successfully!');
			const modal = bootstrap.Modal.getInstance(document.getElementById('eventModal'));
			modal.hide();
			this.reset();
			setTimeout(() => location.reload(), 1000);
		} else {
			showError('Failed to create event');
		}
	})
	.catch(error => {
		showError('An error occurred');
	});
});

// Resume form submission
document.getElementById('createResumeForm')?.addEventListener('submit', function(e) {
	e.preventDefault();
	const formData = new FormData(this);
	fetch(this.action, {
		method: 'POST',
		body: formData,
		headers: {
			'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
			'Accept': 'application/json'
		}
	})
	.then(response => {
		if (response.redirected) {
			showSuccess('Resume created successfully!');
			window.location.href = response.url;
		} else {
			return response.json();
		}
	})
	.then(data => {
		if (data && data.success) {
			showSuccess('Resume created successfully!');
			const modal = bootstrap.Modal.getInstance(document.getElementById('createResumeModal'));
			modal.hide();
			this.reset();
			setTimeout(() => location.reload(), 1000);
		} else if (data && !data.success) {
			showError(data.message || 'Failed to create resume');
		}
	})
	.catch(error => {
		showError('An error occurred');
	});
});
