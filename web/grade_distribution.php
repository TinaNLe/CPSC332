<?php
// Professors (b): given a course number and a section number, count how many
// students get each distinct grade, i.e. 'A', 'A-', 'B+', 'B', 'B-', etc.
require_once 'includes/functions.php';
require_once 'includes/forms.php';

// ---------------------------------------------------------------------------
// TODO (Person 1): paste query 2 from sql/03_queries.sql between the quotes.
// It takes two ? in this order: course number, section number.
// It must return these columns, best grade first:
//   grade, num_students
// While $sql is empty, the page shows made-up preview rows instead.
// ---------------------------------------------------------------------------
$sql = '';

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
        $error = 'Please enter both a course number and a section number.';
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

$total = 0;
foreach ($rows as $r) {
    $total += (int) $r['num_students'];
}

$page_title = 'Grade counts';
include 'includes/header.php';
?>

<h1>Grade counts for a section</h1>
<p class="lede">How many students received each grade in one section of a course.</p>

<?php form_grade_distribution($course, $section); ?>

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
                render_notice('info', 'No grades were found for course ' . h($course) . ', section ' . h($section)
                    . '. Check that the section exists and has enrolled students.');
            } else {
                echo '<h2>Course ' . h($course) . ', section ' . h($section) . ': '
                    . $total . ' ' . ($total === 1 ? 'student' : 'students') . '</h2>';
                render_table(array(
                    'Grade'              => 'grade',
                    'Number of students' => 'num_students',
                ), $rows);
            }
        }
        ?>
    </section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
