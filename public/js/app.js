/**
 * SMARTFIX Application Scripts
 */

// Utility Functions
const Utils = {
    // CSRF Token
    getCsrfToken() {
        const token = document.querySelector('input[name="csrf_token"]');
        return token ? token.value : '';
    },
    
    // Format date
    formatDate(dateString) {
        const options = { year: 'numeric', month: 'short', day: 'numeric' };
        return new Date(dateString).toLocaleDateString('id-ID', options);
    },
    
    // Format datetime
    formatDateTime(dateString) {
        const options = { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' };
        return new Date(dateString).toLocaleDateString('id-ID', options);
    },
    
    // Make API request
    async apiRequest(url, method = 'GET', data = null) {
        const options = {
            method,
            headers: {
                'Content-Type': 'application/json',
            }
        };
        
        if (data) {
            options.body = JSON.stringify(data);
        }
        
        try {
            const response = await fetch(url, options);
            return await response.json();
        } catch (error) {
            console.error('API Error:', error);
            return { success: false, message: 'Terjadi kesalahan' };
        }
    },
    
    // Show notification
    showNotification(message, type = 'info', duration = 3000) {
        const alert = document.createElement('div');
        alert.className = `alert alert-${type} fade-in`;
        alert.innerHTML = `
            <div>${message}</div>
            <button type="button" class="btn-close" data-dismiss="alert"></button>
        `;
        
        document.body.insertBefore(alert, document.body.firstChild);
        
        setTimeout(() => {
            alert.remove();
        }, duration);
    },
    
    // Show loading
    showLoading(target) {
        target.innerHTML = '<div class="spinner"></div>';
    },
    
    // Validate form
    validateForm(formId) {
        const form = document.getElementById(formId);
        if (!form) return false;
        
        return form.checkValidity() === false ? false : true;
    }
};

// DOM Ready
document.addEventListener('DOMContentLoaded', function() {
    // Close alerts
    document.querySelectorAll('.btn-close').forEach(btn => {
        btn.addEventListener('click', function() {
            this.closest('.alert').remove();
        });
    });
    
    // Form submission
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!this.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            this.classList.add('was-validated');
        });
    });
    
    // Mobile Hamburger Menu Toggle
    const hamburgerBtn = document.getElementById('hamburger-btn');
    const closeBtn = document.getElementById('sidebar-close-btn');
    const sidebarWrapper = document.getElementById('sidebar-wrapper');
    const sidebarOverlay = document.getElementById('sidebar-overlay');
    
    // Debug logging
    console.log('🔍 Mobile Menu Setup:');
    console.log('  - Hamburger button:', hamburgerBtn ? '✅' : '❌');
    console.log('  - Close button:', closeBtn ? '✅' : '❌');
    console.log('  - Sidebar wrapper:', sidebarWrapper ? '✅' : '❌');
    console.log('  - Sidebar overlay:', sidebarOverlay ? '✅' : '❌');
    console.log('  - Screen width:', window.innerWidth);
    
    if (hamburgerBtn && sidebarWrapper && sidebarOverlay) {
        console.log('✅ All mobile menu elements found! Initializing...');
        
        // Helper function to toggle body scroll
        function toggleBodyScroll(disable) {
            if (disable) {
                document.body.style.overflow = 'hidden';
                document.body.style.height = '100vh';
            } else {
                document.body.style.overflow = '';
                document.body.style.height = '';
            }
        }

        // Toggle sidebar on hamburger click
        hamburgerBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('🔷 Hamburger clicked! Current state:', sidebarWrapper.classList.contains('active') ? 'open' : 'closed');
            const isActive = sidebarWrapper.classList.toggle('active');
            sidebarOverlay.classList.toggle('active');
            toggleBodyScroll(isActive);
            console.log('✅ New state:', isActive ? 'OPEN' : 'CLOSED');
        });
        
        // Close sidebar on close button click
        if (closeBtn) {
            closeBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                console.log('✕ Close button clicked');
                sidebarWrapper.classList.remove('active');
                sidebarOverlay.classList.remove('active');
                toggleBodyScroll(false);
            });
        }
        
        // Close sidebar on overlay click
        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', function(e) {
                console.log('🌑 Overlay clicked');
                sidebarWrapper.classList.remove('active');
                sidebarOverlay.classList.remove('active');
                toggleBodyScroll(false);
            });
        }
        
        // Close sidebar when menu link is clicked
        const sidebarLinks = document.querySelectorAll('.sidebar-menu .menu-link');
        console.log('📌 Found', sidebarLinks.length, 'menu links');
        sidebarLinks.forEach((link, index) => {
            link.addEventListener('click', function() {
                console.log('📌 Menu link #' + index + ' clicked:', this.querySelector('span').textContent);
                setTimeout(() => {
                    if (window.innerWidth < 992) {
                        sidebarWrapper.classList.remove('active');
                        sidebarOverlay.classList.remove('active');
                        toggleBodyScroll(false);
                        console.log('✅ Sidebar closed after menu click');
                    }
                }, 100);
            });
        });
        
        // Close sidebar on window resize to desktop
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 992) {
                console.log('📐 Window resized to desktop size:', window.innerWidth);
                sidebarWrapper.classList.remove('active');
                sidebarOverlay.classList.remove('active');
                toggleBodyScroll(false);
            }
        });

        // Prevent sidebar from scrolling body
        const sidebarMenu = sidebarWrapper.querySelector('.sidebar-menu');
        if (sidebarMenu) {
            sidebarMenu.addEventListener('touchmove', function(e) {
                // Allow touch scroll on menu itself
            }, { passive: true });
        }
    } else {
        console.error('❌ Mobile menu setup FAILED!');
        if (!hamburgerBtn) console.error('  - Hamburger button NOT FOUND');
        if (!sidebarWrapper) console.error('  - Sidebar wrapper NOT FOUND');
        if (!sidebarOverlay) console.error('  - Sidebar overlay NOT FOUND');
    }
});

// Category change event
function onCategoryChange() {
    const categoryId = document.getElementById('category_id').value;
    const subcategorySelect = document.getElementById('subcategory_id');
    
    if (!categoryId) {
        subcategorySelect.innerHTML = '<option value="">Pilih Subkategori</option>';
        return;
    }
    
    // Fetch subcategories via AJAX
    const formData = new FormData();
    formData.append('category_id', categoryId);
    formData.append('csrf_token', Utils.getCsrfToken());
    
    fetch('/SMARTFIX/public/index.php?page=get-subcategories', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            subcategorySelect.innerHTML = '<option value="">Pilih Subkategori</option>';
            data.subcategories.forEach(sub => {
                const option = document.createElement('option');
                option.value = sub.id;
                option.textContent = sub.name;
                subcategorySelect.appendChild(option);
            });
        }
    })
    .catch(error => console.error('Error:', error));
}

// Rating submission
function submitRating(reportId) {
    const rating = document.getElementById(`rating_${reportId}`).value;
    const comment = document.getElementById(`comment_${reportId}`).value;
    
    if (!rating) {
        Utils.showNotification('Pilih rating terlebih dahulu', 'warning');
        return;
    }
    
    const formData = new FormData();
    formData.append('report_id', reportId);
    formData.append('rating', rating);
    formData.append('comment', comment);
    formData.append('csrf_token', Utils.getCsrfToken());
    
    fetch('/SMARTFIX/public/index.php?page=submit-rating', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Utils.showNotification('Rating berhasil disimpan', 'success');
            document.getElementById(`rating-form-${reportId}`).reset();
        } else {
            Utils.showNotification(data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Utils.showNotification('Terjadi kesalahan', 'danger');
    });
}

// Start repair
function startRepair(reportId) {
    if (!confirm('Mulai perbaikan?')) return;
    
    const formData = new FormData();
    formData.append('report_id', reportId);
    formData.append('csrf_token', Utils.getCsrfToken());
    
    fetch('/SMARTFIX/public/index.php?page=start-repair', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Utils.showNotification('Perbaikan dimulai', 'success');
            setTimeout(() => location.reload(), 1500);
        } else {
            Utils.showNotification(data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Utils.showNotification('Terjadi kesalahan', 'danger');
    });
}

// Complete task
function completeTask(reportId) {
    if (!confirm('Tandai perbaikan selesai?')) return;
    
    const formData = new FormData();
    formData.append('report_id', reportId);
    formData.append('csrf_token', Utils.getCsrfToken());
    
    fetch('/SMARTFIX/public/index.php?page=complete-task', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Utils.showNotification('Task selesai', 'success');
            setTimeout(() => location.reload(), 1500);
        } else {
            Utils.showNotification(data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Utils.showNotification('Terjadi kesalahan', 'danger');
    });
}

// Verify report (Admin)
function verifyReport(reportId) {
    if (!confirm('Verifikasi laporan ini?')) return;
    
    const formData = new FormData();
    formData.append('report_id', reportId);
    formData.append('csrf_token', Utils.getCsrfToken());
    
    fetch('/SMARTFIX/public/index.php?page=verify-report', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Utils.showNotification('Laporan berhasil diverifikasi', 'success');
            setTimeout(() => location.reload(), 1500);
        } else {
            Utils.showNotification(data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Utils.showNotification('Terjadi kesalahan', 'danger');
    });
}

// Reject report (Admin)
function rejectReport(reportId) {
    const reason = prompt('Alasan penolakan:');
    if (!reason) return;
    
    const formData = new FormData();
    formData.append('report_id', reportId);
    formData.append('reason', reason);
    formData.append('csrf_token', Utils.getCsrfToken());
    
    fetch('/SMARTFIX/public/index.php?page=reject-report', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Utils.showNotification('Laporan berhasil ditolak', 'success');
            setTimeout(() => location.reload(), 1500);
        } else {
            Utils.showNotification(data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Utils.showNotification('Terjadi kesalahan', 'danger');
    });
}
