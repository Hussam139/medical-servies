<?php
// إعدادات الاتصال بقاعدة البيانات
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "medical_booking";

// إنشاء الاتصال
$conn = new mysqli($servername, $username, $password, $dbname);

// التحقق من الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

// تعيين الترميز
$conn->set_charset("utf8mb4");

// دالة لتنفيذ الاستعلامات
function query($sql) {
    global $conn;
    $result = $conn->query($sql);
    return $result;
}

// دالة لجلب صف واحد
function fetch($sql) {
    global $conn;
    $result = $conn->query($sql);
    return $result->fetch_assoc();
}

// دالة لجلب جميع الصفوف
function fetchAll($sql) {
    global $conn;
    $result = $conn->query($sql);
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}

// دالة لإضافة طبيب جديد
function addDoctor($name, $specialty_id, $title, $price) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO doctors (name, specialty_id, title, price) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sisd", $name, $specialty_id, $title, $price);
    return $stmt->execute();
}

// دالة للبحث عن أطباء
function searchDoctors($specialty_id = null, $city = null, $name = null) {
    global $conn;
    
    $sql = "SELECT d.*, s.name_ar as specialty_name, h.name as hospital_name 
            FROM doctors d 
            LEFT JOIN specialties s ON d.specialty_id = s.id 
            LEFT JOIN doctor_branches db ON d.id = db.doctor_id
            LEFT JOIN hospitals h ON db.hospital_id = h.id
            WHERE 1=1";
    
    $params = [];
    $types = "";
    
    if ($specialty_id) {
        $sql .= " AND d.specialty_id = ?";
        $params[] = $specialty_id;
        $types .= "i";
    }
    
    if ($name) {
        $sql .= " AND d.name LIKE ?";
        $params[] = "%$name%";
        $types .= "s";
    }
    
    $stmt = $conn->prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    
    $doctors = [];
    while ($row = $result->fetch_assoc()) {
        $doctors[] = $row;
    }
    return $doctors;
}

// دالة لحجز موعد
function bookAppointment($patient_id, $doctor_id, $hospital_id, $date, $time) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO appointments (patient_id, doctor_id, hospital_id, appointment_date, appointment_time, status) VALUES (?, ?, ?, ?, ?, 'pending')");
    $stmt->bind_param("iiiss", $patient_id, $doctor_id, $hospital_id, $date, $time);
    return $stmt->execute();
}

// دالة لإضافة تقييم
function addReview($patient_id, $doctor_id, $rating, $comment) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO reviews (patient_id, doctor_id, rating, comment) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiis", $patient_id, $doctor_id, $rating, $comment);
    
    if ($stmt->execute()) {
        // تحديث متوسط التقييم
        $conn->query("UPDATE doctors SET 
            rating = (SELECT AVG(rating) FROM reviews WHERE doctor_id = $doctor_id),
            review_count = review_count + 1 
            WHERE id = $doctor_id");
        return true;
    }
    return false;
}

// دالة لتسجيل مستخدم جديد
function registerUser($name, $email, $phone, $password, $role = 'patient') {
    global $conn;
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $phone, $hash, $role);
    return $stmt->execute();
}

// دالة لتسجيل الدخول
function loginUser($email, $password) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND role = 'patient'");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            return $row;
        }
    }
    return false;
}

// دالة لجلب المواعيد
function getAppointments($user_id) {
    global $conn;
    $sql = "SELECT a.*, d.name as doctor_name, s.name_ar as specialty, h.name as hospital 
            FROM appointments a
            LEFT JOIN doctors d ON a.doctor_id = d.id
            LEFT JOIN specialties s ON d.specialty_id = s.id
            LEFT JOIN hospitals h ON a.hospital_id = h.id
            WHERE a.patient_id = $user_id
            ORDER BY a.appointment_date DESC";
    return fetchAll($sql);
}

// دالة لإلغاء موعد
function cancelAppointment($appointment_id, $user_id) {
    global $conn;
    $stmt = $conn->prepare("UPDATE appointments SET status = 'cancelled' WHERE id = ? AND patient_id = ?");
    $stmt->bind_param("ii", $appointment_id, $user_id);
    return $stmt->execute();
}
?>
