<?php
// Students (b): every course a student took and the grade, by campus-wide ID.
require_once 'includes/functions.php';
require_once 'includes/forms.php';

$sql = '
    SELECT E.CourseNo AS course_no, C.CTitle AS title, E.Grade AS grade
    FROM ENROLLMENT E
    JOIN COURSE C ON C.CourseNo = E.CourseNo
    WHERE E.CWID = ?
    ORDER BY E.CourseNo';

// Sample rows shown while $sql is empty.
$preview_rows = array(
    array('course_no' => '000', 'title' => 'Sample Course A', 'grade' => 'A-'),
    array('course_no' => '000', 'title' => 'Sample Course B', 'grade' => 'B+'),
    array('course_no' => '000', 'title' => 'Sample Course C', 'grade' => 'A'),
);

$cwid = get_param('cwid');
$searched = ($cwid !== '');
$error = null;
$rows = array();

if ($searched) {
    if (!preg_match('/^[A-Za-z0-9]{1,15}$/', $cwid)) {
        $error = 'A campus-wide ID can only contain letters and digits.';
    } elseif ($sql === '') {
        $rows = $preview_rows;
    } else {
        $result = run_query($sql, 's', array($cwid));
        $error = $result['error'];
        $rows = $result['rows'];
    }
}

$page_title = 'Courses and grades';
include 'includes/header.php';
?>

<h1>Courses and grades</h1>

<?php form_student_transcript($cwid); ?>

<?php
if ($searched) {
    if ($error !== null) {
        render_notice('error', h($error));
    } else {
        if ($sql === '') {
            render_preview_notice();
        }
        if (count($rows) === 0) {
            render_notice('info', 'No courses found.');
        } else {
            render_table(array(
                'Course' => 'course_no',
                'Title'  => 'title',
                'Grade'  => 'grade',
            ), $rows);
        }
    }
}
?>

<?php include 'includes/footer.php'; ?>
