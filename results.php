<?php
/**
 * 📊 Results Page - Student Result Management System
 * Ultra-Modern Dark Theme with Advanced Animations
 */

require_once 'config/database.php';
initSession();
requireLogin();

$database = new Database();
$db = $database->getConnection();

$studentId = $_SESSION['student_id'];
$courseType = $_SESSION['course_type'];

// Get available semesters
$stmt = $db->prepare("
    SELECT DISTINCT r.semester 
    FROM results r 
    WHERE r.student_id = :student_id 
    ORDER BY r.semester ASC
");
$stmt->execute([':student_id' => $studentId]);
$availableSemesters = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Selected semester
$selectedSemester = isset($_GET['semester']) ? intval($_GET['semester']) : $_SESSION['current_semester'];
if (!in_array($selectedSemester, $availableSemesters) && !empty($availableSemesters)) {
    $selectedSemester = end($availableSemesters);
}

// Fetch results
$stmt = $db->prepare("
    SELECT r.marks_obtained, r.grade, r.result_status, r.exam_date, r.academic_year,
           s.subject_code, s.subject_name, s.max_marks, s.credits
    FROM results r 
    JOIN subjects s ON r.subject_id = s.id 
    WHERE r.student_id = :student_id AND r.semester = :semester
    ORDER BY s.subject_code
");
$stmt->execute([':student_id' => $studentId, ':semester' => $selectedSemester]);
$results = $stmt->fetchAll();

// Fetch semester summary
$stmt = $db->prepare("
    SELECT * FROM semester_summary 
    WHERE student_id = :student_id AND semester = :semester
");
$stmt->execute([':student_id' => $studentId, ':semester' => $selectedSemester]);
$summary = $stmt->fetch();

// Fetch all semester summaries
$stmt = $db->prepare("
    SELECT * FROM semester_summary 
    WHERE student_id = :student_id 
    ORDER BY semester ASC
");
$stmt->execute([':student_id' => $studentId]);
$allSummaries = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Results - Semester <?php echo $selectedSemester; ?> | Student Result Portal</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700;800;900&family=Orbitron:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <style>
        /* ============================================
           ULTRA-MODERN RESULTS PAGE
           ============================================ */
        :root {
            --bg-primary: #050816;
            --bg-secondary: #0a0f24;
            --bg-card: rgba(15, 20, 45, 0.8);
            --bg-glass: rgba(255, 255, 255, 0.03);
            --border-color: rgba(255, 255, 255, 0.06);
            --border-glow: rgba(99, 102, 241, 0.3);
            --text-primary: #ffffff;
            --text-secondary: rgba(255, 255, 255, 0.7);
            --text-muted: rgba(255, 255, 255, 0.4);
            --accent: #6366f1;
            --accent-light: #818cf8;
            --accent-dark: #4f46e5;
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
            background: radial-gradient(circle, rgba(99, 102, 241, 0.12), transparent 70%);
            top: -10%; right: -5%;
        }

        .bg-orb-2 {
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(236, 72, 153, 0.08), transparent 70%);
            bottom: 10%; left: -5%;
            animation-delay: -10s;
        }

        .bg-orb-3 {
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(6, 182, 212, 0.08), transparent 70%);
            top: 50%; left: 30%;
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
                linear-gradient(rgba(99, 102, 241, 0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(99, 102, 241, 0.02) 1px, transparent 1px);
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
            width: 42px;
            height: 42px;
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

        .nav-user:hover {
            border-color: var(--border-glow);
            background: rgba(99, 102, 241, 0.06);
        }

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

        /* ==================== HERO SECTION ==================== */
        .results-hero {
            position: relative;
            z-index: 1;
            padding: 50px 0 30px;
            overflow: hidden;
        }

        .results-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.08), rgba(236, 72, 153, 0.04), transparent);
            pointer-events: none;
        }

        .hero-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 30px;
            position: relative;
            z-index: 1;
        }

        .hero-breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 16px;
            font-size: 13px;
            animation: fadeInUp 0.6s ease 0.1s both;
        }

        .hero-breadcrumb a {
            color: var(--text-muted);
            text-decoration: none;
            transition: var(--transition);
        }

        .hero-breadcrumb a:hover { color: var(--accent-light); }
        .hero-breadcrumb .separator { color: rgba(255,255,255,0.2); }
        .hero-breadcrumb .current { color: var(--accent-light); font-weight: 600; }

        .hero-flex {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 30px;
        }

        .hero-left {
            flex: 1;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 16px;
            background: rgba(99, 102, 241, 0.1);
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: 30px;
            font-size: 13px;
            color: var(--accent-light);
            font-weight: 600;
            margin-bottom: 16px;
            animation: fadeInUp 0.6s ease 0.15s both;
        }

        .hero-badge i { font-size: 14px; }

        .hero-title {
            font-family: 'Poppins', sans-serif;
            font-size: 40px;
            font-weight: 900;
            line-height: 1.15;
            margin-bottom: 12px;
            animation: fadeInUp 0.6s ease 0.2s both;
        }

        .hero-title .highlight {
            background: linear-gradient(135deg, var(--accent), var(--accent-pink));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            font-size: 14px;
            color: var(--text-muted);
            animation: fadeInUp 0.6s ease 0.3s both;
        }

        .hero-meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .hero-meta-item i {
            color: var(--accent-light);
            font-size: 16px;
        }

        .hero-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            animation: fadeInUp 0.6s ease 0.4s both;
        }

        .hero-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: 14px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: var(--transition);
        }

        .hero-btn.primary {
            background: linear-gradient(135deg, var(--accent), var(--accent-purple));
            color: white;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
        }

        .hero-btn.primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(99, 102, 241, 0.4);
            color: white;
        }

        .hero-btn.glass {
            background: rgba(255, 255, 255, 0.06);
            color: var(--text-secondary);
            border: 1px solid var(--border-color);
        }

        .hero-btn.glass:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--border-glow);
            color: white;
            transform: translateY(-3px);
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(25px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ==================== SEMESTER TABS ==================== */
        .semester-section {
            position: sticky;
            top: 70px;
            z-index: 100;
            background: rgba(5, 8, 22, 0.9);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-color);
            padding: 16px 0;
        }

        .semester-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 30px;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .semester-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-muted);
            white-space: nowrap;
        }

        .semester-label i {
            font-size: 16px;
            color: var(--accent-light);
        }

        .semester-tabs {
            display: flex;
            gap: 8px;
            overflow-x: auto;
            scrollbar-width: none;
            padding: 4px;
        }

        .semester-tabs::-webkit-scrollbar { display: none; }

        .sem-tab {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 22px;
            background: var(--bg-glass);
            border: 1px solid var(--border-color);
            border-radius: 50px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .sem-tab::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(139, 92, 246, 0.05));
            opacity: 0;
            transition: opacity 0.3s;
        }

        .sem-tab:hover {
            border-color: rgba(99, 102, 241, 0.2);
            color: var(--text-secondary);
        }

        .sem-tab:hover::before { opacity: 1; }

        .sem-tab.active {
            background: linear-gradient(135deg, var(--accent), var(--accent-purple));
            border-color: transparent;
            color: white;
            box-shadow: 0 4px 20px rgba(99, 102, 241, 0.3);
        }

        .sem-tab.active::before { display: none; }

        .sem-num {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
            position: relative;
            z-index: 1;
        }

        .sem-tab:not(.active) .sem-num {
            background: rgba(255, 255, 255, 0.06);
        }

        .sem-tab.active .sem-num {
            background: rgba(255, 255, 255, 0.2);
        }

        .sem-text {
            position: relative;
            z-index: 1;
        }

        /* ==================== MAIN CONTENT ==================== */
        .content-wrapper {
            position: relative;
            z-index: 1;
            max-width: 1400px;
            margin: 0 auto;
            padding: 30px 30px 60px;
        }

        /* ==================== STUDENT INFO BAR ==================== */
        .info-bar {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 20px 28px;
            margin-bottom: 30px;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            animation: fadeInUp 0.6s ease 0.2s both;
            position: relative;
            overflow: hidden;
        }

        .info-bar::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--accent), var(--accent-purple), var(--accent-pink), var(--accent-cyan));
        }

        .info-bar:hover {
            border-color: var(--border-glow);
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .info-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .info-icon.purple { background: rgba(139, 92, 246, 0.15); color: var(--accent-violet); }
        .info-icon.blue { background: rgba(59, 130, 246, 0.15); color: #60a5fa; }
        .info-icon.green { background: rgba(16, 185, 129, 0.15); color: var(--accent-emerald); }
        .info-icon.cyan { background: rgba(6, 182, 212, 0.15); color: #22d3ee; }

        .info-detail small {
            display: block;
            font-size: 11px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }

        .info-detail strong {
            font-size: 14px;
            color: white;
            font-weight: 700;
        }

        /* ==================== RESULTS TABLE ==================== */
        .results-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 24px;
            overflow: hidden;
            margin-bottom: 30px;
            transition: var(--transition);
            animation: fadeInUp 0.6s ease 0.3s both;
        }

        .results-card:hover { border-color: var(--border-glow); }

        .results-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 24px 28px;
            border-bottom: 1px solid var(--border-color);
        }

        .card-title-group {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .card-title-icon {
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

        .card-title h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 18px;
            font-weight: 700;
            color: white;
        }

        .card-title p {
            font-size: 13px;
            color: var(--text-muted);
            margin: 0;
        }

        .card-badges {
            display: flex;
            gap: 8px;
        }

        .mini-badge {
            padding: 5px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
        }

        .mini-badge.semester {
            background: rgba(99, 102, 241, 0.1);
            color: var(--accent-light);
            border: 1px solid rgba(99, 102, 241, 0.15);
        }

        .mini-badge.year {
            background: rgba(16, 185, 129, 0.1);
            color: var(--accent-emerald);
            border: 1px solid rgba(16, 185, 129, 0.15);
        }

        /* Table */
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
            letter-spacing: 1.2px;
            color: var(--text-muted);
            background: rgba(255, 255, 255, 0.015);
            border-bottom: 1px solid var(--border-color);
            white-space: nowrap;
            text-align: left;
            position: relative;
        }

        .modern-table thead th::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(99, 102, 241, 0.1), transparent);
        }

        .modern-table tbody td {
            padding: 18px 20px;
            font-size: 14px;
            color: var(--text-secondary);
            border-bottom: 1px solid rgba(255, 255, 255, 0.025);
            transition: var(--transition);
            vertical-align: middle;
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

        /* Row Number */
        .row-num {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.04);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-muted);
        }

        /* Subject Code */
        .subject-code-tag {
            display: inline-flex;
            align-items: center;
            padding: 5px 14px;
            background: rgba(99, 102, 241, 0.08);
            border: 1px solid rgba(99, 102, 241, 0.12);
            border-radius: 8px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 13px;
            font-weight: 600;
            color: var(--accent-light);
            transition: var(--transition);
        }

        tr:hover .subject-code-tag {
            background: rgba(99, 102, 241, 0.15);
            border-color: rgba(99, 102, 241, 0.25);
        }

        .subject-name-text {
            font-weight: 500;
            color: var(--text-secondary);
        }

        /* Credits */
        .credit-chip {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 28px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.06);
            font-size: 13px;
            font-weight: 700;
            color: var(--text-secondary);
        }

        /* Marks */
        .marks-display {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .marks-value {
            display: inline-flex;
            align-items: center;
            padding: 6px 16px;
            border-radius: 10px;
            font-weight: 800;
            font-size: 15px;
            font-family: 'Orbitron', sans-serif;
        }

        .marks-value.excellent { background: rgba(16, 185, 129, 0.12); color: var(--accent-emerald); border: 1px solid rgba(16, 185, 129, 0.2); }
        .marks-value.good { background: rgba(59, 130, 246, 0.12); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.2); }
        .marks-value.average { background: rgba(245, 158, 11, 0.12); color: var(--accent-yellow); border: 1px solid rgba(245, 158, 11, 0.2); }
        .marks-value.poor { background: rgba(239, 68, 68, 0.12); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.2); }

        .marks-bar {
            width: 40px;
            height: 6px;
            border-radius: 3px;
            background: rgba(255, 255, 255, 0.06);
            overflow: hidden;
        }

        .marks-bar-fill {
            height: 100%;
            border-radius: 3px;
            transition: width 1s ease;
        }

        .marks-bar-fill.excellent { background: var(--accent-green); }
        .marks-bar-fill.good { background: var(--accent-blue); }
        .marks-bar-fill.average { background: var(--accent-yellow); }
        .marks-bar-fill.poor { background: var(--accent-red); }

        /* Grade */
        .grade-display {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 44px;
            height: 32px;
            padding: 0 12px;
            border-radius: 10px;
            font-weight: 800;
            font-size: 13px;
            letter-spacing: 0.5px;
        }

        .grade-display.o { background: rgba(99, 102, 241, 0.15); color: var(--accent-light); border: 1px solid rgba(99, 102, 241, 0.2); }
        .grade-display.aplus { background: rgba(16, 185, 129, 0.15); color: var(--accent-emerald); border: 1px solid rgba(16, 185, 129, 0.2); }
        .grade-display.a { background: rgba(6, 182, 212, 0.15); color: #22d3ee; border: 1px solid rgba(6, 182, 212, 0.2); }
        .grade-display.bplus { background: rgba(245, 158, 11, 0.12); color: var(--accent-yellow); border: 1px solid rgba(245, 158, 11, 0.2); }
        .grade-display.b { background: rgba(249, 115, 22, 0.12); color: var(--accent-orange); border: 1px solid rgba(249, 115, 22, 0.2); }
        .grade-display.c { background: rgba(239, 68, 68, 0.12); color: #fca5a5; border: 1px solid rgba(239, 68, 68, 0.2); }

        /* Result Status */
        .result-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.3px;
        }

        .result-tag.pass {
            background: rgba(16, 185, 129, 0.1);
            color: var(--accent-emerald);
            border: 1px solid rgba(16, 185, 129, 0.15);
        }

        .result-tag.fail {
            background: rgba(239, 68, 68, 0.1);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.15);
        }

        /* Total Row */
        .total-row td {
            background: rgba(99, 102, 241, 0.04) !important;
            font-weight: 800;
            color: white !important;
            border-top: 2px solid rgba(99, 102, 241, 0.15);
            font-size: 15px;
        }

        /* Table Actions */
        .table-actions {
            display: flex;
            gap: 12px;
            padding: 20px 28px;
            border-top: 1px solid var(--border-color);
            flex-wrap: wrap;
        }

        .act-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 24px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: var(--transition);
        }

        .act-btn.primary { background: rgba(99, 102, 241, 0.12); color: var(--accent-light); border: 1px solid rgba(99, 102, 241, 0.18); }
        .act-btn.red { background: rgba(239, 68, 68, 0.1); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.15); }
        .act-btn.cyan { background: rgba(6, 182, 212, 0.1); color: #22d3ee; border: 1px solid rgba(6, 182, 212, 0.15); }

        .act-btn:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(0,0,0,0.3); }
        .act-btn.primary:hover { background: var(--accent); color: white; }
        .act-btn.red:hover { background: var(--accent-red); color: white; }
        .act-btn.cyan:hover { background: var(--accent-cyan); color: white; }

        /* ==================== SUMMARY CARDS ==================== */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 30px;
            animation: fadeInUp 0.6s ease 0.4s both;
        }

        .summary-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 24px;
            text-align: center;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .summary-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            border-radius: 20px 20px 0 0;
        }

        .summary-card:nth-child(1)::before { background: linear-gradient(90deg, var(--accent), var(--accent-purple)); }
        .summary-card:nth-child(2)::before { background: linear-gradient(90deg, var(--accent-green), var(--accent-emerald)); }
        .summary-card:nth-child(3)::before { background: linear-gradient(90deg, var(--accent-blue), var(--accent-cyan)); }
        .summary-card:nth-child(4)::before { background: linear-gradient(90deg, var(--accent-yellow), var(--accent-orange)); }

        .summary-card:hover {
            transform: translateY(-6px);
            border-color: var(--border-glow);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .summary-icon {
            font-size: 28px;
            margin-bottom: 12px;
        }

        .summary-card:nth-child(1) .summary-icon { color: var(--accent-violet); }
        .summary-card:nth-child(2) .summary-icon { color: var(--accent-emerald); }
        .summary-card:nth-child(3) .summary-icon { color: var(--accent-cyan); }
        .summary-card:nth-child(4) .summary-icon { color: var(--accent-yellow); }

        .summary-value {
            font-family: 'Orbitron', sans-serif;
            font-size: 30px;
            font-weight: 800;
            color: white;
            margin-bottom: 6px;
        }

        .summary-label {
            font-size: 13px;
            color: var(--text-muted);
            font-weight: 500;
        }

        /* ==================== OVERVIEW TABLE ==================== */
        .overview-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 24px;
            overflow: hidden;
            margin-bottom: 30px;
            animation: fadeInUp 0.6s ease 0.5s both;
        }

        .overview-card:hover { border-color: var(--border-glow); }

        .progress-cell {
            position: relative;
            min-width: 140px;
        }

        .progress-bar-bg {
            height: 8px;
            background: rgba(255, 255, 255, 0.04);
            border-radius: 4px;
            overflow: hidden;
            margin-bottom: 4px;
        }

        .progress-bar-fill {
            height: 100%;
            border-radius: 4px;
            background: linear-gradient(90deg, var(--accent), var(--accent-purple));
            transition: width 1.5s ease;
        }

        .progress-text {
            font-size: 12px;
            font-weight: 700;
            color: var(--accent-light);
        }

        .view-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 16px;
            background: rgba(99, 102, 241, 0.1);
            border: 1px solid rgba(99, 102, 241, 0.15);
            border-radius: 8px;
            color: var(--accent-light);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
        }

        .view-btn:hover {
            background: var(--accent);
            color: white;
            transform: translateY(-2px);
        }

        /* ==================== CHARTS ==================== */
        .charts-grid {
            display: grid;
            grid-template-columns: 1.3fr 0.7fr;
            gap: 20px;
            margin-bottom: 30px;
            animation: fadeInUp 0.6s ease 0.6s both;
        }

        .chart-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 24px;
            padding: 28px;
            transition: var(--transition);
        }

        .chart-card:hover { border-color: var(--border-glow); }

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

        .chart-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .chart-icon.purple { background: rgba(99, 102, 241, 0.15); color: var(--accent-light); }
        .chart-icon.green { background: rgba(16, 185, 129, 0.15); color: var(--accent-emerald); }

        .chart-badge-sm {
            padding: 4px 12px;
            background: rgba(99, 102, 241, 0.08);
            border: 1px solid rgba(99, 102, 241, 0.12);
            border-radius: 8px;
            font-size: 12px;
            color: var(--accent-light);
        }

        /* ==================== NO RESULTS ==================== */
        .no-results {
            text-align: center;
            padding: 80px 40px;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 24px;
            animation: fadeInUp 0.6s ease 0.3s both;
        }

        .no-results-icon {
            font-size: 80px;
            color: rgba(255, 255, 255, 0.08);
            margin-bottom: 20px;
        }

        .no-results h3 { font-size: 22px; margin-bottom: 10px; color: white; }
        .no-results p { color: var(--text-muted); margin-bottom: 24px; }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            background: var(--accent);
            color: white;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
        }

        .back-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.3);
            color: white;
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
            .summary-grid { grid-template-columns: repeat(2, 1fr); }
            .info-bar { grid-template-columns: repeat(2, 1fr); }
            .charts-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 991px) {
            .hero-flex { flex-direction: column; }
            .hero-title { font-size: 32px; }
            .nav-links { display: none; }
            .semester-container { flex-direction: column; align-items: flex-start; }
        }

        @media (max-width: 767px) {
            .hero-title { font-size: 26px; }
            .nav-container, .hero-container, .content-wrapper, .semester-container { padding-left: 16px; padding-right: 16px; }
            .info-bar { grid-template-columns: 1fr; padding: 16px; }
            .summary-grid { grid-template-columns: 1fr 1fr; gap: 12px; }
            .summary-card { padding: 18px; }
            .summary-value { font-size: 24px; }
            .table-actions { flex-direction: column; }
            .act-btn { justify-content: center; }
            .results-card-header { flex-direction: column; gap: 12px; }
            .hero-actions { flex-direction: column; }
            .hero-btn { justify-content: center; }
        }

        /* ==================== SCROLLBAR ==================== */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: var(--bg-primary); }
        ::-webkit-scrollbar-thumb { background: rgba(99, 102, 241, 0.3); border-radius: 4px; }

        /* ==================== PRINT ==================== */
        @media print {
            .navbar-ultra, .semester-section, .hero-actions, .table-actions, .charts-grid, .footer-simple { display: none !important; }
            body { background: white; color: black; }
            .results-card, .info-bar, .summary-card { border: 1px solid #ccc; background: white; }
            .modern-table thead th { background: #333; color: white; }
            .modern-table tbody td { color: black; border-color: #ddd; }
        }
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
            <a href="dashboard.php" class="nav-brand">
                <div class="nav-logo"><i class="bi bi-mortarboard-fill"></i></div>
                <span class="nav-brand-text">ResultPortal</span>
            </a>
            <ul class="nav-links">
                <li class="nav-link-item"><a href="dashboard.php"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a></li>
                <li class="nav-link-item"><a href="results.php" class="active"><i class="bi bi-file-earmark-bar-graph-fill"></i> Results</a></li>
                <li class="nav-link-item"><a href="support.php"><i class="bi bi-headset"></i> Support</a></li>
            </ul>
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
        </div>
    </nav>

    <!-- Hero -->
    <section class="results-hero">
        <div class="hero-container">
            <div class="hero-breadcrumb">
                <a href="dashboard.php"><i class="bi bi-house-fill"></i> Home</a>
                <span class="separator">/</span>
                <span class="current">Examination Results</span>
            </div>
            <div class="hero-flex">
                <div class="hero-left">
                    <span class="hero-badge">
                        <i class="bi bi-bar-chart-fill"></i>
                        <?php echo $courseType; ?> Examination
                    </span>
                    <h1 class="hero-title">
                        Semester <span class="highlight"><?php echo $selectedSemester; ?></span> Results
                    </h1>
                    <div class="hero-meta">
                        <div class="hero-meta-item">
                            <i class="bi bi-person-fill"></i>
                            <?php echo htmlspecialchars($_SESSION['student_name']); ?>
                        </div>
                        <div class="hero-meta-item">
                            <i class="bi bi-person-badge-fill"></i>
                            <?php echo htmlspecialchars($_SESSION['register_number']); ?>
                        </div>
                        <div class="hero-meta-item">
                            <i class="bi bi-book-fill"></i>
                            <?php echo htmlspecialchars($_SESSION['course_name']); ?>
                        </div>
                    </div>
                </div>
                <div class="hero-actions">
                    <a href="download_pdf.php?semester=<?php echo $selectedSemester; ?>" class="hero-btn primary">
                        <i class="bi bi-file-pdf-fill"></i> Download PDF
                    </a>
                    <button class="hero-btn glass" onclick="window.print();">
                        <i class="bi bi-printer-fill"></i> Print
                    </button>
                    <a href="dashboard.php" class="hero-btn glass">
                        <i class="bi bi-arrow-left"></i> Dashboard
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Semester Tabs -->
    <section class="semester-section">
        <div class="semester-container">
            <div class="semester-label">
                <i class="bi bi-calendar3"></i>
                <span>Semester</span>
            </div>
            <div class="semester-tabs">
                <?php foreach ($availableSemesters as $sem): ?>
                <a href="results.php?semester=<?php echo $sem; ?>" 
                   class="sem-tab <?php echo ($sem == $selectedSemester) ? 'active' : ''; ?>">
                    <span class="sem-num"><?php echo $sem; ?></span>
                    <span class="sem-text">Semester <?php echo $sem; ?></span>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Content -->
    <div class="content-wrapper">
        <?php if (!empty($results)): ?>

        <!-- Info Bar -->
        <div class="info-bar">
            <div class="info-item">
                <div class="info-icon purple"><i class="bi bi-person-fill"></i></div>
                <div class="info-detail">
                    <small>Student Name</small>
                    <strong><?php echo htmlspecialchars($_SESSION['student_name']); ?></strong>
                </div>
            </div>
            <div class="info-item">
                <div class="info-icon blue"><i class="bi bi-person-badge-fill"></i></div>
                <div class="info-detail">
                    <small>Register Number</small>
                    <strong><?php echo htmlspecialchars($_SESSION['register_number']); ?></strong>
                </div>
            </div>
            <div class="info-item">
                <div class="info-icon green"><i class="bi bi-calendar-check-fill"></i></div>
                <div class="info-detail">
                    <small>Semester</small>
                    <strong>Semester <?php echo $selectedSemester; ?></strong>
                </div>
            </div>
            <div class="info-item">
                <div class="info-icon cyan"><i class="bi bi-mortarboard-fill"></i></div>
                <div class="info-detail">
                    <small>Academic Year</small>
                    <strong><?php echo htmlspecialchars($results[0]['academic_year'] ?? 'N/A'); ?></strong>
                </div>
            </div>
        </div>

        <!-- Results Table -->
        <div class="results-card">
            <div class="results-card-header">
                <div class="card-title-group">
                    <div class="card-title-icon"><i class="bi bi-table"></i></div>
                    <div class="card-title">
                        <h3>Detailed Marks Statement</h3>
                        <p>Subject-wise results for Semester <?php echo $selectedSemester; ?></p>
                    </div>
                </div>
                <div class="card-badges">
                    <span class="mini-badge semester">Sem <?php echo $selectedSemester; ?></span>
                    <span class="mini-badge year"><?php echo htmlspecialchars($results[0]['academic_year'] ?? ''); ?></span>
                </div>
            </div>

            <div class="table-wrapper">
                <table class="modern-table" id="resultsTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Subject Code</th>
                            <th>Subject Name</th>
                            <th>Credits</th>
                            <th>Max</th>
                            <th>Marks Obtained</th>
                            <th>Grade</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sl = 1;
                        $totalMarks = 0;
                        $totalMax = 0;
                        $totalCredits = 0;
                        foreach ($results as $r):
                            $totalMarks += $r['marks_obtained'];
                            $totalMax += $r['max_marks'];
                            $totalCredits += $r['credits'];
                            
                            $marksClass = $r['marks_obtained'] >= 85 ? 'excellent' : ($r['marks_obtained'] >= 70 ? 'good' : ($r['marks_obtained'] >= 50 ? 'average' : 'poor'));
                            $gradeClass = strtolower(str_replace('+', 'plus', $r['grade']));
                            if ($gradeClass === 'aplus') $gc = 'aplus';
                            elseif ($gradeClass === 'a') $gc = 'a';
                            elseif ($gradeClass === 'bplus') $gc = 'bplus';
                            elseif ($gradeClass === 'b') $gc = 'b';
                            elseif ($gradeClass === 'o') $gc = 'o';
                            else $gc = 'c';
                        ?>
                        <tr>
                            <td><span class="row-num"><?php echo $sl++; ?></span></td>
                            <td><span class="subject-code-tag"><?php echo htmlspecialchars($r['subject_code']); ?></span></td>
                            <td><span class="subject-name-text"><?php echo htmlspecialchars($r['subject_name']); ?></span></td>
                            <td><span class="credit-chip"><?php echo $r['credits']; ?></span></td>
                            <td><?php echo $r['max_marks']; ?></td>
                            <td>
                                <div class="marks-display">
                                    <span class="marks-value <?php echo $marksClass; ?>"><?php echo $r['marks_obtained']; ?></span>
                                    <div class="marks-bar">
                                        <div class="marks-bar-fill <?php echo $marksClass; ?>" style="width: <?php echo $r['marks_obtained']; ?>%"></div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="grade-display <?php echo $gc; ?>"><?php echo $r['grade']; ?></span></td>
                            <td>
                                <span class="result-tag <?php echo strtolower($r['result_status']); ?>">
                                    <i class="bi bi-<?php echo $r['result_status'] === 'Pass' ? 'check-circle' : 'x-circle'; ?>-fill"></i>
                                    <?php echo $r['result_status']; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="total-row">
                            <td colspan="3"><strong>📊 TOTAL</strong></td>
                            <td><strong><?php echo $totalCredits; ?></strong></td>
                            <td><strong><?php echo $totalMax; ?></strong></td>
                            <td><strong><?php echo $totalMarks; ?></strong></td>
                            <td colspan="2">
                                <strong>
                                    <?php echo $summary ? $summary['percentage'] . '%' : round(($totalMarks/$totalMax)*100, 2) . '%'; ?>
                                </strong>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="table-actions">
                <a href="results.php" class="act-btn primary"><i class="bi bi-arrow-right-circle-fill"></i> All Results</a>
                <a href="download_pdf.php?semester=<?php echo $selectedSemester; ?>" class="act-btn red"><i class="bi bi-file-pdf-fill"></i> Download PDF</a>
                <button class="act-btn cyan" onclick="window.print();"><i class="bi bi-printer-fill"></i> Print</button>
            </div>
        </div>

        <!-- Summary Cards -->
        <?php if ($summary): ?>
        <div class="summary-grid">
            <div class="summary-card">
                <div class="summary-icon"><i class="bi bi-calculator"></i></div>
                <div class="summary-value"><?php echo $summary['total_marks']; ?><span style="font-size: 16px; color: var(--text-muted);">/ <?php echo $summary['max_total_marks']; ?></span></div>
                <div class="summary-label">Total Marks</div>
            </div>
            <div class="summary-card">
                <div class="summary-icon"><i class="bi bi-percent"></i></div>
                <div class="summary-value"><?php echo $summary['percentage']; ?>%</div>
                <div class="summary-label">Percentage</div>
            </div>
            <div class="summary-card">
                <div class="summary-icon"><i class="bi bi-star-fill"></i></div>
                <div class="summary-value"><?php echo $summary['sgpa']; ?></div>
                <div class="summary-label">SGPA</div>
            </div>
            <div class="summary-card">
                <div class="summary-icon"><i class="bi bi-trophy-fill"></i></div>
                <div class="summary-value"><?php echo $summary['cgpa']; ?></div>
                <div class="summary-label">CGPA</div>
            </div>
        </div>
        <?php endif; ?>

        <!-- All Semesters Overview -->
        <?php if (count($allSummaries) > 1): ?>
        <div class="overview-card">
            <div class="results-card-header">
                <div class="card-title-group">
                    <div class="card-title-icon"><i class="bi bi-grid-3x3-gap-fill"></i></div>
                    <div class="card-title">
                        <h3>All Semesters Overview</h3>
                        <p>Complete academic performance across all semesters</p>
                    </div>
                </div>
            </div>
            <div class="table-wrapper">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>Semester</th>
                            <th>Total Marks</th>
                            <th>Percentage</th>
                            <th>SGPA</th>
                            <th>CGPA</th>
                            <th>Credits</th>
                            <th>Result</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($allSummaries as $sem): ?>
                        <tr class="<?php echo $sem['semester'] == $selectedSemester ? 'active-sem-row' : ''; ?>">
                            <td><strong>Semester <?php echo $sem['semester']; ?></strong></td>
                            <td><?php echo $sem['total_marks']; ?> / <?php echo $sem['max_total_marks']; ?></td>
                            <td>
                                <div class="progress-cell">
                                    <div class="progress-bar-bg">
                                        <div class="progress-bar-fill" data-width="<?php echo $sem['percentage']; ?>"></div>
                                    </div>
                                    <span class="progress-text"><?php echo $sem['percentage']; ?>%</span>
                                </div>
                            </td>
                            <td><strong><?php echo $sem['sgpa']; ?></strong></td>
                            <td><strong><?php echo $sem['cgpa']; ?></strong></td>
                            <td><?php echo $sem['earned_credits']; ?> / <?php echo $sem['total_credits']; ?></td>
                            <td>
                                <span class="result-tag <?php echo strtolower($sem['result_status']); ?>">
                                    <i class="bi bi-<?php echo $sem['result_status'] === 'Pass' ? 'check-circle' : 'x-circle'; ?>-fill"></i>
                                    <?php echo $sem['result_status']; ?>
                                </span>
                            </td>
                            <td>
                                <a href="results.php?semester=<?php echo $sem['semester']; ?>" class="view-btn">
                                    <i class="bi bi-eye-fill"></i> View
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

        <!-- Charts -->
        <div class="charts-grid">
            <div class="chart-card">
                <div class="chart-header">
                    <div class="chart-title">
                        <div class="chart-icon purple"><i class="bi bi-bar-chart-line-fill"></i></div>
                        Subject Performance
                    </div>
                    <span class="chart-badge-sm">Sem <?php echo $selectedSemester; ?></span>
                </div>
                <canvas id="subjectChart" height="300"></canvas>
            </div>
            <div class="chart-card">
                <div class="chart-header">
                    <div class="chart-title">
                        <div class="chart-icon green"><i class="bi bi-pie-chart-fill"></i></div>
                        Grade Split
                    </div>
                </div>
                <canvas id="gradeChart" height="300"></canvas>
            </div>
        </div>

        <?php else: ?>
        <!-- No Results -->
        <div class="no-results">
            <div class="no-results-icon"><i class="bi bi-file-earmark-x"></i></div>
            <h3>No Results Available</h3>
            <p>Results for this semester have not been published yet.</p>
            <a href="dashboard.php" class="back-btn"><i class="bi bi-arrow-left"></i> Back to Dashboard</a>
        </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="footer-simple">
        <p>&copy; <?php echo date('Y'); ?> Vidya Bharathi College — <a href="dashboard.php">Dashboard</a> · <a href="support.php">Support</a> · <a href="logout.php">Logout</a></p>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {

        // Navbar scroll
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        });

        // Progress bar animations
        const progressBars = document.querySelectorAll('.progress-bar-fill[data-width]');
        const barObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.width = entry.target.dataset.width + '%';
                    }, 300);
                    barObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.3 });
        progressBars.forEach(bar => barObserver.observe(bar));

        <?php if (!empty($results)): ?>
        // Chart defaults
        Chart.defaults.color = 'rgba(255, 255, 255, 0.5)';
        Chart.defaults.borderColor = 'rgba(255, 255, 255, 0.04)';
        Chart.defaults.font.family = 'Inter';

        const subjects = <?php echo json_encode(array_column($results, 'subject_code')); ?>;
        const marks = <?php echo json_encode(array_map('intval', array_column($results, 'marks_obtained'))); ?>;
        const grades = <?php echo json_encode(array_column($results, 'grade')); ?>;

        // Subject Chart
        new Chart(document.getElementById('subjectChart'), {
            type: 'bar',
            data: {
                labels: subjects,
                datasets: [{
                    label: 'Marks',
                    data: marks,
                    backgroundColor: marks.map(m =>
                        m >= 85 ? 'rgba(16, 185, 129, 0.5)' :
                        m >= 70 ? 'rgba(59, 130, 246, 0.5)' :
                        m >= 50 ? 'rgba(245, 158, 11, 0.5)' :
                        'rgba(239, 68, 68, 0.5)'
                    ),
                    borderColor: marks.map(m =>
                        m >= 85 ? 'rgba(16, 185, 129, 1)' :
                        m >= 70 ? 'rgba(59, 130, 246, 1)' :
                        m >= 50 ? 'rgba(245, 158, 11, 1)' :
                        'rgba(239, 68, 68, 1)'
                    ),
                    borderWidth: 2,
                    borderRadius: 10,
                    borderSkipped: false,
                    barThickness: 36,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, max: 100, grid: { color: 'rgba(255,255,255,0.03)' }, ticks: { callback: v => v + '%' } },
                    x: { grid: { display: false } }
                }
            }
        });

        // Grade Distribution
        const gradeCounts = {};
        grades.forEach(g => { gradeCounts[g] = (gradeCounts[g] || 0) + 1; });

        new Chart(document.getElementById('gradeChart'), {
            type: 'doughnut',
            data: {
                labels: Object.keys(gradeCounts),
                datasets: [{
                    data: Object.values(gradeCounts),
                    backgroundColor: [
                        'rgba(99, 102, 241, 0.7)',
                        'rgba(16, 185, 129, 0.7)',
                        'rgba(6, 182, 212, 0.7)',
                        'rgba(245, 158, 11, 0.7)',
                        'rgba(236, 72, 153, 0.7)',
                        'rgba(139, 92, 246, 0.7)',
                    ],
                    borderColor: 'rgba(15, 20, 45, 1)',
                    borderWidth: 3,
                    hoverOffset: 8,
                }]
            },
            options: {
                responsive: true,
                cutout: '65%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { usePointStyle: true, padding: 15, font: { size: 12 } }
                    }
                }
            }
        });
        <?php endif; ?>

        console.log('📊 Results page loaded');
    });
    </script>
</body>
</html>