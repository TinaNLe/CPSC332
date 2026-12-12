<?php
// The four search forms. Each is used on the home page and again at the top of its own results page.

function form_professor_schedule($ssn)
{
    ?>
    <form class="search" action="professor_schedule.php" method="get">
        <label for="ssn">Professor's Social Security number</label>
        <div class="field-row">
            <input type="text" id="ssn" name="ssn" value="<?php echo h($ssn); ?>"
                   placeholder="123-45-6789" inputmode="numeric" autocomplete="off" required>
            <button type="submit">Show classes</button>
        </div>
    </form>
    <?php
}

function form_grade_distribution($course, $section)
{
    ?>
    <form class="search" action="grade_distribution.php" method="get">
        <div class="field-pair">
            <div>
                <label for="gd-course">Course number</label>
                <input type="text" id="gd-course" name="course" value="<?php echo h($course); ?>"
                       placeholder="e.g. 332" autocomplete="off" required>
            </div>
            <div>
                <label for="gd-section">Section number</label>
                <input type="text" id="gd-section" name="section" value="<?php echo h($section); ?>"
                       placeholder="e.g. 1" autocomplete="off" required>
            </div>
        </div>
        <button type="submit">Count grades</button>
    </form>
    <?php
}

function form_course_sections($course)
{
    ?>
    <form class="search" action="course_sections.php" method="get">
        <label for="cs-course">Course number</label>
        <div class="field-row">
            <input type="text" id="cs-course" name="course" value="<?php echo h($course); ?>"
                   placeholder="e.g. 332" autocomplete="off" required>
            <button type="submit">Show sections</button>
        </div>
    </form>
    <?php
}

function form_student_transcript($cwid)
{
    ?>
    <form class="search" action="student_transcript.php" method="get">
        <label for="cwid">Campus-wide ID</label>
        <div class="field-row">
            <input type="text" id="cwid" name="cwid" value="<?php echo h($cwid); ?>"
                   placeholder="e.g. 888123456" autocomplete="off" required>
            <button type="submit">Show courses</button>
        </div>
    </form>
    <?php
}
