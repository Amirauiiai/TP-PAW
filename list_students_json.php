<?php
$file = __DIR__ . '/students.json';
if (!file_exists($file)) { echo "No students yet."; exit; }
$students = json_decode(file_get_contents($file), true);
echo "<h1>Students</h1><ul>";
foreach ($students as $s) {
    echo "<li>{$s['student_id']} - " . htmlspecialchars($s['name']) . " ({$s['group']})</li>";
}
echo "</ul>";
