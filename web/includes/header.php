<?php
// Page top. Set $page_title before including this file.
$current = basename($_SERVER['PHP_SELF']);

function nav_link($file, $label, $current)
{
    $class = ($file === $current) ? ' class="active"' : '';
    echo '<a href="' . h($file) . '"' . $class . '>' . h($label) . '</a>';
}
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo h($page_title); ?> · University Database</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="site-header">
    <div class="wrap">
        <a class="brand" href="index.php">University Database</a>
        <nav>
            <?php nav_link('index.php', 'Home', $current); ?>
            <span class="nav-group">Professors</span>
            <?php nav_link('professor_schedule.php', 'Class schedule', $current); ?>
            <?php nav_link('grade_distribution.php', 'Grade counts', $current); ?>
            <span class="nav-group">Students</span>
            <?php nav_link('course_sections.php', 'Course sections', $current); ?>
            <?php nav_link('student_transcript.php', 'My courses', $current); ?>
        </nav>
    </div>
</header>
<main class="wrap">
