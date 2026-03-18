<?php
/**
 * 🎓 Dashboard - Student Result Management System
 * Ultra-Modern Design with Advanced Animations
 */

require_once 'config/database.php';
initSession();
requireLogin();

$database = new Database();
$db = $database->getConnection();

$studentId = $_SESSION['student_id'];



// Fetch semester summaries
$stmt = $db->prepare("
    SELECT semester, percentage, sgpa, cgpa, result_status 
    FROM semester_summary 
    WHERE student_id = :student_id 
    ORDER BY semester ASC
");
$stmt->execute([':student_id' => $studentId]);
$semesterData = $stmt->fetchAll();

// Fetch latest semester results
$latestSemester = $_SESSION['current_semester'];
$stmt = $db->prepare("
    SELECT r.marks_obtained, r.grade, r.result_status, 
           s.subject_code, s.subject_name, s.max_marks, s.credits
    FROM results r 
    JOIN subjects s ON r.subject_id = s.id 
    WHERE r.student_id = :student_id AND r.semester = :semester
    ORDER BY s.subject_code
");
$stmt->execute([':student_id' => $studentId, ':semester' => $latestSemester]);
$latestResults = $stmt->fetchAll();

// Stats
$stmt2 = $db->prepare("
    SELECT COUNT(*) as total, 
           SUM(CASE WHEN result_status = 'Pass' THEN 1 ELSE 0 END) as passed,
           MAX(marks_obtained) as highest,
           MIN(marks_obtained) as lowest,
           AVG(marks_obtained) as average
    FROM results 
    WHERE student_id = :student_id
");
$stmt2->execute([':student_id' => $studentId]);
$stats = $stmt2->fetch();

$latestCgpa = !empty($semesterData) ? end($semesterData) : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Student Result Portal</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700;800;900&family=Orbitron:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <style>
        /* ============================================
           ULTRA-MODERN DASHBOARD STYLES
           ============================================ */
        
        :root {
            --bg-primary: #050816;
            --bg-secondary: #0a0f24;
            --bg-card: rgba(15, 20, 45, 0.8);
            --bg-card-hover: rgba(20, 25, 55, 0.9);
            --bg-glass: rgba(255, 255, 255, 0.03);
            --border-color: rgba(255, 255, 255, 0.06);
            --border-glow: rgba(99, 102, 241, 0.3);
            --text-primary: #ffffff;
            --text-secondary: rgba(255, 255, 255, 0.7);
            --text-muted: rgba(255, 255, 255, 0.4);
            --accent-primary: #6366f1;
            --accent-secondary: #8b5cf6;
            --accent-tertiary: #a78bfa;
            --accent-blue: #3b82f6;
            --accent-cyan: #06b6d4;
            --accent-green: #10b981;
            --accent-emerald: #34d399;
            --accent-yellow: #f59e0b;
            --accent-orange: #f97316;
            --accent-red: #ef4444;
            --accent-pink: #ec4899;
            --accent-rose: #f43f5e;
            --shadow-glow: 0 0 60px rgba(99, 102, 241, 0.1);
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

        /* ==================== ANIMATED BACKGROUND ==================== */
        .page-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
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
            background: radial-gradient(circle, rgba(99, 102, 241, 0.15), transparent 70%);
            top: -10%; left: -5%;
        }

        .bg-orb-2 {
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(139, 92, 246, 0.1), transparent 70%);
            bottom: 10%; right: -5%;
            animation-delay: -8s;
        }

        .bg-orb-3 {
            width: 350px; height: 350px;
            background: radial-gradient(circle, rgba(14, 165, 233, 0.08), transparent 70%);
            top: 40%; left: 40%;
            animation-delay: -15s;
        }

        @keyframes orbDrift {
            0%, 100% { transform: translate(0, 0); }
            33% { transform: translate(30px, -50px); }
            66% { transform: translate(-20px, 30px); }
        }

        .bg-grid {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(99, 102, 241, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(99, 102, 241, 0.03) 1px, transparent 1px);
            background-size: 50px 50px;
        }

        /* ==================== NAVBAR ==================== */
        .navbar-ultra {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(5, 8, 22, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-color);
            padding: 0;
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
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: white;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
            transition: var(--transition);
        }

        .nav-brand:hover .nav-logo {
            transform: rotate(-10deg) scale(1.1);
        }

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
            background: var(--accent-primary);
            border-radius: 3px;
        }

        /* User Menu */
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

        .nav-user:hover {
            border-color: var(--border-glow);
            background: rgba(99, 102, 241, 0.06);
        }

        .nav-user-name {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-secondary);
        }

        .nav-user-avatar {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--accent-primary), var(--accent-pink));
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
            bottom: 6px;
            right: 6px;
            width: 10px;
            height: 10px;
            background: var(--accent-green);
            border-radius: 50%;
            border: 2px solid var(--bg-primary);
            animation: statusPulse 2s infinite;
        }

        @keyframes statusPulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.4); }
            50% { box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
        }

        /* Dropdown Menu */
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

        .nav-user:hover .nav-dropdown,
        .nav-dropdown:hover {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-header {
            padding: 12px 14px;
            border-bottom: 1px solid var(--border-color);
            margin-bottom: 6px;
        }

        .dropdown-header strong {
            display: block;
            font-size: 14px;
            color: white;
        }

        .dropdown-header small {
            font-size: 12px;
            color: var(--text-muted);
        }

        .dropdown-item {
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

        .dropdown-item:hover {
            background: rgba(99, 102, 241, 0.1);
            color: white;
        }

        .dropdown-item.danger {
            color: var(--accent-red);
        }

        .dropdown-item.danger:hover {
            background: rgba(239, 68, 68, 0.1);
        }

        .dropdown-divider {
            height: 1px;
            background: var(--border-color);
            margin: 6px 0;
        }

        /* ==================== HERO SECTION ==================== */
        .hero-section {
            position: relative;
            z-index: 1;
            padding: 50px 0 30px;
            overflow: hidden;
        }

        .hero-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 30px;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 40px;
            align-items: center;
        }

        .hero-greeting {
            font-size: 16px;
            color: var(--accent-tertiary);
            font-weight: 600;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: fadeInUp 0.8s ease 0.1s both;
        }

        .greeting-badge {
            padding: 4px 12px;
            background: rgba(99, 102, 241, 0.15);
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: 20px;
            font-size: 12px;
            color: var(--accent-tertiary);
        }

        .hero-title {
            font-family: 'Poppins', sans-serif;
            font-size: 44px;
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 12px;
            animation: fadeInUp 0.8s ease 0.2s both;
        }

        .hero-title .name-highlight {
            background: linear-gradient(135deg, #6366f1, #ec4899, #f59e0b);
            background-size: 200% 200%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: gradientShift 4s ease infinite;
        }

        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .hero-subtitle {
            font-size: 16px;
            color: var(--text-muted);
            max-width: 500px;
            line-height: 1.7;
            animation: fadeInUp 0.8s ease 0.3s both;
        }

        /* Hero Right - Time Card */
        .hero-time-card {
            background: var(--bg-glass);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 25px 30px;
            text-align: center;
            animation: fadeInUp 0.8s ease 0.4s both;
            min-width: 200px;
        }

        .time-display {
            font-family: 'Orbitron', sans-serif;
            font-size: 36px;
            font-weight: 700;
            background: linear-gradient(135deg, var(--accent-primary), var(--accent-cyan));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .date-display {
            font-size: 13px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        .session-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.2);
            border-radius: 20px;
            font-size: 11px;
            color: var(--accent-green);
            margin-top: 12px;
        }

        .session-dot {
            width: 6px;
            height: 6px;
            background: var(--accent-green);
            border-radius: 50%;
            animation: statusPulse 2s infinite;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ==================== CONTENT WRAPPER ==================== */
        .content-wrapper {
            position: relative;
            z-index: 1;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 30px 60px;
        }

        /* ==================== PROFILE SECTION ==================== */
        .profile-section {
            margin-bottom: 40px;
            animation: fadeInUp 0.8s ease 0.3s both;
        }

        .profile-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 24px;
            overflow: hidden;
            transition: var(--transition);
        }

        .profile-card:hover {
            border-color: var(--border-glow);
            box-shadow: var(--shadow-glow);
        }

        .profile-banner {
            height: 140px;
            background: linear-gradient(135deg, 
                rgba(99, 102, 241, 0.3) 0%, 
                rgba(139, 92, 246, 0.2) 30%, 
                rgba(236, 72, 153, 0.15) 60%, 
                rgba(99, 102, 241, 0.2) 100%);
            position: relative;
            overflow: hidden;
        }

        .profile-banner::before {
            content: '';
            position: absolute;
            inset: 0;
            background: 
                radial-gradient(ellipse at 20% 50%, rgba(99, 102, 241, 0.2), transparent 50%),
                radial-gradient(ellipse at 80% 50%, rgba(236, 72, 153, 0.15), transparent 50%);
        }

        .profile-banner-pattern {
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .profile-body {
            padding: 0 30px 30px;
            margin-top: -50px;
            position: relative;
        }

        .profile-avatar-wrapper {
            display: flex;
            align-items: flex-end;
            gap: 24px;
            margin-bottom: 25px;
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, var(--accent-primary), var(--accent-pink));
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
            font-size: 42px;
            font-weight: 900;
            color: white;
            border: 4px solid var(--bg-primary);
            box-shadow: 0 8px 30px rgba(99, 102, 241, 0.3);
            flex-shrink: 0;
        }

        .profile-intro h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 24px;
            font-weight: 800;
            color: white;
            margin-bottom: 4px;
        }

        .profile-intro p {
            font-size: 14px;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .course-tag {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .course-tag.ug {
            background: rgba(99, 102, 241, 0.15);
            color: var(--accent-tertiary);
            border: 1px solid rgba(99, 102, 241, 0.2);
        }

        .course-tag.pg {
            background: rgba(16, 185, 129, 0.15);
            color: var(--accent-emerald);
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        /* Profile Details Grid */
        .profile-details-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        .profile-detail {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.04);
            border-radius: 14px;
            transition: var(--transition);
        }

        .profile-detail:hover {
            background: rgba(99, 102, 241, 0.06);
            border-color: rgba(99, 102, 241, 0.15);
            transform: translateY(-2px);
        }

        .detail-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .detail-icon.purple { background: rgba(139, 92, 246, 0.15); color: #a78bfa; }
        .detail-icon.blue { background: rgba(59, 130, 246, 0.15); color: #60a5fa; }
        .detail-icon.cyan { background: rgba(6, 182, 212, 0.15); color: #22d3ee; }
        .detail-icon.green { background: rgba(16, 185, 129, 0.15); color: #34d399; }
        .detail-icon.orange { background: rgba(249, 115, 22, 0.15); color: #fb923c; }
        .detail-icon.pink { background: rgba(236, 72, 153, 0.15); color: #f472b6; }

        .detail-info small {
            display: block;
            font-size: 11px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }

        .detail-info strong {
            display: block;
            font-size: 14px;
            color: var(--text-secondary);
            font-weight: 600;
        }

        /* ==================== STATS SECTION ==================== */
        .stats-section {
            margin-bottom: 40px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }

        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 24px;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            cursor: default;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            border-radius: 20px 20px 0 0;
        }

        .stat-card:nth-child(1)::before { background: linear-gradient(90deg, var(--accent-primary), var(--accent-secondary)); }
        .stat-card:nth-child(2)::before { background: linear-gradient(90deg, var(--accent-green), var(--accent-emerald)); }
        .stat-card:nth-child(3)::before { background: linear-gradient(90deg, var(--accent-yellow), var(--accent-orange)); }
        .stat-card:nth-child(4)::before { background: linear-gradient(90deg, var(--accent-cyan), var(--accent-blue)); }

        .stat-card:hover {
            transform: translateY(-6px);
            border-color: var(--border-glow);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .stat-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .stat-icon-box {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .stat-icon-box.purple { background: rgba(99, 102, 241, 0.15); color: var(--accent-tertiary); }
        .stat-icon-box.green { background: rgba(16, 185, 129, 0.15); color: var(--accent-emerald); }
        .stat-icon-box.yellow { background: rgba(245, 158, 11, 0.15); color: var(--accent-yellow); }
        .stat-icon-box.cyan { background: rgba(6, 182, 212, 0.15); color: var(--accent-cyan); }

        .stat-trend {
            display: flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
        }

        .stat-trend.up {
            background: rgba(16, 185, 129, 0.1);
            color: var(--accent-green);
        }

        .stat-trend.stable {
            background: rgba(245, 158, 11, 0.1);
            color: var(--accent-yellow);
        }

        .stat-value {
            font-family: 'Orbitron', sans-serif;
            font-size: 32px;
            font-weight: 800;
            color: white;
            margin-bottom: 4px;
        }

        .stat-label {
            font-size: 13px;
            color: var(--text-muted);
            font-weight: 500;
        }

        .stat-bar {
            height: 4px;
            background: rgba(255, 255, 255, 0.06);
            border-radius: 4px;
            margin-top: 16px;
            overflow: hidden;
        }

        .stat-bar-fill {
            height: 100%;
            border-radius: 4px;
            transition: width 1.5s cubic-bezier(0.4, 0, 0.2, 1);
            width: 0;
        }

        .stat-bar-fill.purple { background: linear-gradient(90deg, var(--accent-primary), var(--accent-secondary)); }
        .stat-bar-fill.green { background: linear-gradient(90deg, var(--accent-green), var(--accent-emerald)); }
        .stat-bar-fill.yellow { background: linear-gradient(90deg, var(--accent-yellow), var(--accent-orange)); }
        .stat-bar-fill.cyan { background: linear-gradient(90deg, var(--accent-cyan), var(--accent-blue)); }

        /* ==================== RESULT OPTIONS ==================== */
        .result-options-section {
            margin-bottom: 40px;
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-title-icon {
            width: 40px;
            height: 40px;
            background: rgba(99, 102, 241, 0.15);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: var(--accent-tertiary);
        }

        .section-title h2 {
            font-family: 'Poppins', sans-serif;
            font-size: 22px;
            font-weight: 800;
            color: white;
        }

        .section-title p {
            font-size: 13px;
            color: var(--text-muted);
            margin: 0;
        }

        .result-options-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .result-option {
            text-decoration: none;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 24px;
            padding: 32px;
            display: flex;
            align-items: center;
            gap: 24px;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .result-option::before {
            content: '';
            position: absolute;
            inset: 0;
            opacity: 0;
            transition: opacity 0.4s;
        }

        .result-option.ug-option::before {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.08), rgba(139, 92, 246, 0.05));
        }

        .result-option.pg-option::before {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.08), rgba(6, 182, 212, 0.05));
        }

        .result-option:hover::before { opacity: 1; }

        .result-option:hover {
            transform: translateY(-6px);
            border-color: var(--border-glow);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
        }

        .option-icon-large {
            width: 80px;
            height: 80px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            flex-shrink: 0;
            position: relative;
            z-index: 1;
        }

        .option-icon-large.ug {
            background: rgba(99, 102, 241, 0.15);
            color: var(--accent-tertiary);
            border: 1px solid rgba(99, 102, 241, 0.2);
        }

        .option-icon-large.pg {
            background: rgba(16, 185, 129, 0.15);
            color: var(--accent-emerald);
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .option-info {
            flex: 1;
            position: relative;
            z-index: 1;
        }

        .option-info h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 22px;
            font-weight: 800;
            color: white;
            margin-bottom: 6px;
        }

        .option-info p {
            font-size: 14px;
            color: var(--text-muted);
            margin-bottom: 4px;
        }

        .option-info span {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.3);
        }

        .option-arrow {
            font-size: 28px;
            color: rgba(255, 255, 255, 0.2);
            transition: var(--transition);
            position: relative;
            z-index: 1;
        }

        .result-option:hover .option-arrow {
            color: var(--accent-primary);
            transform: translateX(8px);
        }

        /* Decorative */
        .option-decor {
            position: absolute;
            top: -30px;
            right: -30px;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            opacity: 0.05;
        }

        .ug-option .option-decor { background: var(--accent-primary); }
        .pg-option .option-decor { background: var(--accent-green); }

        /* ==================== CHARTS SECTION ==================== */
        .charts-section {
            margin-bottom: 40px;
        }

        .charts-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 20px;
        }

        .chart-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 24px;
            padding: 28px;
            transition: var(--transition);
        }

        .chart-card:hover {
            border-color: var(--border-glow);
        }

        .chart-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .chart-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            font-weight: 700;
            color: white;
        }

        .chart-title-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
        }

        .chart-title-icon.purple { background: rgba(99, 102, 241, 0.15); color: var(--accent-tertiary); }
        .chart-title-icon.green { background: rgba(16, 185, 129, 0.15); color: var(--accent-emerald); }

        .chart-badge {
            padding: 4px 12px;
            background: rgba(99, 102, 241, 0.1);
            border: 1px solid rgba(99, 102, 241, 0.15);
            border-radius: 8px;
            font-size: 12px;
            color: var(--accent-tertiary);
        }

        /* ==================== RESULTS TABLE ==================== */
        .results-section {
            margin-bottom: 40px;
        }

        .table-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 24px;
            overflow: hidden;
            transition: var(--transition);
        }

        .table-card:hover {
            border-color: var(--border-glow);
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .modern-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .modern-table thead th {
            padding: 16px 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-muted);
            background: rgba(255, 255, 255, 0.02);
            border-bottom: 1px solid var(--border-color);
            white-space: nowrap;
            text-align: left;
        }

        .modern-table tbody td {
            padding: 16px 20px;
            font-size: 14px;
            color: var(--text-secondary);
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
            transition: var(--transition);
        }

        .modern-table tbody tr {
            transition: var(--transition);
        }

        .modern-table tbody tr:hover {
            background: rgba(99, 102, 241, 0.04);
        }

        .modern-table tbody tr:hover td {
            color: white;
        }

        .modern-table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Table Elements */
        .subject-code-badge {
            display: inline-flex;
            padding: 4px 12px;
            background: rgba(99, 102, 241, 0.1);
            border: 1px solid rgba(99, 102, 241, 0.15);
            border-radius: 8px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 13px;
            font-weight: 600;
            color: var(--accent-tertiary);
        }

        .marks-pill {
            display: inline-flex;
            align-items: center;
            padding: 5px 14px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 14px;
        }

        .marks-pill.high { background: rgba(16, 185, 129, 0.15); color: var(--accent-emerald); }
        .marks-pill.medium { background: rgba(59, 130, 246, 0.15); color: #60a5fa; }
        .marks-pill.low { background: rgba(245, 158, 11, 0.15); color: var(--accent-yellow); }
        .marks-pill.fail { background: rgba(239, 68, 68, 0.15); color: #f87171; }

        .grade-chip {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 28px;
            border-radius: 8px;
            font-weight: 800;
            font-size: 12px;
        }

        .grade-chip.grade-o { background: rgba(59, 130, 246, 0.15); color: #60a5fa; }
        .grade-chip.grade-aplus { background: rgba(16, 185, 129, 0.15); color: var(--accent-emerald); }
        .grade-chip.grade-a { background: rgba(16, 185, 129, 0.12); color: #6ee7b7; }
        .grade-chip.grade-bplus { background: rgba(245, 158, 11, 0.15); color: var(--accent-yellow); }
        .grade-chip.grade-b { background: rgba(249, 115, 22, 0.15); color: var(--accent-orange); }
        .grade-chip.grade-c { background: rgba(239, 68, 68, 0.12); color: #fca5a5; }

        .result-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .result-pill.pass { background: rgba(16, 185, 129, 0.12); color: var(--accent-emerald); }
        .result-pill.fail { background: rgba(239, 68, 68, 0.12); color: #f87171; }

        .total-row td {
            background: rgba(99, 102, 241, 0.06) !important;
            font-weight: 700;
            color: white !important;
            border-top: 2px solid rgba(99, 102, 241, 0.2);
        }

        /* Table Actions */
        .table-actions {
            display: flex;
            gap: 12px;
            padding: 20px 24px;
            border-top: 1px solid var(--border-color);
            flex-wrap: wrap;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 22px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-action.primary {
            background: rgba(99, 102, 241, 0.15);
            color: var(--accent-tertiary);
            border: 1px solid rgba(99, 102, 241, 0.2);
        }

        .btn-action.primary:hover {
            background: var(--accent-primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.3);
        }

        .btn-action.danger {
            background: rgba(239, 68, 68, 0.1);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.15);
        }

        .btn-action.danger:hover {
            background: var(--accent-red);
            color: white;
            transform: translateY(-2px);
        }

        .btn-action.info {
            background: rgba(6, 182, 212, 0.1);
            color: #22d3ee;
            border: 1px solid rgba(6, 182, 212, 0.15);
        }

        .btn-action.info:hover {
            background: var(--accent-cyan);
            color: white;
            transform: translateY(-2px);
        }

        /* ==================== FOOTER ==================== */
        .footer-ultra {
            position: relative;
            z-index: 1;
            background: rgba(10, 15, 36, 0.9);
            border-top: 1px solid var(--border-color);
            padding: 50px 0 0;
        }

        .footer-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 30px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr 1.5fr;
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-brand .footer-logo-text {
            font-family: 'Poppins', sans-serif;
            font-size: 20px;
            font-weight: 800;
            color: white;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 14px;
        }

        .footer-brand .footer-logo-icon {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .footer-desc {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .footer-contact-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 10px;
        }

        .footer-contact-item i {
            color: var(--accent-tertiary);
            font-size: 14px;
        }

        .footer-section h6 {
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            font-weight: 700;
            color: white;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .footer-links {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            font-size: 14px;
            color: var(--text-muted);
            text-decoration: none;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .footer-links a:hover {
            color: var(--accent-tertiary);
            transform: translateX(5px);
        }

        .footer-links a i { font-size: 10px; color: var(--accent-primary); }

        .social-links {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .social-link {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-muted);
            font-size: 16px;
            text-decoration: none;
            transition: var(--transition);
        }

        .social-link:hover {
            background: var(--accent-primary);
            border-color: var(--accent-primary);
            color: white;
            transform: translateY(-3px);
        }

        .footer-newsletter input {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            color: white;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            outline: none;
            transition: var(--transition);
        }

        .footer-newsletter input::placeholder { color: var(--text-muted); }
        .footer-newsletter input:focus { border-color: var(--accent-primary); }

        .footer-newsletter button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary));
            border: none;
            border-radius: 10px;
            color: white;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            margin-top: 10px;
            transition: var(--transition);
        }

        .footer-newsletter button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.3);
        }

        .footer-bottom {
            border-top: 1px solid var(--border-color);
            padding: 20px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .footer-bottom p {
            font-size: 13px;
            color: var(--text-muted);
            margin: 0;
        }

        .footer-bottom a {
            font-size: 13px;
            color: var(--text-muted);
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-bottom a:hover { color: var(--accent-tertiary); }

        /* ==================== RESPONSIVE ==================== */
        @media (max-width: 1200px) {
            .profile-details-grid { grid-template-columns: repeat(2, 1fr); }
            .footer-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 991px) {
            .hero-grid { grid-template-columns: 1fr; }
            .hero-time-card { display: none; }
            .hero-title { font-size: 34px; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .result-options-grid { grid-template-columns: 1fr; }
            .charts-grid { grid-template-columns: 1fr; }
            .nav-links { display: none; }
        }

        @media (max-width: 767px) {
            .hero-title { font-size: 28px; }
            .nav-container { padding: 0 16px; }
            .content-wrapper { padding: 0 16px 40px; }
            .hero-container { padding: 0 16px; }
            .profile-details-grid { grid-template-columns: 1fr; }
            .profile-body { padding: 0 16px 20px; }
            .profile-avatar { width: 80px; height: 80px; font-size: 32px; }
            .stat-value { font-size: 26px; }
            .stats-grid { grid-template-columns: 1fr 1fr; gap: 12px; }
            .stat-card { padding: 18px; }
            .footer-grid { grid-template-columns: 1fr; }
            .table-actions { flex-direction: column; }
            .btn-action { justify-content: center; }
        }

        /* ==================== SCROLLBAR ==================== */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: var(--bg-primary); }
        ::-webkit-scrollbar-thumb { background: rgba(99, 102, 241, 0.3); border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(99, 102, 241, 0.5); }

        /* ==================== ANIMATION DELAYS ==================== */
        .anim-1 { animation: fadeInUp 0.8s ease 0.1s both; }
        .anim-2 { animation: fadeInUp 0.8s ease 0.2s both; }
        .anim-3 { animation: fadeInUp 0.8s ease 0.3s both; }
        .anim-4 { animation: fadeInUp 0.8s ease 0.4s both; }
        .anim-5 { animation: fadeInUp 0.8s ease 0.5s both; }
        .anim-6 { animation: fadeInUp 0.8s ease 0.6s both; }
        .anim-7 { animation: fadeInUp 0.8s ease 0.7s both; }
        .anim-8 { animation: fadeInUp 0.8s ease 0.8s both; }
    </style>
</head>
<body>



    <!-- ==================== BACKGROUND ==================== -->
    <div class="page-bg">
        <div class="bg-orb bg-orb-1"></div>
        <div class="bg-orb bg-orb-2"></div>
        <div class="bg-orb bg-orb-3"></div>
        <div class="bg-grid"></div>
    </div>

    <!-- ==================== NAVBAR ==================== -->
    <nav class="navbar-ultra" id="navbar">
        <div class="nav-container">
            <a href="dashboard.php" class="nav-brand">
                <div class="nav-logo"><i class="bi bi-mortarboard-fill"></i></div>
                <span class="nav-brand-text">ResultPortal</span>
            </a>

            <ul class="nav-links">
                <li class="nav-link-item">
                    <a href="dashboard.php" class="active">
                        <i class="bi bi-grid-1x2-fill"></i> Dashboard
                    </a>
                </li>
                <li class="nav-link-item">
                    <a href="results.php">
                        <i class="bi bi-file-earmark-bar-graph-fill"></i> Results
                    </a>
                </li>
                <li class="nav-link-item">
                    <a href="support.php">
                        <i class="bi bi-headset"></i> Support
                    </a>
                </li>
            </ul>

            <div class="nav-user">
                <span class="nav-user-name d-none d-md-inline">
                    <?php echo htmlspecialchars($_SESSION['student_name']); ?>
                </span>
                <div class="nav-user-avatar">
                    <?php echo strtoupper(substr($_SESSION['student_name'], 0, 1)); ?>
                </div>
                <span class="nav-user-status"></span>

                <div class="nav-dropdown">
                    <div class="dropdown-header">
                        <strong><?php echo htmlspecialchars($_SESSION['student_name']); ?></strong>
                        <small><?php echo htmlspecialchars($_SESSION['register_number']); ?></small>
                    </div>
                    <a href="dashboard.php" class="dropdown-item"><i class="bi bi-person-fill"></i> My Profile</a>
                    <a href="results.php" class="dropdown-item"><i class="bi bi-journal-text"></i> Results</a>
                    <a href="support.php" class="dropdown-item"><i class="bi bi-headset"></i> Support</a>
                    <div class="dropdown-divider"></div>
                    <a href="logout.php" class="dropdown-item danger"><i class="bi bi-box-arrow-right"></i> Sign Out</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- ==================== HERO SECTION ==================== -->
    <section class="hero-section">
        <div class="hero-container">
            <div class="hero-grid">
                <div>
                    <div class="hero-greeting">
                        <span>👋 Good <span id="timeGreeting">Morning</span></span>
                        <span class="greeting-badge">
                            <i class="bi bi-patch-check-fill"></i> Verified Student
                        </span>
                    </div>
                    <h1 class="hero-title">
                        Welcome back,<br>
                        <span class="name-highlight"><?php echo htmlspecialchars($_SESSION['student_name']); ?></span>
                    </h1>
                    <p class="hero-subtitle">
                        Here's your academic overview and performance analytics. 
                        Track your progress across all semesters.
                    </p>
                </div>
                <div class="hero-time-card">
                    <div class="time-display" id="liveTime">00:00</div>
                    <div class="date-display" id="liveDate">Loading...</div>
                    <div class="session-badge">
                        <span class="session-dot"></span>
                        Session Active
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="content-wrapper">

        <!-- ==================== PROFILE SECTION ==================== -->
        <section class="profile-section anim-3">
            <div class="profile-card">
                <div class="profile-banner">
                    <div class="profile-banner-pattern"></div>
                </div>
                <div class="profile-body">
                    <div class="profile-avatar-wrapper">
                        <div class="profile-avatar">
                            <?php echo strtoupper(substr($_SESSION['student_name'], 0, 1)); ?>
                        </div>
                        <div class="profile-intro">
                            <h3><?php echo htmlspecialchars($_SESSION['student_name']); ?></h3>
                            <p>
                                <span class="course-tag <?php echo strtolower($_SESSION['course_type']); ?>">
                                    <?php echo $_SESSION['course_type']; ?>
                                </span>
                                <?php echo htmlspecialchars($_SESSION['course_name']); ?>
                            </p>
                        </div>
                    </div>

                    <div class="profile-details-grid">
                        <div class="profile-detail">
                            <div class="detail-icon purple"><i class="bi bi-person-badge-fill"></i></div>
                            <div class="detail-info">
                                <small>Register Number</small>
                                <strong><?php echo htmlspecialchars($_SESSION['register_number']); ?></strong>
                            </div>
                        </div>
                        <div class="profile-detail">
                            <div class="detail-icon blue"><i class="bi bi-building"></i></div>
                            <div class="detail-info">
                                <small>Department</small>
                                <strong><?php echo htmlspecialchars($_SESSION['department']); ?></strong>
                            </div>
                        </div>
                        <div class="profile-detail">
                            <div class="detail-icon cyan"><i class="bi bi-book-fill"></i></div>
                            <div class="detail-info">
                                <small>Course</small>
                                <strong><?php echo htmlspecialchars($_SESSION['course_name']); ?></strong>
                            </div>
                        </div>
                        <div class="profile-detail">
                            <div class="detail-icon green"><i class="bi bi-calendar3"></i></div>
                            <div class="detail-info">
                                <small>Year / Semester</small>
                                <strong>Year <?php echo $_SESSION['current_year']; ?> / Sem <?php echo $_SESSION['current_semester']; ?></strong>
                            </div>
                        </div>
                        <div class="profile-detail">
                            <div class="detail-icon orange"><i class="bi bi-envelope-fill"></i></div>
                            <div class="detail-info">
                                <small>Email</small>
                                <strong><?php echo htmlspecialchars($_SESSION['email']); ?></strong>
                            </div>
                        </div>
                        <div class="profile-detail">
                            <div class="detail-icon pink"><i class="bi bi-telephone-fill"></i></div>
                            <div class="detail-info">
                                <small>Phone</small>
                                <strong><?php echo htmlspecialchars($_SESSION['phone']); ?></strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================== STATS SECTION ==================== -->
        <section class="stats-section anim-4">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-card-header">
                        <div class="stat-icon-box purple"><i class="bi bi-journal-bookmark-fill"></i></div>
                        <span class="stat-trend up"><i class="bi bi-arrow-up-short"></i>All</span>
                    </div>
                    <div class="stat-value" data-count="<?php echo $stats['total'] ?? 0; ?>">0</div>
                    <div class="stat-label">Total Subjects</div>
                    <div class="stat-bar">
                        <div class="stat-bar-fill purple" data-width="100"></div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-card-header">
                        <div class="stat-icon-box green"><i class="bi bi-check-circle-fill"></i></div>
                        <span class="stat-trend up"><i class="bi bi-arrow-up-short"></i>
                            <?php echo $stats['total'] > 0 ? round(($stats['passed']/$stats['total'])*100) : 0; ?>%
                        </span>
                    </div>
                    <div class="stat-value" data-count="<?php echo $stats['passed'] ?? 0; ?>">0</div>
                    <div class="stat-label">Subjects Passed</div>
                    <div class="stat-bar">
                        <div class="stat-bar-fill green" data-width="<?php echo $stats['total'] > 0 ? round(($stats['passed']/$stats['total'])*100) : 0; ?>"></div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-card-header">
                        <div class="stat-icon-box yellow"><i class="bi bi-trophy-fill"></i></div>
                        <span class="stat-trend stable"><i class="bi bi-dash"></i>Best</span>
                    </div>
                    <div class="stat-value" data-count="<?php echo $stats['highest'] ?? 0; ?>">0</div>
                    <div class="stat-label">Highest Mark</div>
                    <div class="stat-bar">
                        <div class="stat-bar-fill yellow" data-width="<?php echo $stats['highest'] ?? 0; ?>"></div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-card-header">
                        <div class="stat-icon-box cyan"><i class="bi bi-graph-up-arrow"></i></div>
                        <span class="stat-trend up"><i class="bi bi-arrow-up-short"></i>GPA</span>
                    </div>
                    <div class="stat-value"><?php echo $latestCgpa ? $latestCgpa['cgpa'] : 'N/A'; ?></div>
                    <div class="stat-label">Current CGPA</div>
                    <div class="stat-bar">
                        <div class="stat-bar-fill cyan" data-width="<?php echo $latestCgpa ? ($latestCgpa['cgpa'] / 10) * 100 : 0; ?>"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================== RESULT OPTIONS ==================== -->
        <section class="result-options-section anim-5">
            <div class="section-header">
                <div class="section-title">
                    <div class="section-title-icon"><i class="bi bi-clipboard-data-fill"></i></div>
                    <div>
                        <h2>View Results</h2>
                        <p>Select your course type to view detailed results</p>
                    </div>
                </div>
            </div>

            <div class="result-options-grid">
                <a href="results.php?type=UG" class="result-option ug-option">
                    <div class="option-icon-large ug"><i class="bi bi-book-fill"></i></div>
                    <div class="option-info">
                        <h3>📘 UG Results</h3>
                        <p>Bachelor's Degree Programs</p>
                        <span>B.Sc, B.Com, B.A, BCA & more</span>
                    </div>
                    <i class="bi bi-arrow-right-circle-fill option-arrow"></i>
                    <div class="option-decor"></div>
                </a>

                <a href="results.php?type=PG" class="result-option pg-option">
                    <div class="option-icon-large pg"><i class="bi bi-journal-richtext"></i></div>
                    <div class="option-info">
                        <h3>📗 PG Results</h3>
                        <p>Master's Degree Programs</p>
                        <span>M.Sc, M.Com, M.A, MCA & more</span>
                    </div>
                    <i class="bi bi-arrow-right-circle-fill option-arrow"></i>
                    <div class="option-decor"></div>
                </a>
            </div>
        </section>

        <!-- ==================== CHARTS SECTION ==================== -->
        <?php if (!empty($semesterData)): ?>
        <section class="charts-section anim-6">
            <div class="section-header">
                <div class="section-title">
                    <div class="section-title-icon"><i class="bi bi-bar-chart-fill"></i></div>
                    <div>
                        <h2>Performance Analytics</h2>
                        <p>Your semester-wise academic performance</p>
                    </div>
                </div>
            </div>

            <div class="charts-grid">
                <div class="chart-card">
                    <div class="chart-header">
                        <div class="chart-title">
                            <div class="chart-title-icon purple"><i class="bi bi-graph-up"></i></div>
                            Semester Performance
                        </div>
                        <span class="chart-badge">All Semesters</span>
                    </div>
                    <canvas id="performanceChart" height="280"></canvas>
                </div>

                <div class="chart-card">
                    <div class="chart-header">
                        <div class="chart-title">
                            <div class="chart-title-icon green"><i class="bi bi-pie-chart-fill"></i></div>
                            SGPA vs CGPA
                        </div>
                    </div>
                    <canvas id="cgpaChart" height="280"></canvas>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <!-- ==================== LATEST RESULTS TABLE ==================== -->
        <?php if (!empty($latestResults)): ?>
        <section class="results-section anim-7">
            <div class="section-header">
                <div class="section-title">
                    <div class="section-title-icon"><i class="bi bi-table"></i></div>
                    <div>
                        <h2>Latest Semester Results</h2>
                        <p>Semester <?php echo $latestSemester; ?> — Detailed Marks</p>
                    </div>
                </div>
            </div>

            <div class="table-card">
                <div class="table-wrapper">
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Subject Code</th>
                                <th>Subject Name</th>
                                <th>Credits</th>
                                <th>Max</th>
                                <th>Marks</th>
                                <th>Grade</th>
                                <th>Result</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sl = 1;
                            $totalMarks = 0;
                            $totalMax = 0;
                            foreach ($latestResults as $r):
                                $totalMarks += $r['marks_obtained'];
                                $totalMax += $r['max_marks'];
                                $marksClass = $r['marks_obtained'] >= 85 ? 'high' : ($r['marks_obtained'] >= 70 ? 'medium' : ($r['marks_obtained'] >= 50 ? 'low' : 'fail'));
                                $gradeClass = 'grade-' . strtolower(str_replace('+', 'plus', $r['grade']));
                            ?>
                            <tr>
                                <td><?php echo $sl++; ?></td>
                                <td><span class="subject-code-badge"><?php echo htmlspecialchars($r['subject_code']); ?></span></td>
                                <td><?php echo htmlspecialchars($r['subject_name']); ?></td>
                                <td><?php echo $r['credits']; ?></td>
                                <td><?php echo $r['max_marks']; ?></td>
                                <td><span class="marks-pill <?php echo $marksClass; ?>"><?php echo $r['marks_obtained']; ?></span></td>
                                <td><span class="grade-chip <?php echo $gradeClass; ?>"><?php echo $r['grade']; ?></span></td>
                                <td>
                                    <span class="result-pill <?php echo strtolower($r['result_status']); ?>">
                                        <i class="bi bi-<?php echo $r['result_status'] === 'Pass' ? 'check-circle' : 'x-circle'; ?>-fill"></i>
                                        <?php echo $r['result_status']; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr class="total-row">
                                <td colspan="4"><strong>TOTAL</strong></td>
                                <td><strong><?php echo $totalMax; ?></strong></td>
                                <td><strong><?php echo $totalMarks; ?></strong></td>
                                <td colspan="2"><strong><?php echo round(($totalMarks/$totalMax)*100, 2); ?>%</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="table-actions">
                    <a href="results.php" class="btn-action primary">
                        <i class="bi bi-arrow-right-circle-fill"></i> View All Results
                    </a>
                    <a href="download_pdf.php?semester=<?php echo $latestSemester; ?>" class="btn-action danger">
                        <i class="bi bi-file-pdf-fill"></i> Download PDF
                    </a>
                    <button class="btn-action info" onclick="window.print();">
                        <i class="bi bi-printer-fill"></i> Print Results
                    </button>
                </div>
            </div>
        </section>
        <?php endif; ?>
    </div>

    <!-- ==================== FOOTER ==================== -->
    <footer class="footer-ultra">
        <div class="footer-container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <div class="footer-logo-text">
                        <span class="footer-logo-icon"><i class="bi bi-mortarboard-fill"></i></span>
                        Vidya Bharathi College
                    </div>
                    <p class="footer-desc">
                        Empowering students with quality education and cutting-edge technology since 1995. 
                        Accredited with 'A+' grade by NAAC.
                    </p>
                    <div class="footer-contact-item"><i class="bi bi-geo-alt-fill"></i> 123 College Road, Education City</div>
                    <div class="footer-contact-item"><i class="bi bi-telephone-fill"></i> +91 44 2345 6789</div>
                    <div class="footer-contact-item"><i class="bi bi-envelope-fill"></i> info@vidyabharathi.edu.in</div>
                </div>

                <div class="footer-section">
                    <h6>Quick Links</h6>
                    <ul class="footer-links">
                        <li><a href="dashboard.php"><i class="bi bi-chevron-right"></i> Dashboard</a></li>
                        <li><a href="results.php"><i class="bi bi-chevron-right"></i> Results</a></li>
                        <li><a href="support.php"><i class="bi bi-chevron-right"></i> Support</a></li>
                        <li><a href="#"><i class="bi bi-chevron-right"></i> About Us</a></li>
                        <li><a href="#"><i class="bi bi-chevron-right"></i> Contact</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h6>Resources</h6>
                    <ul class="footer-links">
                        <li><a href="#"><i class="bi bi-chevron-right"></i> Library</a></li>
                        <li><a href="#"><i class="bi bi-chevron-right"></i> E-Learning</a></li>
                        <li><a href="#"><i class="bi bi-chevron-right"></i> Calendar</a></li>
                        <li><a href="#"><i class="bi bi-chevron-right"></i> Placement</a></li>
                        <li><a href="#"><i class="bi bi-chevron-right"></i> Alumni</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h6>Stay Connected</h6>
                    <p class="footer-desc">Follow us on social media for updates</p>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="social-link"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" class="social-link"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="social-link"><i class="bi bi-linkedin"></i></a>
                        <a href="#" class="social-link"><i class="bi bi-youtube"></i></a>
                    </div>
                    <div class="footer-newsletter" style="margin-top: 20px;">
                        <input type="email" placeholder="Your email address...">
                        <button><i class="bi bi-send-fill"></i> Subscribe</button>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Vidya Bharathi College. All Rights Reserved.</p>
                <div>
                    <a href="#">Privacy</a> &nbsp;·&nbsp;
                    <a href="#">Terms</a> &nbsp;·&nbsp;
                    <a href="#">Sitemap</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- ==================== SCRIPTS ==================== -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {

        // ==================== LIVE TIME ====================
        function updateTime() {
            const now = new Date();
            const hours = now.getHours();
            const mins = String(now.getMinutes()).padStart(2, '0');
            const secs = String(now.getSeconds()).padStart(2, '0');
            const h12 = hours % 12 || 12;
            const ampm = hours >= 12 ? 'PM' : 'AM';
            
            document.getElementById('liveTime').textContent = `${String(h12).padStart(2, '0')}:${mins}:${secs} ${ampm}`;
            
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('liveDate').textContent = now.toLocaleDateString('en-US', options);
            
            const greeting = hours < 12 ? 'Morning' : hours < 17 ? 'Afternoon' : 'Evening';
            document.getElementById('timeGreeting').textContent = greeting;
        }
        updateTime();
        setInterval(updateTime, 1000);

        // ==================== NAVBAR SCROLL ====================
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        });

        // ==================== COUNTER ANIMATION ====================
        const statValues = document.querySelectorAll('.stat-value[data-count]');
        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const el = entry.target;
                    const target = parseInt(el.dataset.count);
                    let current = 0;
                    const increment = Math.ceil(target / 60);
                    const timer = setInterval(() => {
                        current += increment;
                        if (current >= target) {
                            el.textContent = target;
                            clearInterval(timer);
                        } else {
                            el.textContent = current;
                        }
                    }, 25);
                    counterObserver.unobserve(el);
                }
            });
        }, { threshold: 0.5 });

        statValues.forEach(el => counterObserver.observe(el));

        // ==================== STAT BAR ANIMATION ====================
        const statBars = document.querySelectorAll('.stat-bar-fill');
        const barObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const bar = entry.target;
                    setTimeout(() => {
                        bar.style.width = bar.dataset.width + '%';
                    }, 300);
                    barObserver.unobserve(bar);
                }
            });
        }, { threshold: 0.5 });

        statBars.forEach(bar => barObserver.observe(bar));

        // ==================== CHARTS ====================
        <?php if (!empty($semesterData)): ?>
        const semesters = <?php echo json_encode(array_column($semesterData, 'semester')); ?>;
        const percentages = <?php echo json_encode(array_column($semesterData, 'percentage')); ?>;
        const sgpa = <?php echo json_encode(array_column($semesterData, 'sgpa')); ?>;
        const cgpa = <?php echo json_encode(array_column($semesterData, 'cgpa')); ?>;
        const semLabels = semesters.map(s => 'Sem ' + s);

        // Chart defaults
        Chart.defaults.color = 'rgba(255, 255, 255, 0.5)';
        Chart.defaults.borderColor = 'rgba(255, 255, 255, 0.06)';
        Chart.defaults.font.family = 'Inter';

        // Performance Chart
        new Chart(document.getElementById('performanceChart'), {
            type: 'bar',
            data: {
                labels: semLabels,
                datasets: [{
                    label: 'Percentage',
                    data: percentages,
                    backgroundColor: [
                        'rgba(99, 102, 241, 0.6)',
                        'rgba(16, 185, 129, 0.6)',
                        'rgba(245, 158, 11, 0.6)',
                        'rgba(236, 72, 153, 0.6)',
                        'rgba(6, 182, 212, 0.6)',
                        'rgba(139, 92, 246, 0.6)'
                    ],
                    borderColor: [
                        'rgba(99, 102, 241, 1)',
                        'rgba(16, 185, 129, 1)',
                        'rgba(245, 158, 11, 1)',
                        'rgba(236, 72, 153, 1)',
                        'rgba(6, 182, 212, 1)',
                        'rgba(139, 92, 246, 1)'
                    ],
                    borderWidth: 2,
                    borderRadius: 10,
                    borderSkipped: false,
                    barThickness: 40,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { 
                        beginAtZero: true, max: 100,
                        grid: { color: 'rgba(255,255,255,0.04)' },
                        ticks: { callback: v => v + '%' }
                    },
                    x: { grid: { display: false } }
                }
            }
        });

        // CGPA Chart
        new Chart(document.getElementById('cgpaChart'), {
            type: 'line',
            data: {
                labels: semLabels,
                datasets: [{
                    label: 'SGPA',
                    data: sgpa,
                    borderColor: 'rgba(99, 102, 241, 1)',
                    backgroundColor: 'rgba(99, 102, 241, 0.1)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: 'rgba(99, 102, 241, 1)',
                    pointBorderColor: '#0a0f24',
                    pointBorderWidth: 3,
                    pointRadius: 6,
                    pointHoverRadius: 8,
                }, {
                    label: 'CGPA',
                    data: cgpa,
                    borderColor: 'rgba(16, 185, 129, 1)',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: 'rgba(16, 185, 129, 1)',
                    pointBorderColor: '#0a0f24',
                    pointBorderWidth: 3,
                    pointRadius: 6,
                    pointHoverRadius: 8,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { usePointStyle: true, padding: 20, font: { size: 12 } }
                    }
                },
                scales: {
                    y: { 
                        min: 7, max: 10,
                        grid: { color: 'rgba(255,255,255,0.04)' }
                    },
                    x: { grid: { display: false } }
                }
            }
        });
        <?php endif; ?>

        // ==================== SCROLL ANIMATIONS ====================
        const animElements = document.querySelectorAll('[class*="anim-"]');
        const scrollObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, { threshold: 0.1 });

        animElements.forEach(el => scrollObserver.observe(el));

        console.log('🎓 Dashboard loaded successfully');
    });
    </script>

</body>
</html>