<?php
/**
 * 🆘 Support Page - Student Result Management System
 * Ultra-Modern Dark Theme with Advanced Animations
 */

require_once 'config/database.php';
initSession();

$isLoggedIn = isLoggedIn();
$success = '';
$error = '';
$tickets = [];

if ($isLoggedIn) {
    $database = new Database();
    $db = $database->getConnection();
    
    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $subject = Security::sanitizeInput($_POST['subject'] ?? '');
        $message = Security::sanitizeInput($_POST['message'] ?? '');
        $priority = Security::sanitizeInput($_POST['priority'] ?? 'Normal');
        
        if (empty($subject) || empty($message)) {
            $error = "Please fill in all required fields.";
        } else {
            $stmt = $db->prepare("
                INSERT INTO support_tickets (student_id, subject_text, message) 
                VALUES (:student_id, :subject, :message)
            ");
            $stmt->execute([
                ':student_id' => $_SESSION['student_id'],
                ':subject' => $subject,
                ':message' => $message
            ]);
            $success = "Your support ticket has been submitted successfully! Ticket ID: #" . str_pad($db->lastInsertId(), 5, '0', STR_PAD_LEFT);
        }
    }
    
    // Fetch existing tickets
    $stmt = $db->prepare("
        SELECT * FROM support_tickets 
        WHERE student_id = :student_id 
        ORDER BY created_at DESC 
        LIMIT 10
    ");
    $stmt->execute([':student_id' => $_SESSION['student_id']]);
    $tickets = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support Center | Student Result Portal</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700;800;900&family=Orbitron:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* ============================================
           ULTRA-MODERN SUPPORT PAGE
           ============================================ */
        :root {
            --bg-primary: #050816;
            --bg-card: rgba(15, 20, 45, 0.8);
            --bg-glass: rgba(255, 255, 255, 0.03);
            --border-color: rgba(255, 255, 255, 0.06);
            --border-glow: rgba(99, 102, 241, 0.3);
            --text-primary: #ffffff;
            --text-secondary: rgba(255, 255, 255, 0.7);
            --text-muted: rgba(255, 255, 255, 0.4);
            --accent: #6366f1;
            --accent-light: #818cf8;
            --accent-purple: #8b5cf6;
            --accent-violet: #a78bfa;
            --accent-blue: #3b82f6;
            --accent-cyan: #06b6d4;
            --accent-green: #10b981;
            --accent-emerald: #34d399;
            --accent-yellow: #f59e0b;
            --accent-orange: #f97316;
            --accent-red: #ef4444;
            --accent-pink: #ec4899;
            --transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ==================== BACKGROUND ==================== */
        .page-bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
        }

        .bg-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(100px);
            animation: orbDrift 25s infinite ease-in-out;
        }

        .bg-orb-1 {
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.12), transparent 70%);
            top: -10%; left: -5%;
        }

        .bg-orb-2 {
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.1), transparent 70%);
            bottom: 10%; right: -5%;
            animation-delay: -10s;
        }

        .bg-orb-3 {
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(236, 72, 153, 0.08), transparent 70%);
            top: 50%; left: 50%;
            animation-delay: -18s;
        }

        @keyframes orbDrift {
            0%, 100% { transform: translate(0, 0); }
            33% { transform: translate(40px, -60px); }
            66% { transform: translate(-30px, 40px); }
        }

        .bg-grid {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(16, 185, 129, 0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(16, 185, 129, 0.02) 1px, transparent 1px);
            background-size: 50px 50px;
        }

        /* ==================== NAVBAR ==================== */
        .navbar-ultra {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(5, 8, 22, 0.85);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-color);
            transition: var(--transition);
        }

        .navbar-ultra.scrolled {
            background: rgba(5, 8, 22, 0.95);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 70px;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .nav-logo {
            width: 42px; height: 42px;
            background: linear-gradient(135deg, var(--accent), var(--accent-purple));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: white;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
            transition: var(--transition);
        }

        .nav-brand:hover .nav-logo { transform: rotate(-10deg) scale(1.1); }

        .nav-brand-text {
            font-family: 'Poppins', sans-serif;
            font-weight: 800;
            font-size: 18px;
            background: linear-gradient(135deg, #fff, #c7d2fe);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 6px;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .nav-link-item a {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            border-radius: 10px;
            transition: var(--transition);
            position: relative;
        }

        .nav-link-item a:hover,
        .nav-link-item a.active {
            color: white;
            background: rgba(99, 102, 241, 0.1);
        }

        .nav-link-item a.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 50%;
            transform: translateX(-50%);
            width: 20px;
            height: 3px;
            background: var(--accent);
            border-radius: 3px;
        }

        .nav-user {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 6px 6px 6px 16px;
            background: var(--bg-glass);
            border: 1px solid var(--border-color);
            border-radius: 50px;
            cursor: pointer;
            transition: var(--transition);
            position: relative;
        }

        .nav-user:hover { border-color: var(--border-glow); }

        .nav-user-name { font-size: 14px; font-weight: 600; color: var(--text-secondary); }

        .nav-user-avatar {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--accent), var(--accent-pink));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 15px;
            color: white;
        }

        .nav-user-status {
            position: absolute;
            bottom: 6px; right: 6px;
            width: 10px; height: 10px;
            background: var(--accent-green);
            border-radius: 50%;
            border: 2px solid var(--bg-primary);
            animation: statusPulse 2s infinite;
        }

        @keyframes statusPulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.4); }
            50% { box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
        }

        .nav-dropdown {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            width: 240px;
            background: rgba(15, 20, 45, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 8px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: var(--transition);
            z-index: 100;
        }

        .nav-user:hover .nav-dropdown { opacity: 1; visibility: visible; transform: translateY(0); }

        .dd-header { padding: 12px 14px; border-bottom: 1px solid var(--border-color); margin-bottom: 6px; }
        .dd-header strong { display: block; font-size: 14px; color: white; }
        .dd-header small { font-size: 12px; color: var(--text-muted); }

        .dd-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 14px;
            border-radius: 10px;
            transition: var(--transition);
        }

        .dd-item:hover { background: rgba(99, 102, 241, 0.1); color: white; }
        .dd-item.danger { color: var(--accent-red); }
        .dd-item.danger:hover { background: rgba(239, 68, 68, 0.1); }
        .dd-divider { height: 1px; background: var(--border-color); margin: 6px 0; }

        /* Login button for non-logged in users */
        .nav-login-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 24px;
            background: linear-gradient(135deg, var(--accent), var(--accent-purple));
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            transition: var(--transition);
        }

        .nav-login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.3);
            color: white;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ==================== HERO SECTION ==================== */
        .support-hero {
            position: relative;
            z-index: 1;
            padding: 60px 0 40px;
            overflow: hidden;
        }

        .support-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.06), rgba(6, 182, 212, 0.04), transparent);
            pointer-events: none;
        }

        .hero-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 30px;
            position: relative;
            z-index: 1;
            text-align: center;
        }

        .hero-icon-wrapper {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(6, 182, 212, 0.1));
            border: 1px solid rgba(16, 185, 129, 0.2);
            border-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 44px;
            color: var(--accent-emerald);
            margin: 0 auto 24px;
            animation: fadeInUp 0.6s ease 0.1s both, heroIconFloat 4s ease-in-out infinite;
            position: relative;
        }

        .hero-icon-wrapper::after {
            content: '';
            position: absolute;
            inset: -4px;
            border-radius: 33px;
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.3), transparent, rgba(6, 182, 212, 0.2));
            z-index: -1;
            opacity: 0.5;
        }

        @keyframes heroIconFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 18px;
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.2);
            border-radius: 30px;
            font-size: 13px;
            color: var(--accent-emerald);
            font-weight: 600;
            margin-bottom: 20px;
            animation: fadeInUp 0.6s ease 0.15s both;
        }

        .hero-title {
            font-family: 'Poppins', sans-serif;
            font-size: 44px;
            font-weight: 900;
            line-height: 1.15;
            margin-bottom: 16px;
            animation: fadeInUp 0.6s ease 0.2s both;
        }

        .hero-title .highlight {
            background: linear-gradient(135deg, var(--accent-green), var(--accent-cyan));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-subtitle {
            font-size: 16px;
            color: var(--text-muted);
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.7;
            animation: fadeInUp 0.6s ease 0.3s both;
        }

        /* Quick Stats */
        .support-stats {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin-top: 35px;
            animation: fadeInUp 0.6s ease 0.4s both;
        }

        .support-stat {
            text-align: center;
        }

        .support-stat-value {
            font-family: 'Orbitron', sans-serif;
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, var(--accent-green), var(--accent-cyan));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .support-stat-label {
            font-size: 12px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 4px;
        }

        /* ==================== CONTENT ==================== */
        .content-wrapper {
            position: relative;
            z-index: 1;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 30px 60px;
        }

        /* ==================== CONTACT CARDS ==================== */
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 40px;
        }

        .contact-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 28px 24px;
            text-align: center;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            cursor: default;
        }

        .contact-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            border-radius: 20px 20px 0 0;
        }

        .contact-card:nth-child(1)::before { background: linear-gradient(90deg, var(--accent-green), var(--accent-emerald)); }
        .contact-card:nth-child(2)::before { background: linear-gradient(90deg, var(--accent), var(--accent-purple)); }
        .contact-card:nth-child(3)::before { background: linear-gradient(90deg, var(--accent-cyan), var(--accent-blue)); }
        .contact-card:nth-child(4)::before { background: linear-gradient(90deg, var(--accent-pink), var(--accent-orange)); }

        .contact-card:hover {
            transform: translateY(-8px);
            border-color: var(--border-glow);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
        }

        .contact-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin: 0 auto 16px;
            transition: var(--transition);
        }

        .contact-card:nth-child(1) .contact-icon { background: rgba(16, 185, 129, 0.15); color: var(--accent-emerald); }
        .contact-card:nth-child(2) .contact-icon { background: rgba(99, 102, 241, 0.15); color: var(--accent-light); }
        .contact-card:nth-child(3) .contact-icon { background: rgba(6, 182, 212, 0.15); color: #22d3ee; }
        .contact-card:nth-child(4) .contact-icon { background: rgba(236, 72, 153, 0.15); color: #f472b6; }

        .contact-card:hover .contact-icon {
            transform: scale(1.15) rotate(-5deg);
        }

        .contact-card h4 {
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            font-weight: 700;
            color: white;
            margin-bottom: 6px;
        }

        .contact-card p {
            font-size: 14px;
            color: var(--accent-light);
            font-weight: 600;
            margin-bottom: 4px;
            word-break: break-all;
        }

        .contact-card small {
            font-size: 12px;
            color: var(--text-muted);
        }

        /* ==================== MAIN GRID ==================== */
        .support-grid {
            display: grid;
            grid-template-columns: 1fr 1.4fr;
            gap: 24px;
        }

        /* ==================== FAQ SECTION ==================== */
        .faq-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 24px;
            overflow: hidden;
            transition: var(--transition);
            height: fit-content;
        }

        .faq-card:hover { border-color: var(--border-glow); }

        .faq-header {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 24px 28px;
            border-bottom: 1px solid var(--border-color);
        }

        .faq-header-icon {
            width: 44px;
            height: 44px;
            background: rgba(245, 158, 11, 0.12);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: var(--accent-yellow);
        }

        .faq-header h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 18px;
            font-weight: 700;
        }

        .faq-header p {
            font-size: 13px;
            color: var(--text-muted);
            margin: 0;
        }

        .faq-body {
            padding: 20px 28px 28px;
        }

        /* Custom Accordion */
        .faq-item {
            border: 1px solid var(--border-color);
            border-radius: 14px;
            margin-bottom: 12px;
            overflow: hidden;
            transition: var(--transition);
        }

        .faq-item:last-child { margin-bottom: 0; }

        .faq-item:hover {
            border-color: rgba(99, 102, 241, 0.15);
        }

        .faq-item.active {
            border-color: rgba(99, 102, 241, 0.25);
            background: rgba(99, 102, 241, 0.03);
        }

        .faq-question {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px 18px;
            cursor: pointer;
            transition: var(--transition);
            user-select: none;
        }

        .faq-question:hover {
            background: rgba(255, 255, 255, 0.02);
        }

        .faq-q-icon {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            background: rgba(99, 102, 241, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            color: var(--accent-light);
            flex-shrink: 0;
            transition: var(--transition);
        }

        .faq-item.active .faq-q-icon {
            background: var(--accent);
            color: white;
        }

        .faq-q-text {
            flex: 1;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-secondary);
        }

        .faq-item.active .faq-q-text {
            color: white;
        }

        .faq-q-arrow {
            font-size: 16px;
            color: var(--text-muted);
            transition: transform 0.3s ease;
        }

        .faq-item.active .faq-q-arrow {
            transform: rotate(180deg);
            color: var(--accent-light);
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .faq-item.active .faq-answer {
            max-height: 300px;
        }

        .faq-answer-content {
            padding: 0 18px 18px;
            padding-left: 64px;
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.7;
        }

        /* Quick Help Links */
        .quick-help {
            margin-top: 24px;
        }

        .quick-help h5 {
            font-family: 'Poppins', sans-serif;
            font-size: 15px;
            font-weight: 700;
            color: white;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .quick-help h5 i {
            color: var(--accent-emerald);
        }

        .quick-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.04);
            border-radius: 12px;
            margin-bottom: 10px;
            transition: var(--transition);
            cursor: pointer;
            text-decoration: none;
            color: var(--text-secondary);
        }

        .quick-link:hover {
            background: rgba(99, 102, 241, 0.06);
            border-color: rgba(99, 102, 241, 0.15);
            transform: translateX(6px);
            color: white;
        }

        .quick-link-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .quick-link:nth-child(2) .quick-link-icon { background: rgba(99, 102, 241, 0.12); color: var(--accent-light); }
        .quick-link:nth-child(3) .quick-link-icon { background: rgba(16, 185, 129, 0.12); color: var(--accent-emerald); }
        .quick-link:nth-child(4) .quick-link-icon { background: rgba(6, 182, 212, 0.12); color: #22d3ee; }
        .quick-link:nth-child(5) .quick-link-icon { background: rgba(236, 72, 153, 0.12); color: #f472b6; }
        .quick-link:nth-child(6) .quick-link-icon { background: rgba(245, 158, 11, 0.12); color: var(--accent-yellow); }

        .quick-link span {
            font-size: 14px;
            font-weight: 500;
        }

        .quick-link .ql-arrow {
            margin-left: auto;
            font-size: 14px;
            color: var(--text-muted);
            opacity: 0;
            transition: var(--transition);
        }

        .quick-link:hover .ql-arrow {
            opacity: 1;
            transform: translateX(4px);
        }

        /* ==================== FORM SECTION ==================== */
        .form-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 24px;
            overflow: hidden;
            transition: var(--transition);
        }

        .form-card:hover { border-color: var(--border-glow); }

        .form-header {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 24px 28px;
            border-bottom: 1px solid var(--border-color);
        }

        .form-header-icon {
            width: 44px;
            height: 44px;
            background: rgba(99, 102, 241, 0.12);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: var(--accent-light);
        }

        .form-header h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 18px;
            font-weight: 700;
        }

        .form-header p {
            font-size: 13px;
            color: var(--text-muted);
            margin: 0;
        }

        .form-body {
            padding: 28px;
        }

        /* Alerts */
        .alert-modern {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 20px;
            border-radius: 14px;
            margin-bottom: 24px;
            font-size: 14px;
            font-weight: 500;
            animation: alertAppear 0.5s ease;
        }

        @keyframes alertAppear {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .alert-modern.success {
            background: rgba(16, 185, 129, 0.08);
            border: 1px solid rgba(16, 185, 129, 0.2);
            color: var(--accent-emerald);
        }

        .alert-modern.error {
            background: rgba(239, 68, 68, 0.08);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #f87171;
        }

        .alert-modern i { font-size: 20px; }

        .alert-close {
            margin-left: auto;
            background: none;
            border: none;
            color: inherit;
            font-size: 18px;
            cursor: pointer;
            opacity: 0.6;
            padding: 0;
        }

        .alert-close:hover { opacity: 1; }

        /* Form Fields */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .label-icon {
            width: 22px;
            height: 22px;
            background: rgba(99, 102, 241, 0.15);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            color: var(--accent-light);
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 14px 18px;
            background: rgba(255, 255, 255, 0.03);
            border: 2px solid rgba(255, 255, 255, 0.06);
            border-radius: 14px;
            color: white;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            font-weight: 500;
            transition: var(--transition);
            outline: none;
        }

        .form-input::placeholder,
        .form-textarea::placeholder {
            color: rgba(255, 255, 255, 0.2);
        }

        .form-input:hover,
        .form-select:hover,
        .form-textarea:hover {
            border-color: rgba(99, 102, 241, 0.2);
            background: rgba(255, 255, 255, 0.04);
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            border-color: var(--accent);
            background: rgba(99, 102, 241, 0.04);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.08), 0 0 30px rgba(99, 102, 241, 0.05);
        }

        .form-input:read-only {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .form-select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='rgba(255,255,255,0.4)' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            padding-right: 44px;
        }

        .form-select option {
            background: #1a1f3a;
            color: white;
        }

        .form-textarea {
            resize: vertical;
            min-height: 140px;
            line-height: 1.6;
        }

        .char-counter {
            text-align: right;
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 6px;
        }

        /* Submit Button */
        .submit-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-purple) 100%);
            background-size: 200% 200%;
            border: none;
            border-radius: 14px;
            color: white;
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.12), transparent);
            transition: left 0.7s;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(99, 102, 241, 0.35);
            background-position: 100% 0;
        }

        .submit-btn:hover::before { left: 100%; }

        .submit-btn:active { transform: translateY(-1px); }

        .submit-btn .btn-icon {
            font-size: 20px;
            transition: transform 0.3s;
        }

        .submit-btn:hover .btn-icon { transform: translateX(4px); }

        /* Login Required */
        .login-required {
            text-align: center;
            padding: 50px 30px;
        }

        .login-required-icon {
            width: 80px;
            height: 80px;
            background: rgba(99, 102, 241, 0.1);
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            color: var(--accent-light);
            margin: 0 auto 20px;
        }

        .login-required h4 {
            font-family: 'Poppins', sans-serif;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .login-required p {
            color: var(--text-muted);
            margin-bottom: 24px;
        }

        .login-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 14px 32px;
            background: linear-gradient(135deg, var(--accent), var(--accent-purple));
            color: white;
            text-decoration: none;
            border-radius: 14px;
            font-weight: 700;
            font-size: 15px;
            transition: var(--transition);
        }

        .login-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.3);
            color: white;
        }

        /* ==================== TICKETS SECTION ==================== */
        .tickets-section {
            margin-top: 40px;
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 24px;
        }

        .section-header-icon {
            width: 44px;
            height: 44px;
            background: rgba(139, 92, 246, 0.12);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: var(--accent-violet);
        }

        .section-header h2 {
            font-family: 'Poppins', sans-serif;
            font-size: 22px;
            font-weight: 800;
        }

        .section-header p {
            font-size: 13px;
            color: var(--text-muted);
            margin: 0;
        }

        .tickets-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
            gap: 16px;
        }

        .ticket-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 24px;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .ticket-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
        }

        .ticket-card.status-open::before { background: var(--accent-green); }
        .ticket-card.status-progress::before { background: var(--accent-yellow); }
        .ticket-card.status-resolved::before { background: var(--accent-blue); }
        .ticket-card.status-closed::before { background: var(--text-muted); }

        .ticket-card:hover {
            transform: translateY(-4px);
            border-color: var(--border-glow);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .ticket-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .ticket-id {
            font-family: 'JetBrains Mono', monospace;
            font-size: 13px;
            font-weight: 600;
            color: var(--accent-light);
            padding: 4px 12px;
            background: rgba(99, 102, 241, 0.08);
            border: 1px solid rgba(99, 102, 241, 0.12);
            border-radius: 8px;
        }

        .ticket-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
        }

        .ticket-status.open {
            background: rgba(16, 185, 129, 0.1);
            color: var(--accent-emerald);
        }

        .ticket-status.progress {
            background: rgba(245, 158, 11, 0.1);
            color: var(--accent-yellow);
        }

        .ticket-status.resolved {
            background: rgba(59, 130, 246, 0.1);
            color: #60a5fa;
        }

        .ticket-status.closed {
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-muted);
        }

        .ticket-status .status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .ticket-subject {
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            font-weight: 700;
            color: white;
            margin-bottom: 8px;
        }

        .ticket-message {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.6;
            margin-bottom: 14px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .ticket-meta {
            display: flex;
            align-items: center;
            gap: 16px;
            font-size: 12px;
            color: var(--text-muted);
            padding-top: 14px;
            border-top: 1px solid var(--border-color);
        }

        .ticket-meta-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .ticket-meta-item i { color: var(--accent-light); font-size: 13px; }

        .no-tickets {
            text-align: center;
            padding: 50px;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 20px;
        }

        .no-tickets-icon {
            font-size: 60px;
            color: rgba(255, 255, 255, 0.06);
            margin-bottom: 16px;
        }

        .no-tickets h4 {
            font-size: 18px;
            color: white;
            margin-bottom: 6px;
        }

        .no-tickets p {
            color: var(--text-muted);
            font-size: 14px;
        }

        /* ==================== FOOTER ==================== */
        .footer-simple {
            position: relative;
            z-index: 1;
            background: rgba(10, 15, 36, 0.9);
            border-top: 1px solid var(--border-color);
            padding: 20px 0;
            text-align: center;
        }

        .footer-simple p {
            font-size: 13px;
            color: var(--text-muted);
            margin: 0;
        }

        .footer-simple a {
            color: var(--accent-light);
            text-decoration: none;
        }

        /* ==================== RESPONSIVE ==================== */
        @media (max-width: 1200px) {
            .contact-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 991px) {
            .support-grid { grid-template-columns: 1fr; }
            .nav-links { display: none; }
            .hero-title { font-size: 34px; }
            .support-stats { gap: 24px; }
        }

        @media (max-width: 767px) {
            .nav-container, .hero-container, .content-wrapper { padding-left: 16px; padding-right: 16px; }
            .hero-title { font-size: 28px; }
            .contact-grid { grid-template-columns: 1fr; }
            .form-row { grid-template-columns: 1fr; }
            .support-stats { flex-direction: column; gap: 16px; }
            .tickets-grid { grid-template-columns: 1fr; }
            .form-body { padding: 20px; }
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: var(--bg-primary); }
        ::-webkit-scrollbar-thumb { background: rgba(99, 102, 241, 0.3); border-radius: 4px; }

        /* Animation Delays */
        .anim-1 { animation: fadeInUp 0.6s ease 0.1s both; }
        .anim-2 { animation: fadeInUp 0.6s ease 0.2s both; }
        .anim-3 { animation: fadeInUp 0.6s ease 0.3s both; }
        .anim-4 { animation: fadeInUp 0.6s ease 0.4s both; }
        .anim-5 { animation: fadeInUp 0.6s ease 0.5s both; }
        .anim-6 { animation: fadeInUp 0.6s ease 0.6s both; }
    </style>
</head>
<body>

    <!-- Background -->
    <div class="page-bg">
        <div class="bg-orb bg-orb-1"></div>
        <div class="bg-orb bg-orb-2"></div>
        <div class="bg-orb bg-orb-3"></div>
        <div class="bg-grid"></div>
    </div>

    <!-- Navbar -->
    <nav class="navbar-ultra" id="navbar">
        <div class="nav-container">
            <a href="<?php echo $isLoggedIn ? 'dashboard.php' : 'index.php'; ?>" class="nav-brand">
                <div class="nav-logo"><i class="bi bi-mortarboard-fill"></i></div>
                <span class="nav-brand-text">ResultPortal</span>
            </a>

            <ul class="nav-links">
                <?php if ($isLoggedIn): ?>
                <li class="nav-link-item"><a href="dashboard.php"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a></li>
                <li class="nav-link-item"><a href="results.php"><i class="bi bi-file-earmark-bar-graph-fill"></i> Results</a></li>
                <?php endif; ?>
                <li class="nav-link-item"><a href="support.php" class="active"><i class="bi bi-headset"></i> Support</a></li>
            </ul>

            <?php if ($isLoggedIn): ?>
            <div class="nav-user">
                <span class="nav-user-name d-none d-md-inline"><?php echo htmlspecialchars($_SESSION['student_name']); ?></span>
                <div class="nav-user-avatar"><?php echo strtoupper(substr($_SESSION['student_name'], 0, 1)); ?></div>
                <span class="nav-user-status"></span>
                <div class="nav-dropdown">
                    <div class="dd-header">
                        <strong><?php echo htmlspecialchars($_SESSION['student_name']); ?></strong>
                        <small><?php echo htmlspecialchars($_SESSION['register_number']); ?></small>
                    </div>
                    <a href="dashboard.php" class="dd-item"><i class="bi bi-person-fill"></i> Profile</a>
                    <a href="results.php" class="dd-item"><i class="bi bi-journal-text"></i> Results</a>
                    <div class="dd-divider"></div>
                    <a href="logout.php" class="dd-item danger"><i class="bi bi-box-arrow-right"></i> Sign Out</a>
                </div>
            </div>
            <?php else: ?>
            <a href="index.php" class="nav-login-btn">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="support-hero">
        <div class="hero-container">
            <div class="hero-icon-wrapper">
                <i class="bi bi-headset"></i>
            </div>
            <span class="hero-badge">
                <i class="bi bi-lightning-charge-fill"></i>
                24/7 Support Available
            </span>
            <h1 class="hero-title">
                How Can We <span class="highlight">Help You?</span>
            </h1>
            <p class="hero-subtitle">
                Having issues with your results? Our dedicated support team is here to assist you. 
                Submit a ticket or browse our FAQs for quick answers.
            </p>
            <div class="support-stats">
                <div class="support-stat">
                    <div class="support-stat-value">< 2hr</div>
                    <div class="support-stat-label">Avg. Response</div>
                </div>
                <div class="support-stat">
                    <div class="support-stat-value">98%</div>
                    <div class="support-stat-label">Resolution Rate</div>
                </div>
                <div class="support-stat">
                    <div class="support-stat-value">5K+</div>
                    <div class="support-stat-label">Tickets Resolved</div>
                </div>
                <div class="support-stat">
                    <div class="support-stat-value">4.9★</div>
                    <div class="support-stat-label">Student Rating</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Content -->
    <div class="content-wrapper">

        <!-- Contact Cards -->
        <div class="contact-grid anim-2">
            <div class="contact-card">
                <div class="contact-icon"><i class="bi bi-envelope-fill"></i></div>
                <h4>Email Support</h4>
                <p>results@vidyabharathi.edu.in</p>
                <small>Response within 2 hours</small>
            </div>
            <div class="contact-card">
                <div class="contact-icon"><i class="bi bi-telephone-fill"></i></div>
                <h4>Phone Support</h4>
                <p>+91 44 2345 6789</p>
                <small>Mon - Fri, 9 AM - 5 PM</small>
            </div>
            <div class="contact-card">
                <div class="contact-icon"><i class="bi bi-whatsapp"></i></div>
                <h4>WhatsApp</h4>
                <p>+91 98765 43210</p>
                <small>Instant messaging support</small>
            </div>
            <div class="contact-card">
                <div class="contact-icon"><i class="bi bi-geo-alt-fill"></i></div>
                <h4>Visit Us</h4>
                <p>Exam Cell, Room 102</p>
                <small>Admin Block, Ground Floor</small>
            </div>
        </div>

        <!-- Main Grid -->
        <div class="support-grid">

            <!-- LEFT: FAQ + Quick Links -->
            <div class="anim-3">
                <!-- FAQ -->
                <div class="faq-card">
                    <div class="faq-header">
                        <div class="faq-header-icon"><i class="bi bi-question-circle-fill"></i></div>
                        <div>
                            <h3>Frequently Asked Questions</h3>
                            <p>Quick answers to common queries</p>
                        </div>
                    </div>
                    <div class="faq-body">
                        <div class="faq-item active">
                            <div class="faq-question" onclick="toggleFAQ(this)">
                                <div class="faq-q-icon"><i class="bi bi-eye-fill"></i></div>
                                <span class="faq-q-text">My results are not showing?</span>
                                <i class="bi bi-chevron-down faq-q-arrow"></i>
                            </div>
                            <div class="faq-answer">
                                <div class="faq-answer-content">
                                    Results are published semester-wise after official declaration by the examination department. 
                                    Please check if your semester results have been officially released. If results are published 
                                    but still not visible, submit a support ticket and we'll look into it immediately.
                                </div>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFAQ(this)">
                                <div class="faq-q-icon"><i class="bi bi-pencil-fill"></i></div>
                                <span class="faq-q-text">Wrong marks are displayed?</span>
                                <i class="bi bi-chevron-down faq-q-arrow"></i>
                            </div>
                            <div class="faq-answer">
                                <div class="faq-answer-content">
                                    If you find any discrepancy in your marks, please submit a support ticket with the 
                                    subject code and expected marks. You can also visit the examination cell within 15 days 
                                    of result publication for revaluation.
                                </div>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFAQ(this)">
                                <div class="faq-q-icon"><i class="bi bi-lock-fill"></i></div>
                                <span class="faq-q-text">Unable to login to portal?</span>
                                <i class="bi bi-chevron-down faq-q-arrow"></i>
                            </div>
                            <div class="faq-answer">
                                <div class="faq-answer-content">
                                    Ensure you're using the correct Register Number format (e.g., UG2024001 or PG2024001) 
                                    and your Date of Birth as registered in college records. After 5 failed attempts, 
                                    your account will be temporarily locked for 30 minutes.
                                </div>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFAQ(this)">
                                <div class="faq-q-icon"><i class="bi bi-file-pdf-fill"></i></div>
                                <span class="faq-q-text">How to download marksheet PDF?</span>
                                <i class="bi bi-chevron-down faq-q-arrow"></i>
                            </div>
                            <div class="faq-answer">
                                <div class="faq-answer-content">
                                    Navigate to Results → Select your semester → Click "Download PDF" button. 
                                    You can also use the Print button to save as PDF using your browser's 
                                    built-in print-to-PDF feature. The PDF contains all marks, grades, and CGPA.
                                </div>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFAQ(this)">
                                <div class="faq-q-icon"><i class="bi bi-graph-up"></i></div>
                                <span class="faq-q-text">How is CGPA calculated?</span>
                                <i class="bi bi-chevron-down faq-q-arrow"></i>
                            </div>
                            <div class="faq-answer">
                                <div class="faq-answer-content">
                                    CGPA is calculated as the weighted average of SGPAs across all semesters. 
                                    Each subject's grade points are multiplied by its credits, summed up, 
                                    and divided by total credits. SGPA is semester-specific, while CGPA is cumulative.
                                </div>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question" onclick="toggleFAQ(this)">
                                <div class="faq-q-icon"><i class="bi bi-arrow-repeat"></i></div>
                                <span class="faq-q-text">Can I apply for revaluation online?</span>
                                <i class="bi bi-chevron-down faq-q-arrow"></i>
                            </div>
                            <div class="faq-answer">
                                <div class="faq-answer-content">
                                    Currently, revaluation applications must be submitted physically at the 
                                    Examination Cell with the prescribed fee within 15 days of result publication. 
                                    Online revaluation is coming soon in a future update.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="quick-help" style="margin-top: 24px;">
                    <h5><i class="bi bi-lightning-charge-fill"></i> Quick Links</h5>
                    <a href="<?php echo $isLoggedIn ? 'dashboard.php' : 'index.php'; ?>" class="quick-link">
                        <div class="quick-link-icon"><i class="bi bi-speedometer2"></i></div>
                        <span>Go to Dashboard</span>
                        <i class="bi bi-arrow-right ql-arrow"></i>
                    </a>
                    <a href="<?php echo $isLoggedIn ? 'results.php' : 'index.php'; ?>" class="quick-link">
                        <div class="quick-link-icon"><i class="bi bi-journal-text"></i></div>
                        <span>View My Results</span>
                        <i class="bi bi-arrow-right ql-arrow"></i>
                    </a>
                    <a href="<?php echo $isLoggedIn ? 'download_pdf.php' : 'index.php'; ?>" class="quick-link">
                        <div class="quick-link-icon"><i class="bi bi-file-pdf-fill"></i></div>
                        <span>Download Marksheet</span>
                        <i class="bi bi-arrow-right ql-arrow"></i>
                    </a>
                    <a href="#" class="quick-link">
                        <div class="quick-link-icon"><i class="bi bi-book-fill"></i></div>
                        <span>Exam Schedule</span>
                        <i class="bi bi-arrow-right ql-arrow"></i>
                    </a>
                </div>
            </div>

            <!-- RIGHT: Support Form -->
            <div class="anim-4">
                <div class="form-card">
                    <div class="form-header">
                        <div class="form-header-icon"><i class="bi bi-pencil-square"></i></div>
                        <div>
                            <h3>Submit a Support Ticket</h3>
                            <p>Describe your issue and we'll get back to you ASAP</p>
                        </div>
                    </div>

                    <?php if ($isLoggedIn): ?>
                    <div class="form-body">
                        <!-- Alerts -->
                        <?php if ($success): ?>
                        <div class="alert-modern success" id="alertBox">
                            <i class="bi bi-check-circle-fill"></i>
                            <span><?php echo $success; ?></span>
                            <button class="alert-close" onclick="this.parentElement.remove();">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                        <?php endif; ?>

                        <?php if ($error): ?>
                        <div class="alert-modern error" id="alertBox">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <span><?php echo $error; ?></span>
                            <button class="alert-close" onclick="this.parentElement.remove();">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                        <?php endif; ?>

                        <form method="POST" action="" id="supportForm">
                            <!-- Student Info (Read Only) -->
                            <div class="form-row">
                                <div class="form-group" style="margin-bottom: 16px;">
                                    <label class="form-label">
                                        <span class="label-icon"><i class="bi bi-person"></i></span>
                                        Your Name
                                    </label>
                                    <input type="text" class="form-input" 
                                           value="<?php echo htmlspecialchars($_SESSION['student_name']); ?>" readonly>
                                </div>
                                <div class="form-group" style="margin-bottom: 16px;">
                                    <label class="form-label">
                                        <span class="label-icon"><i class="bi bi-person-badge"></i></span>
                                        Register Number
                                    </label>
                                    <input type="text" class="form-input" 
                                           value="<?php echo htmlspecialchars($_SESSION['register_number']); ?>" readonly>
                                </div>
                            </div>

                            <!-- Issue Type -->
                            <div class="form-row">
                                <div class="form-group" style="margin-bottom: 16px;">
                                    <label class="form-label">
                                        <span class="label-icon"><i class="bi bi-tag"></i></span>
                                        Issue Type <span style="color: var(--accent-red);">*</span>
                                    </label>
                                    <select class="form-select" name="subject" required>
                                        <option value="">Select issue type...</option>
                                        <option value="Wrong Marks">🔢 Wrong Marks Displayed</option>
                                        <option value="Missing Result">📄 Missing Result</option>
                                        <option value="Grade Issue">📊 Grade Calculation Issue</option>
                                        <option value="Login Issue">🔐 Login Problem</option>
                                        <option value="PDF Download">📥 PDF Download Issue</option>
                                        <option value="Revaluation">🔄 Revaluation Request</option>
                                        <option value="Profile Update">👤 Profile Update</option>
                                        <option value="Other">💬 Other</option>
                                    </select>
                                </div>
                                <div class="form-group" style="margin-bottom: 16px;">
                                    <label class="form-label">
                                        <span class="label-icon"><i class="bi bi-flag"></i></span>
                                        Priority
                                    </label>
                                    <select class="form-select" name="priority">
                                        <option value="Low">🟢 Low</option>
                                        <option value="Normal" selected>🟡 Normal</option>
                                        <option value="High">🟠 High</option>
                                        <option value="Urgent">🔴 Urgent</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Message -->
                            <div class="form-group">
                                <label class="form-label">
                                    <span class="label-icon"><i class="bi bi-chat-dots"></i></span>
                                    Describe Your Issue <span style="color: var(--accent-red);">*</span>
                                </label>
                                <textarea class="form-textarea" name="message" id="messageBox"
                                          placeholder="Please describe your issue in detail. Include subject code, semester, and any other relevant information..."
                                          required maxlength="1000"></textarea>
                                <div class="char-counter"><span id="charCount">0</span> / 1000 characters</div>
                            </div>

                            <!-- Submit -->
                            <button type="submit" class="submit-btn" id="submitBtn">
                                <span class="btn-text">
                                    <i class="bi bi-send-fill btn-icon"></i>
                                    Submit Support Ticket
                                </span>
                            </button>
                        </form>
                    </div>
                    <?php else: ?>
                    <div class="form-body">
                        <div class="login-required">
                            <div class="login-required-icon">
                                <i class="bi bi-lock-fill"></i>
                            </div>
                            <h4>Login Required</h4>
                            <p>You need to be logged in to submit a support ticket. Please login with your credentials.</p>
                            <a href="index.php" class="login-btn">
                                <i class="bi bi-box-arrow-in-right"></i> Login to Continue
                            </a>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Previous Tickets -->
        <?php if ($isLoggedIn && !empty($tickets)): ?>
        <section class="tickets-section anim-5">
            <div class="section-header">
                <div class="section-header-icon"><i class="bi bi-ticket-detailed-fill"></i></div>
                <div>
                    <h2>Your Support Tickets</h2>
                    <p>Track the status of your submitted tickets</p>
                </div>
            </div>

            <div class="tickets-grid">
                <?php foreach ($tickets as $ticket):
                    $statusClass = strtolower(str_replace(' ', '', $ticket['status']));
                    if ($statusClass === 'inprogress') $statusClass = 'progress';
                    $statusMap = [
                        'open' => ['Open', 'open'],
                        'progress' => ['In Progress', 'progress'],
                        'resolved' => ['Resolved', 'resolved'],
                        'closed' => ['Closed', 'closed']
                    ];
                    $statusInfo = $statusMap[$statusClass] ?? ['Open', 'open'];
                ?>
                <div class="ticket-card status-<?php echo $statusInfo[1]; ?>">
                    <div class="ticket-top">
                        <span class="ticket-id">#<?php echo str_pad($ticket['id'], 5, '0', STR_PAD_LEFT); ?></span>
                        <span class="ticket-status <?php echo $statusInfo[1]; ?>">
                            <span class="status-dot"></span>
                            <?php echo $statusInfo[0]; ?>
                        </span>
                    </div>
                    <div class="ticket-subject"><?php echo htmlspecialchars($ticket['subject_text']); ?></div>
                    <div class="ticket-message"><?php echo htmlspecialchars($ticket['message']); ?></div>
                    <div class="ticket-meta">
                        <div class="ticket-meta-item">
                            <i class="bi bi-calendar3"></i>
                            <?php echo date('d M Y', strtotime($ticket['created_at'])); ?>
                        </div>
                        <div class="ticket-meta-item">
                            <i class="bi bi-clock"></i>
                            <?php echo date('h:i A', strtotime($ticket['created_at'])); ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php elseif ($isLoggedIn): ?>
        <section class="tickets-section anim-5">
            <div class="section-header">
                <div class="section-header-icon"><i class="bi bi-ticket-detailed-fill"></i></div>
                <div>
                    <h2>Your Support Tickets</h2>
                    <p>Track the status of your submitted tickets</p>
                </div>
            </div>
            <div class="no-tickets">
                <div class="no-tickets-icon"><i class="bi bi-ticket-perforated"></i></div>
                <h4>No Tickets Yet</h4>
                <p>You haven't submitted any support tickets. If you face any issues, feel free to create one above!</p>
            </div>
        </section>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="footer-simple">
        <p>&copy; <?php echo date('Y'); ?> Vidya Bharathi College — 
            <a href="<?php echo $isLoggedIn ? 'dashboard.php' : 'index.php'; ?>">Home</a> · 
            <a href="support.php">Support</a>
            <?php if ($isLoggedIn): ?> · <a href="logout.php">Logout</a><?php endif; ?>
        </p>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {

        // Navbar scroll effect
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        });

        // FAQ Toggle
        window.toggleFAQ = function(element) {
            const item = element.closest('.faq-item');
            const wasActive = item.classList.contains('active');
            
            // Close all
            document.querySelectorAll('.faq-item').forEach(faq => {
                faq.classList.remove('active');
            });
            
            // Toggle clicked
            if (!wasActive) {
                item.classList.add('active');
            }
        };

        // Character Counter
        const messageBox = document.getElementById('messageBox');
        const charCount = document.getElementById('charCount');
        
        if (messageBox && charCount) {
            messageBox.addEventListener('input', function() {
                const count = this.value.length;
                charCount.textContent = count;
                
                if (count > 900) {
                    charCount.style.color = '#ef4444';
                } else if (count > 700) {
                    charCount.style.color = '#f59e0b';
                } else {
                    charCount.style.color = 'rgba(255,255,255,0.4)';
                }
            });
        }

        // Form submission animation
        const supportForm = document.getElementById('supportForm');
        if (supportForm) {
            supportForm.addEventListener('submit', function(e) {
                const btn = document.getElementById('submitBtn');
                const subject = supportForm.querySelector('[name="subject"]').value;
                const message = supportForm.querySelector('[name="message"]').value;
                
                if (!subject || !message) {
                    e.preventDefault();
                    
                    // Shake empty fields
                    if (!subject) {
                        const selectField = supportForm.querySelector('[name="subject"]');
                        selectField.style.borderColor = '#ef4444';
                        selectField.style.animation = 'none';
                        selectField.offsetHeight;
                        selectField.style.animation = 'shake 0.5s ease';
                        setTimeout(() => { selectField.style.borderColor = ''; selectField.style.animation = ''; }, 1000);
                    }
                    if (!message) {
                        messageBox.style.borderColor = '#ef4444';
                        messageBox.style.animation = 'none';
                        messageBox.offsetHeight;
                        messageBox.style.animation = 'shake 0.5s ease';
                        setTimeout(() => { messageBox.style.borderColor = ''; messageBox.style.animation = ''; }, 1000);
                    }
                    return;
                }
                
                btn.innerHTML = '<span class="spinner" style="width:20px;height:20px;border:3px solid rgba(255,255,255,0.2);border-top-color:white;border-radius:50%;animation:spin 0.8s linear infinite;display:inline-block;"></span> Submitting...';
                btn.disabled = true;
            });
        }

        // Auto dismiss alerts
        const alertBox = document.getElementById('alertBox');
        if (alertBox) {
            setTimeout(() => {
                alertBox.style.opacity = '0';
                alertBox.style.transform = 'translateY(-10px)';
                setTimeout(() => alertBox.remove(), 300);
            }, 8000);
        }

        // Scroll animation observer
        const animElements = document.querySelectorAll('[class*="anim-"]');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, { threshold: 0.1 });
        animElements.forEach(el => observer.observe(el));

        console.log('🆘 Support page loaded');
    });

    // Shake animation
    const style = document.createElement('style');
    style.textContent = `
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-6px); }
            40%, 80% { transform: translateX(6px); }
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    `;
    document.head.appendChild(style);
    </script>
</body>
</html>