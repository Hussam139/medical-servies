<?php
// API للتواصل بين الموقع وقاعدة البيانات
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

// تضمين ملف الإعدادات
include 'config.php';

// دالة معالجة طلبات GET
function handleGet() {
    $action = $_GET['action'] ?? '';
    
    switch($action) {
        case 'specialties':
            $result = fetchAll("SELECT * FROM specialties ORDER BY name_ar");
            echo json_encode(['status' => 'success', 'data' => $result]);
            break;
            
        case 'doctors':
            $specialty = $_GET['specialty'] ?? '';
            $city = $_GET['city'] ?? '';
            $search = $_GET['search'] ?? '';
            
            $sql = "SELECT d.*, s.name_ar as specialty_name, h.name as hospital_name
                    FROM doctors d 
                    LEFT JOIN specialties s ON d.specialty_id = s.id 
                    LEFT JOIN doctor_branches db ON d.id = db.doctor_id
                    LEFT JOIN hospitals h ON db.hospital_id = h.id
                    WHERE d.is_available = 1";
            
            if ($specialty) $sql .= " AND d.specialty_id = $specialty";
            if ($search) $sql .= " AND d.name LIKE '%$search%'";
            if ($city) $sql .= " AND h.city LIKE '%$city%'";
            
            $sql .= " ORDER BY d.rating DESC";
            $result = fetchAll($sql);
            echo json_encode(['status' => 'success', 'data' => $result]);
            break;
            
        case 'doctor':
            $id = $_GET['id'] ?? 0;
            $sql = "SELECT d.*, s.name_ar as specialty_name, h.name as hospital_name
                    FROM doctors d 
                    LEFT JOIN specialties s ON d.specialty_id = s.id 
                    LEFT JOIN doctor_branches db ON d.id = db.doctor_id
                    LEFT JOIN hospitals h ON db.hospital_id = h.id
                    WHERE d.id = $id";
            $result = fetch($sql);
            echo json_encode(['status' => 'success', 'data' => $result]);
            break;
            
        case 'hospitals':
            $result = fetchAll("SELECT * FROM hospitals ORDER BY rating DESC");
            echo json_encode(['status' => 'success', 'data' => $result]);
            break;
            
        case 'cities':
            $result = fetchAll("SELECT * FROM cities ORDER BY name_ar");
            echo json_encode(['status' => 'success', 'data' => $result]);
            break;
            
        case 'doctor_times':
            $doctor_id = $_GET['doctor_id'] ?? 0;
            $date = $_GET['date'] ?? date('Y-m-d');
            $times = ['09:00', '09:30', '10:00', '10:30', '11:00', '11:30', '12:00', '12:30', '14:00', '14:30', '15:00', '15:30', '16:00'];
            $booked = fetchAll("SELECT appointment_time FROM appointments WHERE doctor_id = $doctor_id AND appointment_date = '$date' AND status != 'cancelled'");
            $booked_times = array_column($booked, 'appointment_time');
            $available = array_diff($times, $booked_times);
            echo json_encode(['status' => 'success', 'data' => array_values($available)]);
            break;
            
        case 'reviews':
            $doctor_id = $_GET['doctor_id'] ?? 0;
            $result = fetchAll("SELECT r.*, u.name as patient_name FROM reviews r LEFT JOIN users u ON r.patient_id = u.id WHERE r.doctor_id = $doctor_id ORDER BY r.created_at DESC LIMIT 10");
            echo json_encode(['status' => 'success', 'data' => $result]);
            break;
            
        default:
            echo json_encode(['status' => 'error', 'message' => 'إجراء غير معروف']);
    }
}

// دالة معالجة طلبات POST
function handlePost() {
    $action = $_POST['action'] ?? '';
    
    switch($action) {
        case 'register':
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $password = $_POST['password'] ?? '';
            
            if (registerUser($name, $email, $phone, $password)) {
                echo json_encode(['status' => 'success', 'message' => 'تم التسجيل بنجاح']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'فشل التسجيل']);
            }
            break;
            
        case 'login':
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            $user = loginUser($email, $password);
            if ($user) {
                echo json_encode(['status' => 'success', 'data' => $user]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'بيانات الدخول غير صحيحة']);
            }
            break;
            
        case 'book':
            $patient_id = $_POST['patient_id'] ?? 0;
            $doctor_id = $_POST['doctor_id'] ?? 0;
            $hospital_id = $_POST['hospital_id'] ?? 0;
            $date = $_POST['date'] ?? '';
            $time = $_POST['time'] ?? '';
            
            if (bookAppointment($patient_id, $doctor_id, $hospital_id, $date, $time)) {
                echo json_encode(['status' => 'success', 'message' => 'تم الحجز بنجاح']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'فشل الحجز']);
            }
            break;
            
        case 'review':
            $patient_id = $_POST['patient_id'] ?? 0;
            $doctor_id = $_POST['doctor_id'] ?? 0;
            $rating = $_POST['rating'] ?? 5;
            $comment = $_POST['comment'] ?? '';
            
            if (addReview($patient_id, $doctor_id, $rating, $comment)) {
                echo json_encode(['status' => 'success', 'message' => 'شكراً لتقييمك']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'فشل إضافة التقييم']);
            }
            break;
            
        default:
            echo json_encode(['status' => 'error', 'message' => 'إجراء غير معروف']);
    }
}

// تحديد نوع الطلب
$method = $_SERVER['REQUEST_METHOD'];

// توجيه الطلبات
switch($method) {
    case 'GET':
        handleGet();
        break;
    case 'POST':
        handlePost();
        break;
    default:
        echo json_encode(['status' => 'error', 'message' => 'طريقة طلب غير مدعومة']);
}
?>
