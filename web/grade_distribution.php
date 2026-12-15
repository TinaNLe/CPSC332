<?php
// Professors (b): how many students received each grade in one section of a course.
require_once 'includes/functions.php';
require_once 'includes/forms.php';

$sql = '
    SELECT Grade AS grade, COUNT(*) AS num_students
    FROM ENROLLMENT
    WHERE CourseNo = ? AND SectionNo = ?
    GROUP BY Grade
    ORDER BY FIELD(Grade, \'A+\',\'A\',\'A-\',\'B+\',\'B\',\'B-\',\'C+\',\'C\',\'C-\',\'D+\',\'D\',\'D-\',\'F\')';

// Sample rows shown while $sql is empty.
$preview_rows = array(
    array('grade' => 'A',  'num_students' => 2),
    array('grade' => 'A-', 'num_students' => 1),
    array('grade' => 'B+', 'num_students' => 3),
    array('grade' => 'C',  'num_students' => 1),
);

$course = get_param('course');
$section = get_param('section');
$searched = ($course !== '' || $section !== '');
$error = null;
$rows = array();

if ($searched) {
    if ($course === '' || $section === '') {
        $error = 'Enter both a course number and a section number.';
    } elseif (!preg_match('/^[A-Za-z0-9 \-]{1,15}$/', $course)) {
        $error = 'A course number can only contain letters, digits, spaces and dashes.';
    } elseif (!preg_match('/^[A-Za-z0-9]{1,5}$/', $section)) {
        $error = 'A section number can only contain letters and digits.';
    } elseif ($sql === '') {
        $rows = $preview_rows;
    } else {
        $result = run_query($sql, 'ss', array($course, $section));
        $error = $result['error'];
        $rows = $result['rows'];
    }
}

$page_title = 'Grade counts';
include 'includes/header.php';
?>

<h1>Grade counts</h1>

<?php form_grade_distribution($course, $section); ?>

<?php
if ($searched) {
    if ($error !== null) {
        render_notice('error', h($error));
    } else {
        if ($sql === '') {
            render_preview_notice();
        }
        if (count($rows) === 0) {
            render_notice('info', 'No grades found.');
        } else {
            render_table(array(
                'Grade'              => 'grade',
                'Number of students' => 'num_students',
            ), $rows);
        }
    }
}
?>

<?php include 'includes/footer.php'; ?>
