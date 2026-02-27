// Medical Booking Website JavaScript

document.addEventListener('DOMContentLoaded', function () {
    // Smooth scrolling for navigation links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Search functionality
    const searchBtn = document.querySelector('.search-btn');
    const searchInputs = document.querySelector('.search-inputs');

    if (searchBtn) {
        searchBtn.addEventListener('click', performSearch);
    }

    function performSearch() {
        const specialty = document.getElementById('specialty')?.value;
        const city = document.getElementById('city')?.value;
        const searchText = document.querySelector('.search-inputs input')?.value;

        console.log('Searching for:', { specialty, city, searchText });

        // Show loading state
        searchBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري البحث...';

        // Simulate search (replace with actual API call)
        setTimeout(() => {
            searchBtn.innerHTML = '<i class="fas fa-search"></i> بحث';

            // Scroll to doctors section
            document.getElementById('doctors')?.scrollIntoView({ behavior: 'smooth' });

            // Show results message
            showNotification('تم العثور على نتائج بحث متعددة', 'success');
        }, 1000);
    }

    // Booking buttons
    document.querySelectorAll('.btn-book').forEach(button => {
        button.addEventListener('click', function () {
            const doctorCard = this.closest('.doctor-card');
            const doctorName = doctorCard?.querySelector('h3')?.textContent;

            if (doctorName) {
                openBookingModal(doctorName);
            }
        });
    });

    // Hospital view buttons
    document.querySelectorAll('.btn-view').forEach(button => {
        button.addEventListener('click', function () {
            const hospitalCard = this.closest('.hospital-card');
            const hospitalName = hospitalCard?.querySelector('h3')?.textContent;

            if (hospitalName) {
                showHospitalDetails(hospitalName);
            }
        });
    });

    // Specialty cards click
    document.querySelectorAll('.specialty-card').forEach(card => {
        card.addEventListener('click', function () {
            const specialtyName = this.querySelector('h3')?.textContent;

            if (specialtyName) {
                // Set specialty in search and scroll to search
                const specialtySelect = document.getElementById('specialty');
                if (specialtySelect) {
                    // Find matching option
                    Array.from(specialtySelect.options).forEach(option => {
                        if (option.text.includes(specialtyName)) {
                            specialtySelect.value = option.value;
                        }
                    });
                }

                document.querySelector('.hero')?.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    // Login button
    document.querySelector('.btn-login')?.addEventListener('click', function () {
        openModal('تسجيل دخول', `
            <form id="login-form">
                <div class="form-group">
                    <label>البريد الإلكتروني</label>
                    <input type="email" required placeholder="أدخل بريدك الإلكتروني">
                </div>
                <div class="form-group">
                    <label>كلمة المرور</label>
                    <input type="password" required placeholder="أدخل كلمة المرور">
                </div>
                <button type="submit" class="btn-submit">تسجيل دخول</button>
                <p class="modal-link">ليس لديك حساب؟ <a href="#">سجل الآن</a></p>
            </form>
        `);
    });

    // Signup button
    document.querySelector('.btn-signup')?.addEventListener('click', function () {
        openModal('حساب جديد', `
            <form id="signup-form">
                <div class="form-group">
                    <label>الاسم</label>
                    <input type="text" required placeholder="أدخل اسمك">
                </div>
                <div class="form-group">
                    <label>البريد الإلكتروني</label>
                    <input type="email" required placeholder="أدخل بريدك الإلكتروني">
                </div>
                <div class="form-group">
                    <label>رقم الهاتف</label>
                    <input type="tel" required placeholder="أدخل رقم هاتفك">
                </div>
                <div class="form-group">
                    <label>كلمة المرور</label>
                    <input type="password" required placeholder="أدخل كلمة مرور">
                </div>
                <button type="submit" class="btn-submit">إنشاء حساب</button>
            </form>
        `);
    });

    // Modal functions
    function openModal(title, content) {
        const modal = document.createElement('div');
        modal.className = 'modal';
        modal.innerHTML = `
            <div class="modal-content">
                <span class="modal-close">&times;</span>
                <h2>${title}</h2>
                ${content}
            </div>
        `;
        document.body.appendChild(modal);

        // Add modal styles dynamically
        const modalStyles = document.createElement('style');
        modalStyles.textContent = `
            .modal {
                display: flex;
                position: fixed;
                z-index: 2000;
                left: 0;
                top: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0,0,0,0.5);
                align-items: center;
                justify-content: center;
            }
            .modal-content {
                background-color: white;
                padding: 30px;
                border-radius: 15px;
                max-width: 400px;
                width: 90%;
                position: relative;
                animation: slideDown 0.3s ease;
            }
            @keyframes slideDown {
                from { transform: translateY(-50px); opacity: 0; }
                to { transform: translateY(0); opacity: 1; }
            }
            .modal-close {
                position: absolute;
                top: 15px;
                right: 20px;
                font-size: 28px;
                cursor: pointer;
                color: #999;
            }
            .modal-close:hover { color: #333; }
            .modal-content h2 {
                text-align: center;
                margin-bottom: 20px;
                color: #00b894;
            }
            .form-group {
                margin-bottom: 15px;
            }
            .form-group label {
                display: block;
                margin-bottom: 5px;
                font-weight: 600;
            }
            .form-group input {
                width: 100%;
                padding: 12px;
                border: 2px solid #eee;
                border-radius: 8px;
                font-size: 14px;
            }
            .form-group input:focus {
                outline: none;
                border-color: #00b894;
            }
            .btn-submit {
                width: 100%;
                padding: 14px;
                background-color: #00b894;
                color: white;
                border: none;
                border-radius: 8px;
                font-size: 16px;
                font-weight: 600;
                cursor: pointer;
                transition: background-color 0.3s;
            }
            .btn-submit:hover {
                background-color: #00a383;
            }
            .modal-link {
                text-align: center;
                margin-top: 15px;
            }
            .modal-link a {
                color: #00b894;
                font-weight: 600;
            }
        `;
        document.head.appendChild(modalStyles);

        // Close modal
        modal.querySelector('.modal-close').addEventListener('click', () => {
            modal.remove();
            modalStyles.remove();
        });

        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.remove();
                modalStyles.remove();
            }
        });
    }

    // Booking Modal
    function openBookingModal(doctorName) {
        openModal('حجز موعد', `
            <div class="booking-info">
                <p><strong>الطبيب:</strong> ${doctorName}</p>
            </div>
            <form id="booking-form">
                <div class="form-group">
                    <label>اختر الموعد</label>
                    <input type="date" required>
                </div>
                <div class="form-group">
                    <label>الوقت</label>
                    <select required>
                        <option value="">اختر الوقت</option>
                        <option value="09:00">09:00 صباحاً</option>
                        <option value="10:00">10:00 صباحاً</option>
                        <option value="11:00">11:00 صباحاً</option>
                        <option value="12:00">12:00 ظهراً</option>
                        <option value="14:00">02:00 ظهراً</option>
                        <option value="15:00">03:00 ظهراً</option>
                        <option value="16:00">04:00 ظهراً</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>اسم المريض</label>
                    <input type="text" required placeholder="أدخل اسم المريض">
                </div>
                <div class="form-group">
                    <label>رقم الهاتف</label>
                    <input type="tel" required placeholder="أدخل رقم الهاتف">
                </div>
                <div class="form-group">
                    <label>ملاحظات</label>
                    <textarea placeholder="أي ملاحظات خاصة"></textarea>
                </div>
                <button type="submit" class="btn-submit">تأكيد الحجز</button>
            </form>
        `);

        // Add select and textarea styles
        const style = document.createElement('style');
        style.textContent = `
            .form-group select, .form-group textarea {
                width: 100%;
                padding: 12px;
                border: 2px solid #eee;
                border-radius: 8px;
                font-size: 14px;
                font-family: inherit;
            }
            .form-group textarea {
                min-height: 80px;
                resize: vertical;
            }
            .booking-info {
                background: #f5f6fa;
                padding: 15px;
                border-radius: 8px;
                margin-bottom: 20px;
                text-align: center;
            }
        `;
        document.head.appendChild(style);

        // Handle form submission
        document.getElementById('booking-form')?.addEventListener('submit', function (e) {
            e.preventDefault();
            showNotification('تم حجز موعدك بنجاح!', 'success');
            document.querySelector('.modal')?.remove();
            style.remove();
        });
    }

    // Hospital Details
    function showHospitalDetails(hospitalName) {
        showNotification(`جاري تحميل معلومات ${hospitalName}...`, 'info');
    }

    // Notification function
    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.innerHTML = `
            <span>${message}</span>
            <button class="notification-close">&times;</button>
        `;

        // Add notification styles
        const notifStyles = document.createElement('style');
        notifStyles.textContent = `
            .notification {
                position: fixed;
                top: 100px;
                right: 20px;
                padding: 15px 20px;
                border-radius: 8px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 15px;
                z-index: 3000;
                animation: slideIn 0.3s ease;
                box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            }
            @keyframes slideIn {
                from { transform: translateX(100px); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
            .notification-success {
                background-color: #00b894;
                color: white;
            }
            .notification-info {
                background-color: #0984e3;
                color: white;
            }
            .notification-error {
                background-color: #d63031;
                color: white;
            }
            .notification-close {
                background: none;
                border: none;
                color: white;
                font-size: 20px;
                cursor: pointer;
            }
        `;
        document.head.appendChild(notifStyles);
        document.body.appendChild(notification);

        notification.querySelector('.notification-close').addEventListener('click', () => {
            notification.remove();
            notifStyles.remove();
        });

        // Auto remove after 3 seconds
        setTimeout(() => {
            notification.remove();
            notifStyles.remove();
        }, 3000);
    }

    // Header scroll effect
    let lastScroll = 0;
    window.addEventListener('scroll', () => {
        const header = document.querySelector('header');
        const currentScroll = window.pageYOffset;

        if (currentScroll > 100) {
            header.style.boxShadow = '0 2px 20px rgba(0,0,0,0.15)';
        } else {
            header.style.boxShadow = '0 4px 15px rgba(0,0,0,0.1)';
        }

        lastScroll = currentScroll;
    });

    // Form validation
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            // Basic validation
            const inputs = form.querySelectorAll('input[required]');
            let isValid = true;

            inputs.forEach(input => {
                if (!input.value.trim()) {
                    isValid = false;
                    input.style.borderColor = '#d63031';
                } else {
                    input.style.borderColor = '#eee';
                }
            });

            if (isValid) {
                showNotification('تم إرسال البيانات بنجاح!', 'success');
            } else {
                showNotification('يرجى ملء جميع الحقول المطلوبة', 'error');
            }
        });
    });

    // Add hover effects to cards
    const cards = document.querySelectorAll('.doctor-card, .hospital-card, .specialty-card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function () {
            this.style.transform = 'translateY(-5px)';
        });

        card.addEventListener('mouseleave', function () {
            this.style.transform = 'translateY(0)';
        });
    });

    console.log('Medical Booking Website Loaded Successfully!');
});
