// SweetAlert untuk konfirmasi
function confirmAction(message) {
    return confirm(message);
}

// Auto-hide alerts
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);

    // Search functionality
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('table tbody tr');
            
            rows.forEach(function(row) {
                const text = row.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }

    // Password strength checker
    const passwordInput = document.getElementById('password');
    if (passwordInput) {
        passwordInput.addEventListener('input', function(e) {
            const password = e.target.value;
            const strength = checkPasswordStrength(password);
            updatePasswordStrength(strength);
        });
    }
});

function checkPasswordStrength(password) {
    let strength = 0;
    
    if (password.length >= 8) strength++;
    if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
    if (password.match(/\d/)) strength++;
    if (password.match(/[^a-zA-Z\d]/)) strength++;
    
    return strength;
}

function updatePasswordStrength(strength) {
    const strengthBar = document.getElementById('passwordStrength');
    const strengthText = document.getElementById('passwordStrengthText');
    
    if (!strengthBar || !strengthText) return;
    
    const strengthLabels = ['Sangat Lemah', 'Lemah', 'Sedang', 'Kuat', 'Sangat Kuat'];
    const strengthColors = ['bg-danger', 'bg-warning', 'bg-info', 'bg-primary', 'bg-success'];
    
    strengthBar.style.width = (strength * 25) + '%';
    strengthBar.className = 'progress-bar ' + strengthColors[strength];
    strengthText.textContent = strengthLabels[strength];
}

// PDF viewer controls
function zoomIn() {
    const embed = document.querySelector('embed');
    if (embed) {
        const currentWidth = embed.offsetWidth;
        embed.style.width = (currentWidth + 100) + 'px';
    }
}

function zoomOut() {
    const embed = document.querySelector('embed');
    if (embed) {
        const currentWidth = embed.offsetWidth;
        if (currentWidth > 400) {
            embed.style.width = (currentWidth - 100) + 'px';
        }
    }
}

function fitWidth() {
    const embed = document.querySelector('embed');
    if (embed) {
        embed.style.width = '100%';
    }
}

// Enhanced JavaScript functionality

// Auto-complete untuk pencarian
function initSearchAutocomplete() {
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        let timeout = null;
        
        searchInput.addEventListener('input', function(e) {
            clearTimeout(timeout);
            timeout = setTimeout(() => {
                const searchTerm = e.target.value.toLowerCase();
                filterTable(searchTerm);
            }, 300);
        });
    }
}

// Filter table dengan animasi
function filterTable(searchTerm) {
    const rows = document.querySelectorAll('table tbody tr');
    let visibleCount = 0;
    
    rows.forEach((row, index) => {
        const text = row.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            row.style.display = '';
            row.style.animation = `fadeIn 0.3s ease ${index * 0.1}s both`;
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    // Show no results message
    const noResults = document.getElementById('noResults');
    if (noResults) {
        noResults.style.display = visibleCount === 0 ? 'block' : 'none';
    }
}

// Chart.js integration untuk statistik
function initCharts() {
    const ctx = document.getElementById('statsChart');
    if (ctx) {
        const chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
                datasets: [{
                    label: 'Peminjaman',
                    data: [12, 19, 3, 5, 2, 3],
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
}

// PDF viewer enhancements
function initPDFViewer() {
    const embed = document.querySelector('embed[type="application/pdf"]');
    if (embed) {
        // Add PDF controls
        const controls = document.createElement('div');
        controls.className = 'pdf-controls';
        controls.innerHTML = `
            <button class="btn btn-primary" onclick="zoomIn()" title="Zoom In">
                <i class="fas fa-search-plus"></i>
            </button>
            <button class="btn btn-primary" onclick="zoomOut()" title="Zoom Out">
                <i class="fas fa-search-minus"></i>
            </button>
            <button class="btn btn-primary" onclick="fitWidth()" title="Fit Width">
                <i class="fas fa-arrows-alt-h"></i>
            </button>
        `;
        document.body.appendChild(controls);
    }
}

// Form validation enhancements
function initFormValidation() {
    const forms = document.querySelectorAll('form[needs-validation]');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });
}

// Real-time notifications
function initNotifications() {
    // Check for new notifications every 30 seconds
    setInterval(() => {
        fetch('check_notifications.php')
            .then(response => response.json())
            .then(data => {
                if (data.new_notifications > 0) {
                    updateNotificationBadge(data.new_notifications);
                    showNotificationToast(data.last_notification);
                }
            });
    }, 30000);
}

function updateNotificationBadge(count) {
    const badge = document.querySelector('.notification-badge');
    if (badge) {
        badge.textContent = count;
        badge.style.display = count > 0 ? 'inline' : 'none';
    }
}

function showNotificationToast(notification) {
    // Implement toast notification
    const toast = document.createElement('div');
    toast.className = 'toast notification-toast';
    toast.innerHTML = `
        <div class="toast-header">
            <strong class="me-auto">Notifikasi</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
        </div>
        <div class="toast-body">
            ${notification.message}
        </div>
    `;
    document.body.appendChild(toast);
    new bootstrap.Toast(toast).show();
}

// Initialize all functionality when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    initSearchAutocomplete();
    initCharts();
    initPDFViewer();
    initFormValidation();
    initNotifications();
    
    // Add loading states to buttons
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function() {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.innerHTML = '<span class="loading"></span> Loading...';
                submitBtn.disabled = true;
            }
        });
    });
});

// Utility function untuk format tanggal
function formatDate(dateString) {
    const options = { 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    };
    return new Date(dateString).toLocaleDateString('id-ID', options);
}

// Utility function untuk format currency
function formatCurrency(amount) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR'
    }).format(amount);
}