document.addEventListener('DOMContentLoaded', function() {
    const submissionForm = document.getElementById('submissionForm');
    const trackingForm = document.getElementById('trackingForm');
    const submissionResponse = document.getElementById('submissionResponse');
    const trackingResponse = document.getElementById('trackingResponse');
    const submitRequestBtn = document.getElementById('submitRequestBtn');
    const submitTrackBtn = document.getElementById('submitTrackBtn');

  
    submissionForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        submissionResponse.className = 'status-box';
        submissionResponse.innerHTML = '<span class="status-message">⏳ Submitting request...</span>';
        submitRequestBtn.disabled = true;

        const formData = new FormData(submissionForm);

        fetch('process_request.php', { 
            method: 'POST',
            body: formData 
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                submissionResponse.className = 'status-box success';
                submissionResponse.innerHTML = `<span class="status-message">✅ Success! ${data.message} Your Reference No. is: <strong>${data.ref}</strong>. Keep it safe!</span>`;
                submissionForm.reset();
            } else {
                submissionResponse.className = 'status-box error';
                submissionResponse.innerHTML = `<span class="status-message">❌ Error: ${data.message}</span>`;
            }
        })
        .catch(error => {
            console.error('Submission error:', error);
            submissionResponse.className = 'status-box error';
            submissionResponse.innerHTML = '<span class="status-message">❌ A network error occurred during submission.</span>';
        })
        .finally(() => {
            submitRequestBtn.disabled = false;
        });
    });


  
    trackingForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const requestRef = document.getElementById('request_ref').value; 
        
        trackingResponse.className = 'status-box';
        trackingResponse.innerHTML = '<span class="status-message">⏳ Searching for request status...</span>';
        submitTrackBtn.disabled = true;

        const formData = new FormData(trackingForm);

        fetch('retrieve_status.php', { 
            method: 'POST',
            body: formData 
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const statusClass = data.status.toLowerCase();
                trackingResponse.className = `status-box success`;
                trackingResponse.innerHTML = `
                    <span class="status-message">${data.message}</span>
                    <span class="current-status key-item ${statusClass}">STATUS: ${data.status}</span>
                `;
            } else {
                trackingResponse.className = 'status-box error';
                trackingResponse.innerHTML = `<span class="status-message">❌ Error: ${data.message}</span>`;
            }
        })
        .catch(error => {
            console.error('Tracking error:', error);
            trackingResponse.className = 'status-box error';
            trackingResponse.innerHTML = '<span class="status-message">❌ A network or server error occurred. Please try again.</span>';
        })
        .finally(() => {
            submitTrackBtn.disabled = false;
        });
    });
});