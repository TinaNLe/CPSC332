<?php
// Students (a): given a course number, list the sections of the course, including
// the classrooms, the meeting days and time, and the number of students enrolled in each section.
require_once 'includes/functions.php';
require_once 'includes/forms.php';

// ---------------------------------------------------------------------------
// TODO (Person 1): paste query 3 from sql/03_queries.sql between the quotes.
// It takes one ? (the course number) and must return these columns:
//   section_no, classroom, meeting_days, begin_time, end_time, num_enrolled
// Sections with nobody enrolled should still appear, with num_enrolled = 0.
// While $sql is empty, the page shows made-up preview rows instead.
// ---------------------------------------------------------------------------
$sql = '';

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

$page_title = 'Course sections';
include 'includes/header.php';
?>

<h1>Sections of a course</h1>
<p class="lede">Every section of a course, where and when it meets, and how many students are enrolled.</p>

<?php form_course_sections($course); ?>

<?php if ($searched): ?>
    <section class="results-section">
        <?php
        if ($error !== null) {
            render_notice('error', h($error));
        } else {
            if ($sql === '') {
                render_preview_notice();
            }
            if (count($rows) === 0) {
                render_notice('info', 'No sections were found for course ' . h($course)
                    . '. Check the course number.');
            } else {
                echo '<h2>Course ' . h($course) . ': ' . count($rows) . ' '
                    . (count($rows) === 1 ? 'section' : 'sections') . '</h2>';
                render_table(array(
                    'Section'           => 'section_no',
                    'Classroom'         => 'classroom',
                    'Meeting days'      => 'meeting_days',
                    'Time'              => function ($r) { return format_time_range($r['begin_time'], $r['end_time']); },
                    'Students enrolled' => 'num_enrolled',
                ), $rows);
            }
        }
        ?>
    </section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
