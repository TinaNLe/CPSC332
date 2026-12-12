<?php
// Professors (a): given a professor's SSN, list the titles, classrooms,
// meeting days and times of his/her classes.
require_once 'includes/functions.php';
require_once 'includes/forms.php';

// ---------------------------------------------------------------------------
// TODO (Person 1): paste query 1 from sql/03_queries.sql between the quotes.
// It takes one ? (the SSN as 9 digits, no dashes) and must return these columns:
//   course_no, title, section_no, classroom, meeting_days, begin_time, end_time
// While $sql is empty, the page shows made-up preview rows instead.
// ---------------------------------------------------------------------------
$sql = '';

$preview_rows = array(
    array('course_no' => '000', 'title' => 'Sample Course A', 'section_no' => '1', 'classroom' => 'CS-101',
          'meeting_days' => 'MW', 'begin_time' => '10:00:00', 'end_time' => '11:15:00'),
    array('course_no' => '000', 'title' => 'Sample Course B', 'section_no' => '2', 'classroom' => 'CS-202',
          'meeting_days' => 'TTh', 'begin_time' => '13:00:00', 'end_time' => '14:15:00'),
);

$ssn_input = get_param('ssn');
$ssn = preg_replace('/\D/', '', $ssn_input);   // keep digits only, so 123-45-6789 also works
$searched = ($ssn_input !== '');
$error = null;
$rows = array();

if ($searched) {
    if (strlen($ssn) !== 9) {
        $error = 'A Social Security number has 9 digits. Please check the number and try again.';
    } elseif ($sql === '') {
        $rows = $preview_rows;
    } else {
        $result = run_query($sql, 's', array($ssn));
        $error = $result['error'];
        $rows = $result['rows'];
    }
}

$page_title = 'Professor class schedule';
include 'includes/header.php';
?>

<h1>Professor class schedule</h1>
<p class="lede">The title, classroom, meeting days and time of each class a professor teaches.</p>

<?php form_professor_schedule($ssn_input); ?>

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
                render_notice('info', 'No classes were found for the professor with SSN ' . h(mask_ssn($ssn))
                    . '. Check the number, or this professor may not be teaching any sections.');
            } else {
                echo '<h2>' . count($rows) . ' ' . (count($rows) === 1 ? 'class' : 'classes')
                    . ' for SSN ' . h(mask_ssn($ssn)) . '</h2>';
                render_table(array(
                    'Course'       => 'course_no',
                    'Title'        => 'title',
                    'Section'      => 'section_no',
                    'Classroom'    => 'classroom',
                    'Meeting days' => 'meeting_days',
                    'Time'         => function ($r) { return format_time_range($r['begin_time'], $r['end_time']); },
                ), $rows);
            }
        }
        ?>
    </section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
