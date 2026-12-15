<?php
// Professors (a): the title, classroom, meeting days and time of a professor's classes, by SSN.
require_once 'includes/functions.php';
require_once 'includes/forms.php';

$sql = '
    SELECT C.CTitle AS title, S.Classroom AS classroom, S.MeetingDays AS meeting_days,
           S.BeginTime AS begin_time, S.EndTime AS end_time
    FROM SECTION S
    JOIN COURSE C ON C.CourseNo = S.CourseNo
    WHERE S.ProfSSN = ?
    ORDER BY S.CourseNo, S.SectionNo';

// Sample rows shown while $sql is empty.
$preview_rows = array(
    array('title' => 'Sample Course A', 'classroom' => 'CS-101', 'meeting_days' => 'MW',
          'begin_time' => '10:00:00', 'end_time' => '11:15:00'),
    array('title' => 'Sample Course B', 'classroom' => 'CS-202', 'meeting_days' => 'TTh',
          'begin_time' => '13:00:00', 'end_time' => '14:15:00'),
);

$ssn_input = get_param('ssn');
$ssn = preg_replace('/\D/', '', $ssn_input);   // keep digits only, so 123-45-6789 also works
$searched = ($ssn_input !== '');
$error = null;
$rows = array();

if ($searched) {
    if (strlen($ssn) !== 9) {
        $error = 'A Social Security number has 9 digits.';
    } elseif ($sql === '') {
        $rows = $preview_rows;
    } else {
        $result = run_query($sql, 's', array($ssn));
        $error = $result['error'];
        $rows = $result['rows'];
    }
}

$page_title = 'Class schedule';
include 'includes/header.php';
?>

<h1>Class schedule</h1>

<?php form_professor_schedule($ssn_input); ?>

<?php
if ($searched) {
    if ($error !== null) {
        render_notice('error', h($error));
    } else {
        if ($sql === '') {
            render_preview_notice();
        }
        if (count($rows) === 0) {
            render_notice('info', 'No classes found.');
        } else {
            render_table(array(
                'Title'        => 'title',
                'Classroom'    => 'classroom',
                'Meeting days' => 'meeting_days',
                'Time'         => function ($r) { return format_time_range($r['begin_time'], $r['end_time']); },
            ), $rows);
        }
    }
}
?>

<?php include 'includes/footer.php'; ?>
