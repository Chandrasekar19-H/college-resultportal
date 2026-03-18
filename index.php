<?php
/**
 * 🔐 Login Page - Student Result Management System
 * Ultra-Modern Design with Advanced Animations
 */

require_once 'config/database.php';
initSession();

// Redirect if already logged in
if (isLoggedIn()) {
    header("Location: dashboard.php");
    exit();
}

$error = '';
$success = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !Security::validateCSRFToken($_POST['csrf_token'])) {
        $error = "Invalid request. Please try again.";
    } else {
        $regNo = Security::sanitizeInput($_POST['register_number'] ?? '');
        $dob = Security::sanitizeInput($_POST['dob'] ?? '');
        
        if (empty($regNo) || empty($dob)) {
            $error = "Please fill in all fields.";
        } elseif (!Security::validateRegisterNumber($regNo)) {
            $error = "Invalid Register Number format. Use format: UG2024001";
        } elseif (!Security::validateDate($dob)) {
            $error = "Invalid Date of Birth format.";
        } else {
            $database = new Database();
            $db = $database->getConnection();
            $ip = $_SERVER['REMOTE_ADDR'];
            
            if (Security::checkLoginAttempts($db, $regNo, $ip)) {
                $error = "Too many failed attempts. Please try again after 30 minutes.";
            } else {
                $stmt = $db->prepare("
                    SELECT id, register_number, student_name, dob, department, 
                           course_type, course_name, current_year, current_semester, 
                           email, phone, photo_url 
                    FROM students 
                    WHERE register_number = :reg_no AND dob = :dob
                ");
                $stmt->execute([':reg_no' => $regNo, ':dob' => $dob]);
                $student = $stmt->fetch();
                
                if ($student) {
                    Security::logLoginAttempt($db, $regNo, $ip, true);
                    $_SESSION['student_id'] = $student['id'];
                    $_SESSION['register_number'] = $student['register_number'];
                    $_SESSION['student_name'] = $student['student_name'];
                    $_SESSION['department'] = $student['department'];
                    $_SESSION['course_type'] = $student['course_type'];
                    $_SESSION['course_name'] = $student['course_name'];
                    $_SESSION['current_year'] = $student['current_year'];
                    $_SESSION['current_semester'] = $student['current_semester'];
                    $_SESSION['email'] = $student['email'];
                    $_SESSION['phone'] = $student['phone'];
                    $_SESSION['photo_url'] = $student['photo_url'];
                    $_SESSION['login_time'] = time();
                    session_regenerate_id(true);
                    header("Location: dashboard.php");
                    exit();
                } else {
                    Security::logLoginAttempt($db, $regNo, $ip, false);
                    $error = "Invalid Register Number or Date of Birth.";
                }
            }
        }
    }
}

if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'session_expired':
            $error = "Your session has expired. Please login again.";
            break;
        case 'logged_out':
            $success = "You have been successfully logged out.";
            break;
    }
}

$csrf_token = Security::generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Student Result Management System</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700;800;900&family=Orbitron:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        /* ============================================
           ULTRA-MODERN LOGIN PAGE STYLES
           ============================================ */
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
            background: #050816;
            color: #ffffff;
        }

        /* ==================== ANIMATED BACKGROUND ==================== */
        .bg-animated {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            overflow: hidden;
        }

        /* Gradient Orbs */
        .gradient-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.6;
            animation: orbFloat 20s infinite ease-in-out;
        }

        .orb-1 {
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.4) 0%, transparent 70%);
            top: -200px;
            left: -200px;
            animation-delay: 0s;
        }

        .orb-2 {
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(139, 92, 246, 0.3) 0%, transparent 70%);
            bottom: -150px;
            right: -150px;
            animation-delay: -7s;
        }

        .orb-3 {
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(14, 165, 233, 0.3) 0%, transparent 70%);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation-delay: -14s;
        }

        .orb-4 {
            width: 350px;
            height: 350px;
            background: radial-gradient(circle, rgba(236, 72, 153, 0.2) 0%, transparent 70%);
            top: 20%;
            right: 10%;
            animation-delay: -3s;
        }

        @keyframes orbFloat {
            0%, 100% { transform: translate(0, 0) scale(1); }
            25% { transform: translate(50px, -80px) scale(1.1); }
            50% { transform: translate(-30px, 60px) scale(0.9); }
            75% { transform: translate(40px, 40px) scale(1.05); }
        }

        /* Star Field */
        .stars {
            position: absolute;
            width: 100%;
            height: 100%;
        }

        .star {
            position: absolute;
            width: 2px;
            height: 2px;
            background: white;
            border-radius: 50%;
            animation: twinkle var(--duration) infinite ease-in-out;
            opacity: 0;
        }

        @keyframes twinkle {
            0%, 100% { opacity: 0; transform: scale(0.5); }
            50% { opacity: var(--opacity); transform: scale(1); }
        }

        /* Grid Lines */
        .grid-bg {
            position: absolute;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(99, 102, 241, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(99, 102, 241, 0.03) 1px, transparent 1px);
            background-size: 60px 60px;
            animation: gridMove 20s linear infinite;
        }

        @keyframes gridMove {
            0% { transform: perspective(500px) rotateX(60deg) translateY(0); }
            100% { transform: perspective(500px) rotateX(60deg) translateY(60px); }
        }

        /* Floating Shapes */
        .floating-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }

        .shape {
            position: absolute;
            opacity: 0.1;
            animation: shapeFloat var(--duration) infinite ease-in-out;
        }

        .shape-1 {
            width: 80px;
            height: 80px;
            border: 2px solid rgba(99, 102, 241, 0.5);
            border-radius: 20px;
            top: 15%;
            left: 8%;
            --duration: 12s;
            animation-delay: 0s;
            transform: rotate(45deg);
        }

        .shape-2 {
            width: 60px;
            height: 60px;
            border: 2px solid rgba(14, 165, 233, 0.5);
            border-radius: 50%;
            top: 70%;
            left: 5%;
            --duration: 15s;
            animation-delay: -3s;
        }

        .shape-3 {
            width: 100px;
            height: 100px;
            border: 2px solid rgba(139, 92, 246, 0.5);
            border-radius: 30px;
            top: 25%;
            right: 5%;
            --duration: 18s;
            animation-delay: -6s;
            transform: rotate(30deg);
        }

        .shape-4 {
            width: 40px;
            height: 40px;
            background: rgba(99, 102, 241, 0.15);
            border-radius: 10px;
            bottom: 20%;
            right: 10%;
            --duration: 10s;
            animation-delay: -2s;
            transform: rotate(60deg);
        }

        .shape-5 {
            width: 70px;
            height: 70px;
            border: 2px solid rgba(236, 72, 153, 0.3);
            border-radius: 50%;
            bottom: 30%;
            left: 15%;
            --duration: 14s;
            animation-delay: -5s;
        }

        .shape-6 {
            width: 50px;
            height: 50px;
            border: 2px solid rgba(16, 185, 129, 0.4);
            border-radius: 15px;
            top: 60%;
            right: 20%;
            --duration: 16s;
            animation-delay: -8s;
            transform: rotate(20deg);
        }

        @keyframes shapeFloat {
            0%, 100% { transform: translateY(0) rotate(var(--rotate, 0deg)); opacity: 0.08; }
            50% { transform: translateY(-40px) rotate(calc(var(--rotate, 0deg) + 180deg)); opacity: 0.15; }
        }

        /* ==================== MAIN CONTAINER ==================== */
        .login-main {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 1100px;
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            border-radius: 24px;
            overflow: hidden;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 
                0 0 0 1px rgba(255, 255, 255, 0.05),
                0 25px 50px rgba(0, 0, 0, 0.5),
                0 0 100px rgba(99, 102, 241, 0.1);
            animation: containerAppear 1s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes containerAppear {
            from { 
                opacity: 0; 
                transform: translateY(40px) scale(0.95);
            }
            to { 
                opacity: 1; 
                transform: translateY(0) scale(1);
            }
        }

        /* ==================== LEFT PANEL - BRANDING ==================== */
        .brand-panel {
            background: linear-gradient(135deg, 
                rgba(99, 102, 241, 0.15) 0%, 
                rgba(139, 92, 246, 0.1) 50%, 
                rgba(99, 102, 241, 0.15) 100%);
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
            border-right: 1px solid rgba(255, 255, 255, 0.06);
        }

        .brand-panel::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(ellipse at 30% 20%, rgba(99, 102, 241, 0.15) 0%, transparent 50%),
                radial-gradient(ellipse at 70% 80%, rgba(139, 92, 246, 0.1) 0%, transparent 50%);
        }

        .brand-content {
            position: relative;
            z-index: 1;
        }

        /* Animated Logo */
        .logo-container {
            margin-bottom: 30px;
            animation: logoAppear 0.8s ease 0.3s both;
        }

        @keyframes logoAppear {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .logo-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #a78bfa 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            margin-bottom: 20px;
            position: relative;
            box-shadow: 
                0 10px 30px rgba(99, 102, 241, 0.4),
                0 0 60px rgba(99, 102, 241, 0.1);
            animation: logoPulse 3s ease-in-out infinite;
        }

        @keyframes logoPulse {
            0%, 100% { box-shadow: 0 10px 30px rgba(99, 102, 241, 0.4), 0 0 60px rgba(99, 102, 241, 0.1); }
            50% { box-shadow: 0 10px 40px rgba(99, 102, 241, 0.6), 0 0 80px rgba(99, 102, 241, 0.2); }
        }

        .logo-icon::after {
            content: '';
            position: absolute;
            inset: -3px;
            border-radius: 23px;
            background: linear-gradient(135deg, rgba(255,255,255,0.3), transparent, rgba(255,255,255,0.1));
            z-index: -1;
        }

        .college-name {
            font-family: 'Poppins', sans-serif;
            font-size: 28px;
            font-weight: 800;
            background: linear-gradient(135deg, #ffffff 0%, #c7d2fe 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.2;
            margin-bottom: 4px;
            animation: textAppear 0.8s ease 0.5s both;
        }

        .college-sub {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.5);
            font-weight: 400;
            letter-spacing: 2px;
            text-transform: uppercase;
            animation: textAppear 0.8s ease 0.6s both;
        }

        @keyframes textAppear {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .brand-divider {
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #6366f1, #a78bfa, transparent);
            border-radius: 3px;
            margin: 25px 0;
            animation: textAppear 0.8s ease 0.7s both;
        }

        .portal-title {
            font-family: 'Poppins', sans-serif;
            font-size: 20px;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 10px;
            animation: textAppear 0.8s ease 0.8s both;
        }

        .portal-desc {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.5);
            line-height: 1.8;
            margin-bottom: 35px;
            animation: textAppear 0.8s ease 0.9s both;
        }

        /* Feature List */
        .feature-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
            animation: textAppear 0.8s ease 1s both;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 12px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: default;
        }

        .feature-item:hover {
            background: rgba(99, 102, 241, 0.1);
            border-color: rgba(99, 102, 241, 0.3);
            transform: translateX(8px);
        }

        .feature-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .feature-icon.purple { background: rgba(139, 92, 246, 0.2); color: #a78bfa; }
        .feature-icon.blue { background: rgba(14, 165, 233, 0.2); color: #38bdf8; }
        .feature-icon.green { background: rgba(16, 185, 129, 0.2); color: #34d399; }
        .feature-icon.pink { background: rgba(236, 72, 153, 0.2); color: #f472b6; }

        .feature-text {
            font-size: 14px;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.7);
        }

        /* Stats Bar */
        .stats-bar {
            display: flex;
            gap: 25px;
            margin-top: 35px;
            padding-top: 25px;
            border-top: 1px solid rgba(255, 255, 255, 0.06);
            animation: textAppear 0.8s ease 1.1s both;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-family: 'Orbitron', sans-serif;
            font-size: 24px;
            font-weight: 700;
            background: linear-gradient(135deg, #6366f1, #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-label {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.4);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 4px;
        }

        /* ==================== RIGHT PANEL - LOGIN FORM ==================== */
        .form-panel {
            background: rgba(15, 15, 35, 0.8);
            padding: 50px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        /* Welcome Text */
        .welcome-text {
            margin-bottom: 35px;
            animation: formAppear 0.8s ease 0.4s both;
        }

        @keyframes formAppear {
            from { opacity: 0; transform: translateX(20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .welcome-emoji {
            font-size: 42px;
            margin-bottom: 15px;
            display: inline-block;
            animation: waveHand 2s ease-in-out infinite;
        }

        @keyframes waveHand {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(20deg); }
            75% { transform: rotate(-10deg); }
        }

        .welcome-text h2 {
            font-family: 'Poppins', sans-serif;
            font-size: 28px;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 8px;
        }

        .welcome-text p {
            font-size: 15px;
            color: rgba(255, 255, 255, 0.45);
        }

        /* Alert Messages */
        .alert-custom {
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: alertSlide 0.5s ease, alertShake 0.5s ease 0.5s;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #fca5a5;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: #6ee7b7;
        }

        @keyframes alertSlide {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes alertShake {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-5px); }
            40%, 80% { transform: translateX(5px); }
        }

        .alert-close {
            margin-left: auto;
            background: none;
            border: none;
            color: inherit;
            font-size: 18px;
            cursor: pointer;
            opacity: 0.6;
            transition: opacity 0.3s;
            padding: 0;
        }

        .alert-close:hover { opacity: 1; }

        /* Form Groups */
        .form-group {
            margin-bottom: 24px;
            animation: formAppear 0.8s ease var(--delay, 0.5s) both;
        }

        .form-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .label-icon {
            width: 20px;
            height: 20px;
            background: rgba(99, 102, 241, 0.2);
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            color: #818cf8;
        }

        /* Input Fields */
        .input-wrapper {
            position: relative;
        }

        .input-field {
            width: 100%;
            padding: 16px 18px 16px 50px;
            background: rgba(255, 255, 255, 0.04);
            border: 2px solid rgba(255, 255, 255, 0.08);
            border-radius: 14px;
            color: #ffffff;
            font-size: 15px;
            font-family: 'Inter', sans-serif;
            font-weight: 500;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            outline: none;
        }

        .input-field::placeholder {
            color: rgba(255, 255, 255, 0.25);
        }

        .input-field:hover {
            border-color: rgba(99, 102, 241, 0.3);
            background: rgba(255, 255, 255, 0.06);
        }

        .input-field:focus {
            border-color: #6366f1;
            background: rgba(99, 102, 241, 0.06);
            box-shadow: 
                0 0 0 4px rgba(99, 102, 241, 0.1),
                0 0 30px rgba(99, 102, 241, 0.1);
        }

        .input-prefix {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 20px;
            color: rgba(255, 255, 255, 0.3);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            pointer-events: none;
        }

        .input-field:focus ~ .input-prefix {
            color: #6366f1;
            transform: translateY(-50%) scale(1.1);
        }

        .input-glow {
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, #6366f1, transparent);
            transition: width 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 2px;
        }

        .input-field:focus ~ .input-glow {
            width: 80%;
        }

        .input-hint {
            display: block;
            margin-top: 8px;
            font-size: 12px;
            color: rgba(255, 255, 255, 0.3);
            padding-left: 4px;
        }

        /* Validation States */
        .input-field.valid {
            border-color: rgba(16, 185, 129, 0.5);
        }

        .input-field.valid ~ .input-prefix {
            color: #10b981;
        }

        .input-field.invalid {
            border-color: rgba(239, 68, 68, 0.5);
        }

        .input-field.invalid ~ .input-prefix {
            color: #ef4444;
        }

        .validation-icon {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
            opacity: 0;
            transition: all 0.3s ease;
        }

        .input-field.valid ~ .validation-icon.valid-icon {
            opacity: 1;
            color: #10b981;
        }

        .input-field.invalid ~ .validation-icon.invalid-icon {
            opacity: 1;
            color: #ef4444;
        }

        /* Options Row */
        .options-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
            animation: formAppear 0.8s ease 0.7s both;
        }

        /* Custom Checkbox */
        .custom-checkbox {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.5);
            transition: color 0.3s;
        }

        .custom-checkbox:hover {
            color: rgba(255, 255, 255, 0.8);
        }

        .checkbox-input {
            display: none;
        }

        .checkbox-box {
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
            flex-shrink: 0;
        }

        .checkbox-input:checked ~ .checkbox-box {
            background: #6366f1;
            border-color: #6366f1;
        }

        .checkbox-box i {
            font-size: 12px;
            opacity: 0;
            transform: scale(0);
            transition: all 0.3s;
        }

        .checkbox-input:checked ~ .checkbox-box i {
            opacity: 1;
            transform: scale(1);
        }

        .help-link {
            font-size: 13px;
            color: #818cf8;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .help-link:hover {
            color: #a78bfa;
            transform: translateX(3px);
        }

        /* Login Button */
        .btn-login {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #6366f1 100%);
            background-size: 200% 200%;
            border: none;
            border-radius: 14px;
            color: white;
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            letter-spacing: 0.5px;
            animation: formAppear 0.8s ease 0.8s both;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
            transition: left 0.7s ease;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 
                0 15px 35px rgba(99, 102, 241, 0.4),
                0 0 60px rgba(99, 102, 241, 0.15);
            background-position: 100% 0;
        }

        .btn-login:hover::before {
            left: 100%;
        }

        .btn-login:active {
            transform: translateY(-1px);
        }

        .btn-login .btn-content {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            position: relative;
            z-index: 1;
        }

        .btn-login .btn-icon {
            font-size: 20px;
            transition: transform 0.3s;
        }

        .btn-login:hover .btn-icon {
            transform: translateX(5px);
        }

        /* Loading State */
        .btn-login.loading {
            pointer-events: none;
            background: rgba(99, 102, 241, 0.5);
        }

        .btn-loader {
            display: none;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-login.loading .btn-content { display: none; }
        .btn-login.loading .btn-loader { display: flex; }

        .spinner {
            width: 22px;
            height: 22px;
            border: 3px solid rgba(255,255,255,0.2);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Divider */
        .form-divider {
            display: flex;
            align-items: center;
            margin: 28px 0;
            gap: 15px;
            animation: formAppear 0.8s ease 0.9s both;
        }

        .divider-line {
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
        }

        .divider-text {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.3);
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 600;
        }

        /* Demo Credentials */
        .demo-section {
            animation: formAppear 0.8s ease 1s both;
        }

        .demo-title {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.4);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .demo-cards {
            display: flex;
            gap: 10px;
        }

        .demo-card {
            flex: 1;
            padding: 14px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .demo-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), transparent);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .demo-card:hover {
            border-color: rgba(99, 102, 241, 0.3);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        }

        .demo-card:hover::before {
            opacity: 1;
        }

        .demo-type {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .demo-type.ug {
            background: rgba(99, 102, 241, 0.2);
            color: #818cf8;
        }

        .demo-type.pg {
            background: rgba(16, 185, 129, 0.2);
            color: #34d399;
        }

        .demo-reg {
            display: block;
            font-size: 14px;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 4px;
            font-family: 'Orbitron', sans-serif;
            position: relative;
            z-index: 1;
        }

        .demo-dob {
            display: block;
            font-size: 11px;
            color: rgba(255, 255, 255, 0.4);
            position: relative;
            z-index: 1;
        }

        .demo-arrow {
            position: absolute;
            right: 12px;
            bottom: 12px;
            font-size: 16px;
            color: rgba(99, 102, 241, 0.5);
            transition: all 0.3s;
            z-index: 1;
        }

        .demo-card:hover .demo-arrow {
            color: #6366f1;
            transform: translateX(3px);
        }

        /* Security Badge */
        .security-badge {
            text-align: center;
            margin-top: 28px;
            animation: formAppear 0.8s ease 1.1s both;
        }

        .security-badge p {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .security-badge i {
            color: #10b981;
            font-size: 14px;
        }

        .encryption-dots {
            display: flex;
            gap: 3px;
            justify-content: center;
            margin-top: 8px;
        }

        .encryption-dot {
            width: 4px;
            height: 4px;
            border-radius: 50%;
            background: rgba(99, 102, 241, 0.3);
            animation: dotPulse 1.5s ease-in-out infinite;
        }

        .encryption-dot:nth-child(2) { animation-delay: 0.2s; }
        .encryption-dot:nth-child(3) { animation-delay: 0.4s; }
        .encryption-dot:nth-child(4) { animation-delay: 0.6s; }
        .encryption-dot:nth-child(5) { animation-delay: 0.8s; }

        @keyframes dotPulse {
            0%, 100% { opacity: 0.3; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.5); }
        }

        /* ==================== RESPONSIVE DESIGN ==================== */
        @media (max-width: 991px) {
            .login-container {
                grid-template-columns: 1fr;
                max-width: 500px;
            }

            .brand-panel {
                display: none;
            }

            .form-panel {
                padding: 40px 30px;
            }

            /* Show mobile brand header */
            .mobile-brand {
                display: block !important;
                text-align: center;
                margin-bottom: 30px;
                animation: formAppear 0.8s ease 0.2s both;
            }

            .mobile-logo {
                width: 60px;
                height: 60px;
                background: linear-gradient(135deg, #6366f1, #8b5cf6);
                border-radius: 16px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 28px;
                margin: 0 auto 15px;
                box-shadow: 0 8px 25px rgba(99, 102, 241, 0.4);
            }

            .mobile-brand h3 {
                font-family: 'Poppins', sans-serif;
                font-size: 20px;
                font-weight: 800;
                background: linear-gradient(135deg, #ffffff, #c7d2fe);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            .mobile-brand p {
                font-size: 13px;
                color: rgba(255, 255, 255, 0.4);
            }
        }

        @media (min-width: 992px) {
            .mobile-brand {
                display: none !important;
            }
        }

        @media (max-width: 575px) {
            .form-panel {
                padding: 30px 20px;
            }

            .welcome-text h2 {
                font-size: 24px;
            }

            .demo-cards {
                flex-direction: column;
            }

            .input-field {
                padding: 14px 16px 14px 46px;
                font-size: 14px;
            }

            .stats-bar {
                gap: 15px;
            }

            .stat-number {
                font-size: 20px;
            }
        }

        /* ==================== SCROLLBAR ==================== */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #050816;
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(99, 102, 241, 0.3);
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: rgba(99, 102, 241, 0.5);
        }

        /* ==================== CURSOR TRAIL (Bonus) ==================== */
        .cursor-trail {
            position: fixed;
            width: 8px;
            height: 8px;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.8), transparent);
            border-radius: 50%;
            pointer-events: none;
            z-index: 9999;
            transition: transform 0.1s ease;
            mix-blend-mode: screen;
        }
    </style>
</head>
<body>

    <!-- ==================== ANIMATED BACKGROUND ==================== -->
    <div class="bg-animated">
        <!-- Gradient Orbs -->
        <div class="gradient-orb orb-1"></div>
        <div class="gradient-orb orb-2"></div>
        <div class="gradient-orb orb-3"></div>
        <div class="gradient-orb orb-4"></div>

        <!-- Stars -->
        <div class="stars" id="stars"></div>

        <!-- Grid -->
        <div class="grid-bg"></div>

        <!-- Floating Shapes -->
        <div class="floating-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
            <div class="shape shape-4"></div>
            <div class="shape shape-5"></div>
            <div class="shape shape-6"></div>
        </div>
    </div>

    <!-- ==================== CURSOR TRAIL ==================== -->
    <div class="cursor-trail" id="cursorTrail"></div>

    <!-- ==================== MAIN LOGIN ==================== -->
    <main class="login-main">
        <div class="login-container">

            <!-- ============ LEFT PANEL - BRANDING ============ -->
            <div class="brand-panel">
                <div class="brand-content">
                    <!-- Logo -->
                    <div class="logo-container">
                        <div class="logo-icon">
                            <i class="bi bi-mortarboard-fill"></i>
                        </div>
                        <h1 class="college-name">Vidya Bharathi</h1>
                        <p class="college-sub">College of Arts & Science</p>
                    </div>

                    <div class="brand-divider"></div>

                    <h2 class="portal-title">🎓 Student Result Portal</h2>
                    <p class="portal-desc">
                        Access your academic results instantly. Track your progress, 
                        download marksheets, and view your performance analytics 
                        — all in one secure platform.
                    </p>

                    <!-- Features -->
                    <div class="feature-list">
                        <div class="feature-item">
                            <div class="feature-icon purple">
                                <i class="bi bi-shield-lock-fill"></i>
                            </div>
                            <span class="feature-text">256-bit Encrypted & Secure</span>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon blue">
                                <i class="bi bi-lightning-charge-fill"></i>
                            </div>
                            <span class="feature-text">Instant Result Access</span>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon green">
                                <i class="bi bi-file-earmark-pdf-fill"></i>
                            </div>
                            <span class="feature-text">Download PDF Marksheets</span>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon pink">
                                <i class="bi bi-graph-up-arrow"></i>
                            </div>
                            <span class="feature-text">Performance Analytics</span>
                        </div>
                    </div>

                    <!-- Stats -->
                    <div class="stats-bar">
                        <div class="stat-item">
                            <div class="stat-number">5K+</div>
                            <div class="stat-label">Students</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">25+</div>
                            <div class="stat-label">Courses</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">98%</div>
                            <div class="stat-label">Pass Rate</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">A+</div>
                            <div class="stat-label">NAAC</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============ RIGHT PANEL - LOGIN FORM ============ -->
            <div class="form-panel">
                
                <!-- Mobile Brand (shown on small screens) -->
                <div class="mobile-brand">
                    <div class="mobile-logo">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>
                    <h3>Vidya Bharathi College</h3>
                    <p>Student Result Portal</p>
                </div>

                <!-- Welcome -->
                <div class="welcome-text">
                    <span class="welcome-emoji">👋</span>
                    <h2>Welcome Back!</h2>
                    <p>Sign in to access your results</p>
                </div>

                <!-- Error Alert -->
                <?php if ($error): ?>
                <div class="alert-custom alert-error" id="alertBox">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span><?php echo $error; ?></span>
                    <button class="alert-close" onclick="this.parentElement.remove();">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
                <?php endif; ?>

                <!-- Success Alert -->
                <?php if ($success): ?>
                <div class="alert-custom alert-success" id="alertBox">
                    <i class="bi bi-check-circle-fill"></i>
                    <span><?php echo $success; ?></span>
                    <button class="alert-close" onclick="this.parentElement.remove();">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
                <?php endif; ?>

                <!-- Login Form -->
                <form method="POST" action="" id="loginForm" novalidate autocomplete="off">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">

                    <!-- Register Number -->
                    <div class="form-group" style="--delay: 0.5s;">
                        <label class="form-label">
                            <span class="label-icon"><i class="bi bi-person"></i></span>
                            Register Number
                        </label>
                        <div class="input-wrapper">
                            <input type="text" 
                                   class="input-field" 
                                   id="register_number" 
                                   name="register_number"
                                   placeholder="Enter your register number"
                                   value="<?php echo htmlspecialchars($_POST['register_number'] ?? ''); ?>"
                                   required
                                   maxlength="20"
                                   autocomplete="off"
                                   spellcheck="false">
                            <i class="bi bi-person-badge-fill input-prefix"></i>
                            <div class="input-glow"></div>
                            <i class="bi bi-check-circle-fill validation-icon valid-icon"></i>
                            <i class="bi bi-x-circle-fill validation-icon invalid-icon"></i>
                        </div>
                        <small class="input-hint">Format: UG2024001 or PG2024001</small>
                    </div>

                    <!-- Date of Birth -->
                    <div class="form-group" style="--delay: 0.6s;">
                        <label class="form-label">
                            <span class="label-icon"><i class="bi bi-calendar"></i></span>
                            Date of Birth
                        </label>
                        <div class="input-wrapper">
                            <input type="date" 
                                   class="input-field" 
                                   id="dob" 
                                   name="dob"
                                   placeholder="Select your date of birth"
                                   value="<?php echo htmlspecialchars($_POST['dob'] ?? ''); ?>"
                                   required
                                   max="<?php echo date('Y-m-d'); ?>">
                            <i class="bi bi-calendar-date-fill input-prefix"></i>
                            <div class="input-glow"></div>
                            <i class="bi bi-check-circle-fill validation-icon valid-icon"></i>
                            <i class="bi bi-x-circle-fill validation-icon invalid-icon"></i>
                        </div>
                    </div>

                    <!-- Options Row -->
                    <div class="options-row">
                        <label class="custom-checkbox">
                            <input type="checkbox" class="checkbox-input" id="rememberMe">
                            <span class="checkbox-box"><i class="bi bi-check"></i></span>
                            Remember me
                        </label>
                        <a href="support.php" class="help-link">
                            <i class="bi bi-question-circle"></i>
                            Need help?
                        </a>
                    </div>

                    <!-- Login Button -->
                    <button type="submit" class="btn-login" id="loginBtn">
                        <span class="btn-content">
                            <span>Sign In to Portal</span>
                            <i class="bi bi-arrow-right-circle-fill btn-icon"></i>
                        </span>
                        <span class="btn-loader">
                            <span class="spinner"></span>
                            <span>Authenticating...</span>
                        </span>
                    </button>
                </form>

                <!-- Divider -->
                <div class="form-divider">
                    <span class="divider-line"></span>
                    <span class="divider-text">Demo Access</span>
                    <span class="divider-line"></span>
                </div>

                <!-- Demo Credentials -->
                <div class="demo-section">
                    <div class="demo-title">
                        <i class="bi bi-lightning-charge-fill"></i>
                        Quick Login
                    </div>
                    <div class="demo-cards">
                        <div class="demo-card" onclick="fillDemo('UG2024001', '2003-05-15')">
                            <span class="demo-type ug">UG</span>
                            <span class="demo-reg">UG2024001</span>
                            <span class="demo-dob">DOB: 15-May-2003</span>
                            <i class="bi bi-arrow-right demo-arrow"></i>
                        </div>
                        <div class="demo-card" onclick="fillDemo('PG2024001', '2000-11-30')">
                            <span class="demo-type pg">PG</span>
                            <span class="demo-reg">PG2024001</span>
                            <span class="demo-dob">DOB: 30-Nov-2000</span>
                            <i class="bi bi-arrow-right demo-arrow"></i>
                        </div>
                    </div>
                </div>

                <!-- Security Badge -->
                <div class="security-badge">
                    <p>
                        <i class="bi bi-shield-lock-fill"></i>
                        Protected by 256-bit SSL encryption
                    </p>
                    <div class="encryption-dots">
                        <span class="encryption-dot"></span>
                        <span class="encryption-dot"></span>
                        <span class="encryption-dot"></span>
                        <span class="encryption-dot"></span>
                        <span class="encryption-dot"></span>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- ==================== JAVASCRIPT ==================== -->
    <script>
        // ==================== GENERATE STARS ====================
        function generateStars() {
            const starsContainer = document.getElementById('stars');
            const count = 150;
            
            for (let i = 0; i < count; i++) {
                const star = document.createElement('div');
                star.className = 'star';
                star.style.cssText = `
                    left: ${Math.random() * 100}%;
                    top: ${Math.random() * 100}%;
                    --duration: ${2 + Math.random() * 4}s;
                    --opacity: ${0.3 + Math.random() * 0.7};
                    animation-delay: ${Math.random() * 5}s;
                    width: ${1 + Math.random() * 2}px;
                    height: ${1 + Math.random() * 2}px;
                `;
                starsContainer.appendChild(star);
            }
        }
        generateStars();

        // ==================== CURSOR TRAIL ====================
        const cursorTrail = document.getElementById('cursorTrail');
        let cursorVisible = false;

        document.addEventListener('mousemove', (e) => {
            if (!cursorVisible) {
                cursorTrail.style.opacity = '1';
                cursorVisible = true;
            }
            cursorTrail.style.left = e.clientX - 4 + 'px';
            cursorTrail.style.top = e.clientY - 4 + 'px';
        });

        document.addEventListener('mouseleave', () => {
            cursorTrail.style.opacity = '0';
            cursorVisible = false;
        });

        // ==================== FILL DEMO CREDENTIALS ====================
        function fillDemo(regNo, dob) {
            const regInput = document.getElementById('register_number');
            const dobInput = document.getElementById('dob');
            
            // Typing animation for register number
            regInput.value = '';
            regInput.focus();
            
            let i = 0;
            const typeInterval = setInterval(() => {
                if (i < regNo.length) {
                    regInput.value += regNo[i];
                    i++;
                } else {
                    clearInterval(typeInterval);
                    dobInput.value = dob;
                    dobInput.focus();
                    
                    // Validate after fill
                    validateRegNo();
                    validateDob();
                    
                    // Visual feedback
                    regInput.classList.add('valid');
                    dobInput.classList.add('valid');
                }
            }, 60);

            // Add ripple effect to clicked card
            event.currentTarget.style.transform = 'scale(0.95)';
            setTimeout(() => {
                event.currentTarget.style.transform = '';
            }, 200);
        }

        // ==================== FORM VALIDATION ====================
        const regInput = document.getElementById('register_number');
        const dobInput = document.getElementById('dob');
        
        function validateRegNo() {
            const value = regInput.value.trim();
            const pattern = /^[A-Z]{2}[0-9]{7}$/;
            
            regInput.classList.remove('valid', 'invalid');
            
            if (value.length === 0) return;
            
            if (pattern.test(value)) {
                regInput.classList.add('valid');
            } else if (value.length >= 2) {
                regInput.classList.add('invalid');
            }
        }

        function validateDob() {
            const value = dobInput.value;
            
            dobInput.classList.remove('valid', 'invalid');
            
            if (!value) return;
            
            const date = new Date(value);
            const now = new Date();
            
            if (date < now && date.getFullYear() > 1970) {
                dobInput.classList.add('valid');
            } else {
                dobInput.classList.add('invalid');
            }
        }

        // Auto-uppercase
        regInput.addEventListener('input', function() {
            this.value = this.value.toUpperCase();
            validateRegNo();
        });

        dobInput.addEventListener('change', validateDob);

        // ==================== FORM SUBMISSION ====================
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const btn = document.getElementById('loginBtn');
            const regNo = regInput.value.trim();
            const dob = dobInput.value;

            if (!regNo || !dob) {
                e.preventDefault();
                
                if (!regNo) {
                    regInput.classList.add('invalid');
                    regInput.focus();
                    shakeElement(regInput.closest('.form-group'));
                }
                if (!dob) {
                    dobInput.classList.add('invalid');
                    if (regNo) dobInput.focus();
                    shakeElement(dobInput.closest('.form-group'));
                }
                return;
            }

            // Show loading
            btn.classList.add('loading');
        });

        function shakeElement(el) {
            el.style.animation = 'none';
            el.offsetHeight; // Trigger reflow
            el.style.animation = 'alertShake 0.5s ease';
            setTimeout(() => { el.style.animation = ''; }, 500);
        }

        // ==================== AUTO DISMISS ALERTS ====================
        const alertBox = document.getElementById('alertBox');
        if (alertBox) {
            setTimeout(() => {
                alertBox.style.opacity = '0';
                alertBox.style.transform = 'translateY(-10px)';
                setTimeout(() => alertBox.remove(), 300);
            }, 6000);
        }

        // ==================== INPUT FOCUS EFFECTS ====================
        document.querySelectorAll('.input-field').forEach(input => {
            input.addEventListener('focus', function() {
                this.closest('.form-group').style.transform = 'scale(1.02)';
                this.closest('.form-group').style.transition = 'transform 0.3s ease';
            });
            
            input.addEventListener('blur', function() {
                this.closest('.form-group').style.transform = 'scale(1)';
            });
        });

        // ==================== PARALLAX ON MOUSE MOVE ====================
        const loginContainer = document.querySelector('.login-container');
        
        document.addEventListener('mousemove', (e) => {
            if (window.innerWidth < 992) return;
            
            const xAxis = (window.innerWidth / 2 - e.pageX) / 80;
            const yAxis = (window.innerHeight / 2 - e.pageY) / 80;
            
            loginContainer.style.transform = `perspective(1000px) rotateY(${xAxis}deg) rotateX(${yAxis}deg)`;
        });

        document.addEventListener('mouseleave', () => {
            loginContainer.style.transform = 'perspective(1000px) rotateY(0) rotateX(0)';
            loginContainer.style.transition = 'transform 0.5s ease';
        });

        document.addEventListener('mouseenter', () => {
            loginContainer.style.transition = 'transform 0.1s ease';
        });

        // ==================== KEYBOARD SHORTCUT ====================
        document.addEventListener('keydown', (e) => {
            // Press Enter on reg number field to move to DOB
            if (e.key === 'Enter' && document.activeElement === regInput) {
                e.preventDefault();
                dobInput.focus();
            }
        });

        console.log('🎓 Student Result Portal - Login Page Loaded');
        console.log('🔒 Secure Connection Established');
    </script>
</body>
</html>