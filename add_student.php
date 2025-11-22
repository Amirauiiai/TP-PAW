<?php
// add_student.php
header('Content-Type: text/html; charset=utf-8');

function sanitize($s) {
    return trim(htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Please submit the form.";
    exit;
}

$student_id = isset($_POST['student_id']) ? sanitize($_POST['student_id']) : '';
$name = isset($_POST['name']) ? sanitize($_POST['name']) : '';
$group = isset($_POST['group']) ? sanitize($_POST['group']) : '';

// Basic validation
$errors = [];
if ($student_id === '') $errors[] = "student_id is required";
if ($name === '') $errors[] = "name is required";
if ($group === '') $errors[] = "group is required";

if (!empty($errors)) {
    echo "<h3>Errors</h3><ul>";
    foreach ($errors as $e) echo "<li>" . htmlspecialchars($e) . "</li>";
    echo "</ul><p><a href='add_student_form.html'>Go back</a></p>";
    exit;
}

$file = __DIR__ . '/students.json';
$students = [];

// Load existing
if (file_exists($file)) {
    $json = file_get_contents($file);
    $decoded = json_decode($json, true);
    if (is_array($decoded)) $students = $decoded;
}

// Optional: prevent duplicate student_id
foreach ($students as $s) {
    if (isset($s['student_id']) && $s['student_id'] === $student_id) {
        echo "Student with ID $student_id already exists. <a href='add_student_form.html'>Back</a>";
        exit;
    }
}

// Add new student
$students[] = [
    "student_id" => $student_id,
    "name" => $name,
    "group" => $group
];

// Save back
if (file_put_contents($file, json_encode($students, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) === false) {
    echo "Failed to save students.json";
    exit;
}

echo "<h3>Student added successfully</h3>";
echo "<p>student_id: " . htmlspecialchars($student_id) . "<br>";
echo "name: " . htmlspecialchars($name) . "<br>";
echo "group: " . htmlspecialchars($group) . "</p>";
echo "<p><a href='add_student_form.html'>Add another</a> | <a href='list_students_json.php'>List students</a></p>";
