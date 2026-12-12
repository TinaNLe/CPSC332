<?php
// Students (b): given the campus-wide ID of a student, list all courses the student took and the grades.
require_once 'includes/functions.php';
require_once 'includes/forms.php';

// ---------------------------------------------------------------------------
// TODO (Person 1): paste query 4 from sql/03_queries.sql between the quotes.
// It takes one ? (the campus-wide ID) and must return these columns:
//   course_no, title, section_no, grade
// While $sql is empty, the page shows made-up preview rows instead.
// ---------------------------------------------------------------------------
$sql = '';

$preview_rows = array(
    array('course_no' => '000', 'title' => 'Sample Course A', 'section_no' => '1', 'grade' => 'A-'),
    array('course_no' => '000', 'title' => 'Sample Course B', 'section_no' => '2', 'grade' => 'B+'),
    array('course_no' => '000', 'title' => 'Sample Course C', 'section_no' => '1', 'grade' => 'A'),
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

$page_title = 'Student courses';
include 'includes/header.php';
?>

<h1>Your courses and grades</h1>
<p class="lede">Every course a student has taken and the grade received.</p>

<?php form_student_transcript($cwid); ?>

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
                render_notice('info', 'No courses were found for campus-wide ID ' . h($cwid)
                    . '. Check the ID, or this student may not have taken any courses yet.');
            } else {
                echo '<h2>Campus-wide ID ' . h($cwid) . ': ' . count($rows) . ' '
                    . (count($rows) === 1 ? 'course' : 'courses') . '</h2>';
                render_table(array(
                    'Course'  => 'course_no',
                    'Title'   => 'title',
                    'Section' => 'section_no',
                    'Grade'   => 'grade',
                ), $rows);
            }
        }
        ?>
    </section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
