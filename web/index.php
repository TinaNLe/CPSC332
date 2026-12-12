<?php
require_once 'includes/functions.php';
require_once 'includes/forms.php';
$page_title = 'Home';
include 'includes/header.php';
?>

<section class="intro">
    <h1>University Database</h1>
    <p>Look up class schedules, grades and course sections.</p>
</section>

<h2 class="group-title">For professors</h2>
<div class="cards">
    <article class="card">
        <h3>Your class schedule</h3>
        <p>Enter your Social Security number to see the title, classroom, meeting days and time of each class you teach.</p>
        <?php form_professor_schedule(''); ?>
    </article>
    <article class="card">
        <h3>Grade counts for a section</h3>
        <p>Enter a course and section to see how many students received each grade.</p>
        <?php form_grade_distribution('', ''); ?>
    </article>
</div>

<h2 class="group-title">For students</h2>
<div class="cards">
    <article class="card">
        <h3>Sections of a course</h3>
        <p>Enter a course number to see its sections, with classrooms, meeting times and how many students are enrolled.</p>
        <?php form_course_sections(''); ?>
    </article>
    <article class="card">
        <h3>Your courses and grades</h3>
        <p>Enter your campus-wide ID to see every course you have taken and the grade you received.</p>
        <?php form_student_transcript(''); ?>
    </article>
</div>

<?php include 'includes/footer.php'; ?>
