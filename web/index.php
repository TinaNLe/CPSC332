<?php
require_once 'includes/functions.php';
require_once 'includes/forms.php';
$page_title = 'Home';
include 'includes/header.php';
?>

<h1 class="site-title">University Database</h1>

<div class="roles">
    <section class="role">
        <h2 class="role-title">Students</h2>
        <div class="tool">
            <h3>Sections of a course</h3>
            <?php form_course_sections(''); ?>
        </div>
        <div class="tool">
            <h3>Courses and grades</h3>
            <?php form_student_transcript(''); ?>
        </div>
    </section>

    <section class="role">
        <h2 class="role-title">Professors</h2>
        <div class="tool">
            <h3>Class schedule</h3>
            <?php form_professor_schedule(''); ?>
        </div>
        <div class="tool">
            <h3>Grade counts</h3>
            <?php form_grade_distribution('', ''); ?>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>
