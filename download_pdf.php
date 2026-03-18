<?php
/**
 * PDF Download - Student Result Management System
 * Uses HTML to generate a printable/downloadable result page
 */

require_once 'config/database.php';
initSession();
requireLogin();

$database = new Database();
$db = $database->getConnection();

$studentId = $_SESSION['student_id'];
$semester = isset($_GET['semester']) ? intval($_GET['semester']) : $_SESSION['current_semester'];

// Fetch results
$stmt = $db->prepare("
    SELECT r.marks_obtained, r.grade, r.result_status, r.academic_year,
           s.subject_code, s.subject_name, s.max_marks, s.credits
    FROM results r 
    JOIN subjects s ON r.subject_id = s.id 
    WHERE r.student_id = :student_id AND r.semester = :semester
    ORDER BY s.subject_code
");
$stmt->execute([':student_id' => $studentId, ':semester' => $semester]);
$results = $stmt->fetchAll();

// Fetch summary
$stmt = $db->prepare("
    SELECT * FROM semester_summary 
    WHERE student_id = :student_id AND semester = :semester
");
$stmt->execute([':student_id' => $studentId, ':semester' => $semester]);
$summary = $stmt->fetch();

if (empty($results)) {
    header("Location: results.php?error=no_results");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Result - <?php echo htmlspecialchars($_SESSION['register_number']); ?> - Semester <?php echo $semester; ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Times New Roman', serif; padding: 20px; background: #fff; color: #000; }
        
        .pdf-container { max-width: 800px; margin: 0 auto; border: 2px solid #000; padding: 30px; }
        
        .pdf-header { text-align: center; border-bottom: 3px double #000; padding-bottom: 15px; margin-bottom: 20px; }
        .pdf-header h1 { font-size: 24px; margin-bottom: 5px; }
        .pdf-header h2 { font-size: 18px; font-weight: normal; margin-bottom: 5px; }
        .pdf-header h3 { font-size: 16px; color: #333; margin-top: 10px; }
        
        .student-info { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 20px; padding: 15px; background: #f9f9f9; border: 1px solid #ddd; }
        .student-info p { font-size: 14px; }
        .student-info strong { display: inline-block; min-width: 140px; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 8px 12px; text-align: center; font-size: 13px; }
        th { background: #333; color: #fff; font-weight: bold; }
        tbody tr:nth-child(even) { background: #f5f5f5; }
        .text-left { text-align: left; }
        
        .summary-section { display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 10px; margin-bottom: 20px; }
        .summary-box { text-align: center; padding: 10px; border: 1px solid #333; }
        .summary-box .value { font-size: 20px; font-weight: bold; color: #333; }
        .summary-box .label { font-size: 11px; color: #666; text-transform: uppercase; }
        
        .result-status { font-size: 18px; text-align: center; padding: 10px; margin: 15px 0; font-weight: bold; }
        .result-pass { color: #28a745; border: 2px solid #28a745; }
        .result-fail { color: #dc3545; border: 2px solid #dc3545; }
        
        .pdf-footer { text-align: center; margin-top: 30px; padding-top: 15px; border-top: 1px solid #ccc; font-size: 12px; color: #666; }
        
        .print-controls { text-align: center; margin-bottom: 20px; }
        .print-controls button { padding: 10px 30px; font-size: 16px; cursor: pointer; margin: 0 5px; border: none; border-radius: 5px; }
        .btn-print { background: #6366f1; color: #fff; }
        .btn-back { background: #6c757d; color: #fff; }
        
        @media print {
            .print-controls { display: none; }
            body { padding: 0; }
            .pdf-container { border: none; }
        }
    </style>
</head>
<body>
    <div class="print-controls">
        <button class="btn-print" onclick="window.print();">🖨️ Print / Save as PDF</button>
        <button class="btn-back" onclick="history.back();">← Go Back</button>
    </div>

    <div class="pdf-container">
        <div class="pdf-header">
            <h1>🎓 VIDYA BHARATHI COLLEGE OF ARTS & SCIENCE</h1>
            <h2>(Affiliated to State University | Accredited with 'A+' Grade by NAAC)</h2>
            <h3>SEMESTER EXAMINATION RESULTS - <?php echo htmlspecialchars($results[0]['academic_year']); ?></h3>
        </div>

        <div class="student-info">
            <p><strong>Student Name:</strong> <?php echo htmlspecialchars($_SESSION['student_name']); ?></p>
            <p><strong>Register Number:</strong> <?php echo htmlspecialchars($_SESSION['register_number']); ?></p>
            <p><strong>Department:</strong> <?php echo htmlspecialchars($_SESSION['department']); ?></p>
            <p><strong>Course:</strong> <?php echo htmlspecialchars($_SESSION['course_name']); ?></p>
            <p><strong>Semester:</strong> <?php echo $semester; ?></p>
            <p><strong>Academic Year:</strong> <?php echo htmlspecialchars($results[0]['academic_year']); ?></p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>S.No</th>
                    <th>Subject Code</th>
                    <th class="text-left">Subject Name</th>
                    <th>Credits</th>
                    <th>Max Marks</th>
                    <th>Marks Obtained</th>
                    <th>Grade</th>
                    <th>Result</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $sl = 1;
                $totalMarks = 0;
                $totalMax = 0;
                foreach ($results as $result):
                    $totalMarks += $result['marks_obtained'];
                    $totalMax += $result['max_marks'];
                ?>
                <tr>
                    <td><?php echo $sl++; ?></td>
                    <td><?php echo htmlspecialchars($result['subject_code']); ?></td>
                    <td class="text-left"><?php echo htmlspecialchars($result['subject_name']); ?></td>
                    <td><?php echo $result['credits']; ?></td>
                    <td><?php echo $result['max_marks']; ?></td>
                    <td><strong><?php echo $result['marks_obtained']; ?></strong></td>
                    <td><strong><?php echo $result['grade']; ?></strong></td>
                    <td><?php echo $result['result_status']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4"><strong>TOTAL</strong></td>
                    <td><strong><?php echo $totalMax; ?></strong></td>
                    <td><strong><?php echo $totalMarks; ?></strong></td>
                    <td colspan="2"><strong><?php echo $summary ? $summary['percentage'] . '%' : round(($totalMarks/$totalMax)*100, 2) . '%'; ?></strong></td>
                </tr>
            </tfoot>
        </table>

        <?php if ($summary): ?>
        <div class="summary-section">
            <div class="summary-box">
                <div class="value"><?php echo $summary['total_marks']; ?>/<?php echo $summary['max_total_marks']; ?></div>
                <div class="label">Total Marks</div>
            </div>
            <div class="summary-box">
                <div class="value"><?php echo $summary['percentage']; ?>%</div>
                <div class="label">Percentage</div>
            </div>
            <div class="summary-box">
                <div class="value"><?php echo $summary['sgpa']; ?></div>
                <div class="label">SGPA</div>
            </div>
            <div class="summary-box">
                <div class="value"><?php echo $summary['cgpa']; ?></div>
                <div class="label">CGPA</div>
            </div>
        </div>

        <div class="result-status <?php echo $summary['result_status'] === 'Pass' ? 'result-pass' : 'result-fail'; ?>">
            OVERALL RESULT: <?php echo strtoupper($summary['result_status']); ?>
        </div>
        <?php endif; ?>

        <div class="pdf-footer">
            <p>This is a computer-generated result. No signature required.</p>
            <p>Generated on: <?php echo date('d-M-Y h:i A'); ?></p>
            <p>© <?php echo date('Y'); ?> Vidya Bharathi College of Arts & Science. All Rights Reserved.</p>
        </div>
    </div>
</body>
</html>