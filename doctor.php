<?php
include 'config.php';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>حجز طبيب - Medical Booking</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="logo">
                <i class="fas fa-heartbeat"></i>
                <span>طبيبي</span>
            </div>
            <nav>
                <a href="#home">الرئيسية</a>
                <a href="#doctors">الأطباء</a>
                <a href="#specialties">التخصصات</a>
                <a href="#hospitals">المستشفيات</a>
            </nav>
            <div class="auth-buttons">
                <button class="btn-login" onclick="showLoginModal()">تسجيل دخول</button>
                <button class="btn-signup" onclick="showRegisterModal()">حساب جديد</button>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-content">
            <h1>احجز موعد مع أفضل الأطباء</h1>
            <p>ابحث عن طبيب واحجز موعدك الآن بسهولة وأمان</p>
            
            <div class="search-box">
                <form action="#doctors" method="get">
                    <div class="search-inputs">
                        <select name="specialty" id="specialty">
                            <option value="">اختر التخصص</option>
                            <?php
                            $specialties = fetchAll("SELECT * FROM specialties ORDER BY name_ar");
                            foreach($specialties as $s) {
                                echo '<option value="'.$s['id'].'">'.$s['name_ar'].'</option>';
                            }
                            ?>
                        </select>
                        <select name="city" id="city">
                            <option value="">اختر المدينة</option>
                            <?php
                            $cities = fetchAll("SELECT * FROM cities ORDER BY name_ar");
                            foreach($cities as $c) {
                                echo '<option value="'.$c['name_ar'].'">'.$c['name_ar'].'</option>';
                            }
                            ?>
                        </select>
                        <input type="text" name="search" placeholder="ابحث باسم الطبيب">
                        <button type="submit" class="search-btn"><i class="fas fa-search"></i> بحث</button>
                    </div>
                </form>
            </div>
            
            <div class="stats">
                <div class="stat-item">
                    <span class="stat-number"><?php echo fetch("SELECT COUNT(*) as cnt FROM doctors")['cnt'] ?? 0; ?></span>
                    <span class="stat-label">طبيب</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number"><?php echo fetch("SELECT COUNT(*) as cnt FROM hospitals")['cnt'] ?? 0; ?></span>
                    <span class="stat-label">مستشفى</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number"><?php echo fetch("SELECT COUNT(*) as cnt FROM appointments")['cnt'] ?? 0; ?></span>
                    <span class="stat-label">موعد</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Specialties Section -->
    <section class="specialties" id="specialties">
        <div class="container">
            <h2 class="section-title">تصفح حسب التخصص</h2>
            <div class="specialties-grid">
                <?php
                $specialties = fetchAll("SELECT * FROM specialties ORDER BY name_ar");
                foreach($specialties as $s) {
                    $count = fetch("SELECT COUNT(*) as cnt FROM doctors WHERE specialty_id = ".$s['id'])['cnt'];
                    echo '<div class="specialty-card" onclick="searchBySpecialty('.$s['id'].')">
                        <i class="fas fa-heart"></i>
                        <h3>'.$s['name_ar'].'</h3>
                        <span>'.$count.' طبيب</span>
                    </div>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Doctors Section -->
    <section class="top-doctors" id="doctors">
        <div class="container">
            <h2 class="section-title">أفضل الأطباء</h2>
            <div class="doctors-grid" id="doctors-container">
                <?php
                $sql = "SELECT d.*, s.name_ar as specialty_name, h.name as hospital_name
                        FROM doctors d 
                        LEFT JOIN specialties s ON d.specialty_id = s.id 
                        LEFT JOIN doctor_branches db ON d.id = db.doctor_id
                        LEFT JOIN hospitals h ON db.hospital_id = h.id
                        WHERE d.is_available = 1
                        ORDER BY d.rating DESC
                        LIMIT 8";
                
                $doctors = fetchAll($sql);
                foreach($doctors as $doc) {
                    echo '<div class="doctor-card">
                        <div class="doctor-img">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <div class="doctor-info">
                            <h3>'.$doc['name'].'</h3>
                            <p class="specialty">'.$doc['title'].' - '.$doc['specialty_name'].'</p>
                            <p class="hospital"><i class="fas fa-hospital"></i> '.$doc['hospital_name'].'</p>
                            <div class="rating">';
                    
                    $rating = round($doc['rating']);
                    for($i=1; $i<=5; $i++) {
                        if($i <= $rating) {
                            echo '<i class="fas fa-star"></i>';
                        } else {
                            echo '<i class="far fa-star"></i>';
                        }
                    }
                    echo '<span>('.$doc['review_count'].')</span>
                            </div>
                            <div class="price">
                                <span class="new-price">'.$doc['price'].' ج.م</span>
                            </div>
                            <button class="btn-book" onclick="bookAppointment('.$doc['id'].', \''.$doc['name'].'\')">احجز الآن</button>
                        </div>
                    </div>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Hospitals Section -->
    <section class="hospitals" id="hospitals">
        <div class="container">
            <h2 class="section-title">المستشفيات والعيادات</h2>
            <div class="hospitals-grid">
                <?php
                $hospitals = fetchAll("SELECT * FROM hospitals ORDER BY rating DESC LIMIT 6");
                foreach($hospitals as $h) {
                    echo '<div class="hospital-card">
                        <div class="hospital-img">
                            <i class="fas fa-hospital"></i>
                        </div>
                        <div class="hospital-info">
                            <h3>'.$h['name'].'</h3>
                            <p><i class="fas fa-map-marker-alt"></i> '.$h['address'].'</p>
                            <p><i class="fas fa-phone"></i> '.$h['phone'].'</p>
                            <div class="hospital-rating">
                                <i class="fas fa-star"></i>
                                <span>'.$h['rating'].'</span>
                            </div>
                        </div>
                    </div>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="logo">
                        <i class="fas fa-heartbeat"></i>
                        <span>طبيبي</span>
                    </div>
                    <p>منصة حجز المواعيد الطبية الأولى في مصر</p>
                </div>
                <div class="footer-section">
                    <h4>روابط سريعة</h4>
                    <ul>
                        <li><a href="#">عن المنصة</a></li>
                        <li><a href="#">الأطباء</a></li>
                        <li><a href="#">المستشفيات</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>تواصل معنا</h4>
                    <p><i class="fas fa-phone"></i> 15000</p>
                    <p><i class="fas fa-envelope"></i> info@tabibi.com</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© 2024 طبيبي. جميع الحقوق محفوظة</p>
            </div>
        </div>
    </footer>

    <!-- Login Modal -->
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <span class="modal-close" onclick="closeModal('loginModal')">&times;</span>
            <h2>تسجيل دخول</h2>
            <form onsubmit="return handleLogin(event)">
                <div class="form-group">
                    <label>البريد الإلكتروني</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>كلمة المرور</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" class="btn-submit">تسجيل دخول</button>
            </form>
        </div>
    </div>

    <!-- Register Modal -->
    <div id="registerModal" class="modal">
        <div class="modal-content">
            <span class="modal-close" onclick="closeModal('registerModal')">&times;</span>
            <h2>حساب جديد</h2>
            <form onsubmit="return handleRegister(event)">
                <div class="form-group">
                    <label>الاسم</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>البريد الإلكتروني</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>رقم الهاتف</label>
                    <input type="tel" name="phone" required>
                </div>
                <div class="form-group">
                    <label>كلمة المرور</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" class="btn-submit">إنشاء حساب</button>
            </form>
        </div>
    </div>

    <!-- Booking Modal -->
    <div id="bookingModal" class="modal">
        <div class="modal-content">
            <span class="modal-close" onclick="closeModal('bookingModal')">&times;</span>
            <h2>حجز موعد</h2>
            <form onsubmit="return handleBooking(event)">
                <input type="hidden" id="bookingDoctorId" name="doctor_id">
                <div class="form-group">
                    <label>الطبيب</label>
                    <input type="text" id="bookingDoctorName" readonly>
                </div>
                <div class="form-group">
                    <label>تاريخ الموعد</label>
                    <input type="date" name="date" required min="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="form-group">
                    <label>الوقت</label>
                    <select name="time" required>
                        <option value="">اختر الوقت</option>
                        <option value="09:00">09:00 صباحاً</option>
                        <option value="09:30">09:30 صباحاً</option>
                        <option value="10:00">10:00 صباحاً</option>
                        <option value="10:30">10:30 صباحاً</option>
                        <option value="11:00">11:00 صباحاً</option>
                        <option value="11:30">11:30 صباحاً</option>
                        <option value="12:00">12:00 ظهراً</option>
                        <option value="14:00">02:00 ظهراً</option>
                        <option value="14:30">02:30 ظهراً</option>
                        <option value="15:00">03:00 ظهراً</option>
                        <option value="15:30">03:30 ظهراً</option>
                        <option value="16:00">04:00 ظهراً</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>اسم المريض</label>
                    <input type="text" name="patient_name" required>
                </div>
                <div class="form-group">
                    <label>رقم الهاتف</label>
                    <input type="tel" name="patient_phone" required>
                </div>
                <button type="submit" class="btn-submit">تأكيد الحجز</button>
            </form>
        </div>
    </div>

    <script src="script.js"></script>
    <script>
        // عرض نوافذ الـ Modal
        function showLoginModal() {
            document.getElementById('loginModal').style.display = 'flex';
        }
        
        function showRegisterModal() {
            document.getElementById('registerModal').style.display = 'flex';
        }
        
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }
        
        function bookAppointment(doctorId, doctorName) {
            document.getElementById('bookingDoctorId').value = doctorId;
            document.getElementById('bookingDoctorName').value = doctorName;
            document.getElementById('bookingModal').style.display = 'flex';
        }
        
        // إغلاق النافذة عند النقر خارجها
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
        
        // معالجة تسجيل الدخول
        function handleLogin(event) {
            event.preventDefault();
            const formData = new FormData(event.target);
            formData.append('action', 'login');
            
            fetch('api.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if(data.status === 'success') {
                    alert('مرحباً ' + data.data.name);
                    closeModal('loginModal');
                    localStorage.setItem('user_id', data.data.id);
                    localStorage.setItem('user_name', data.data.name);
                } else {
                    alert(data.message);
                }
            });
            return false;
        }
        
        // معالجة التسجيل
        function handleRegister(event) {
            event.preventDefault();
            const formData = new FormData(event.target);
            formData.append('action', 'register');
            
            fetch('api.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                alert(data.message);
                if(data.status === 'success') {
                    closeModal('registerModal');
                }
            });
            return false;
        }
        
        // معالجة الحجز
        function handleBooking(event) {
            event.preventDefault();
            const formData = new FormData(event.target);
            formData.append('action', 'book');
            
            // استخدام patient_id من localStorage أو قيمة افتراضية
            const patientId = localStorage.getItem('user_id') || 1;
            formData.append('patient_id', patientId);
            
            fetch('api.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                alert(data.message);
                if(data.status === 'success') {
                    closeModal('bookingModal');
                    event.target.reset();
                }
            });
            return false;
        }
        
        // البحث بالتخصص
        function searchBySpecialty(specialtyId) {
            window.location.href = '?specialty=' + specialtyId + '#doctors';
        }
    </script>
</body>
</html>
