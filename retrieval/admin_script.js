document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('adminLoginForm');
    const loginResponse = document.getElementById('loginResponse');
    

    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            loginResponse.className = 'status-box';
            loginResponse.innerHTML = '<span class="status-message">⏳ Authenticating...</span>';

            const formData = new FormData(loginForm);

            fetch('admin_login.php', { 
                method: 'POST',
                body: formData 
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    
                    window.location.href = 'admin_dashboard.php';
                } else {
                    loginResponse.className = 'status-box error';
                    loginResponse.innerHTML = `<span class="status-message">❌ Login Failed: ${data.message}</span>`;
                }
            })
            .catch(error => {
                console.error('Login error:', error);
                loginResponse.className = 'status-box error';
                loginResponse.innerHTML = '<span class="status-message">❌ Network or server error during login.</span>';
            });
        });
    }

  
    const dashboard = document.getElementById('adminDashboard');
    if (dashboard) {
        dashboard.addEventListener('click', function(e) {
            if (e.target.tagName === 'BUTTON' && e.target.classList.contains('status-btn')) {
                const button = e.target;
                const requestId = button.dataset.id;
                const newStatus = button.dataset.status;
                // const row = button.closest('tr');

                if (!confirm(`Are you sure you want to change status to "${newStatus.toUpperCase()}" for request ID ${requestId}?`)) {
                    return;
                }

                button.disabled = true;
                // row.style.opacity = 0.5;

                const formData = new FormData();
                formData.append('action', 'update_status');
                formData.append('request_id', requestId);
                formData.append('new_status', newStatus);

                fetch('admin_dashboard.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                    
                        window.location.reload(); 
                    } else {
                        alert('Update Failed: ' + data.message);
                        button.disabled = false;
                        // row.style.opacity = 1;
                    }
                })
                .catch(error => {
                    console.error('Update error:', error);
                    alert('A system error occurred during update.');
                    button.disabled = false;
                    // row.style.opacity = 1;
                });
            }
        });
    }
});