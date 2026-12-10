<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$sid = (int) ($_GET['student'] ?? 0);
if (user()['role'] === 'student' && user()['id'] !== $sid) {
    http_response_code(403);
    exit('Access denied');
}
if (user()['role'] === 'recruiter') {
    $s = db()->prepare('SELECT COUNT(*) FROM applications a JOIN internships i ON i.id=a.internship_id WHERE a.student_id=? AND i.recruiter_id=?');
    $s->execute([$sid, user()['id']]);
    if (!$s->fetchColumn()) {
        http_response_code(403);
        exit('You may only view CVs of applicants to your internships.');
    }
}
$s = db()->prepare("SELECT cv_file,name FROM users WHERE id=? AND role='student'");
$s->execute([$sid]);
$u = $s->fetch();
if (!$u || empty($u['cv_file'])) {
    http_response_code(404);
    exit('CV not found');
}
$file = __DIR__ . '/uploads/cv/' . $u['cv_file'];
if (!is_file($file)) {
    http_response_code(404);
    exit('CV file missing');
}
$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
$mime = ['pdf' => 'application/pdf', 'doc' => 'application/msword', 'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'][$ext] ?? 'application/octet-stream';
header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($file));
header('Content-Disposition: inline; filename="Candidate_CV.' . $ext . '"');
header('X-Content-Type-Options: nosniff');
readfile($file);
exit;
