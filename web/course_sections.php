<?php
// Students (a): the sections of a course, where and when they meet, and how many students are enrolled.
require_once 'includes/functions.php';
require_once 'includes/forms.php';

$sql = '
    SELECT S.SectionNo AS section_no, S.Classroom AS classroom, S.MeetingDays AS meeting_days,
           S.BeginTime AS begin_time, S.EndTime AS end_time, COUNT(E.CWID) AS num_enrolled
    FROM SECTION S
    LEFT JOIN ENROLLMENT E ON E.CourseNo = S.CourseNo AND E.SectionNo = S.SectionNo
    WHERE S.CourseNo = ?
    GROUP BY S.CourseNo, S.SectionNo, S.Classroom, S.MeetingDays, S.BeginTime, S.EndTime
    ORDER BY S.SectionNo';

// Sample rows shown while $sql is empty.
$preview_rows = array(
    array('section_no' => '1', 'classroom' => 'CS-101', 'meeting_days' => 'MW',
          'begin_time' => '08:00:00', 'end_time' => '09:15:00', 'num_enrolled' => 5),
    array('section_no' => '2', 'classroom' => 'CS-202', 'meeting_days' => 'TTh',
          'begin_time' => '16:00:00', 'end_time' => '17:15:00', 'num_enrolled' => 0),
);

$course = get_param('course');
$searched = ($course !== '');
$error = null;
$rows = array();

if ($searched) {
    if (!preg_match('/^[A-Za-z0-9 \-]{1,15}$/', $course)) {
        $error = 'A course number can only contain letters, digits, spaces and dashes.';
    } elseif ($sql === '') {
        $rows = $preview_rows;
    } else {
        $result = run_query($sql, 's', array($course));
        $error = $result['error'];
        $rows = $result['rows'];
    }
}

$page_title = 'Sections of a course';
include 'includes/header.php';
?>

<h1>Sections of a course</h1>

<?php form_course_sections($course); ?>

<?php
if ($searched) {
    if ($error !== null) {
        render_notice('error', h($error));
    } else {
        if ($sql === '') {
            render_preview_notice();
        }
        if (count($rows) === 0) {
            render_notice('info', 'No sections found.');
        } else {
            render_table(array(
                'Section'           => 'section_no',
                'Classroom'         => 'classroom',
                'Meeting days'      => 'meeting_days',
                'Time'              => function ($r) { return format_time_range($r['begin_time'], $r['end_time']); },
                'Students enrolled' => 'num_enrolled',
            ), $rows);
        }
    }
}
?>

<?php include 'includes/footer.php'; ?>
