<?php
// take_attendance.php
date_default_timezone_set('Europe/Algiers'); // match user's timezone if needed
$today = date('Y-m-d');
$attendanceFile = __DIR__ . "/attendance_{$today}.json";
$studentsFile = __DIR__ . '/students.json';

if (!file_exists($studentsFile)) {
    echo "No students found. Add students first.";
    exit;
}

$students = json_decode(file_get_contents($studentsFile), true);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (file_exists($attendanceFile)) {
        echo "Attendance for today has already been taken.";
        exit;
    }
    $attendance = [];
    foreach ($students as $s) {
        $id = $s['student_id'];
        $status = isset($_POST['status'][$id]) && $_POST['status'][$id] === 'present' ? 'present' : 'absent';
        $attendance[] = ["student_id" => $id, "status" => $status];
    }
    if (file_put_contents($attendanceFile, json_encode($attendance, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) === false) {
        echo "Failed to save attendance.";
    } else {
        echo "Attendance saved to " . basename($attendanceFile);
    }
    exit;
}

// GET: show form
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Take attendance</title></head><body>
<h1>Take attendance for <?= htmlspecialchars($today) ?></h1>
<?php if (file_exists($attendanceFile)): ?>
  <p><strong>Attendance for today has already been taken.</strong></p>
<?php else: ?>
<form method="post" action="">
  <table border="1" cellpadding="6" cellspacing="0">
    <tr><th>ID</th><th>Name</th><th>Group</th><th>Status</th></tr>
    <?php foreach ($students as $s): ?>
      <tr>
        <td><?=htmlspecialchars($s['student_id'])?></td>
        <td><?=htmlspecialchars($s['name'])?></td>
        <td><?=htmlspecialchars($s['group'])?></td>
        <td>
          <label><input type="radio" name="status[<?=htmlspecialchars($s['student_id'])?>]" value="present" checked> Present</label>
          <label><input type="radio" name="status[<?=htmlspecialchars($s['student_id'])?>]" value="absent"> Absent</label>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
  <button type="submit">Submit attendance</button>
</form>
<?php endif; ?>
</body></html>
