<?php
// Shared helpers used by every page.
// Written to run on older PHP versions too, in case the department server is not up to date.

/** Escape text for safe display in HTML. */
function h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** Read a trimmed value from the query string, or '' if it is missing. */
function get_param($name)
{
    return isset($_GET[$name]) ? trim((string) $_GET[$name]) : '';
}

/**
 * Connect to MySQL once per request.
 * Returns a mysqli object, or an error message string if it could not connect.
 */
function db_connect()
{
    static $conn = null;
    if ($conn !== null) {
        return $conn;
    }

    $config = __DIR__ . '/config.php';
    if (!file_exists($config)) {
        return 'No database settings yet. Copy includes/config.example.php to includes/config.php and fill it in.';
    }
    require_once $config;

    mysqli_report(MYSQLI_REPORT_OFF);
    $db = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($db->connect_error) {
        return 'Could not connect to the database: ' . $db->connect_error;
    }
    $db->set_charset('utf8');
    $conn = $db;
    return $conn;
}

/**
 * Run a prepared SELECT and return array('rows' => [...], 'error' => null|string).
 *
 * $types  is the mysqli type string, e.g. 's' for one string, 'ss' for two.
 * $params is the list of values that replace each ? in $sql, in order.
 *
 * Uses bind_result rather than get_result, so it works even if the server's
 * PHP was built without the mysqlnd driver.
 */
function run_query($sql, $types, $params)
{
    $db = db_connect();
    if (is_string($db)) {
        return array('rows' => array(), 'error' => $db);
    }

    $stmt = $db->prepare($sql);
    if (!$stmt) {
        return array('rows' => array(), 'error' => 'The query could not be prepared: ' . $db->error);
    }

    if ($types !== '') {
        $bind = array($types);
        foreach ($params as $i => $unused) {
            $bind[] = &$params[$i];
        }
        call_user_func_array(array($stmt, 'bind_param'), $bind);
    }

    if (!$stmt->execute()) {
        $error = $stmt->error;
        $stmt->close();
        return array('rows' => array(), 'error' => 'The query failed: ' . $error);
    }

    $rows = array();
    $meta = $stmt->result_metadata();
    if ($meta) {
        $row = array();
        $refs = array();
        while ($field = $meta->fetch_field()) {
            $row[$field->name] = null;
            $refs[] = &$row[$field->name];
        }
        call_user_func_array(array($stmt, 'bind_result'), $refs);
        while ($stmt->fetch()) {
            $copy = array();
            foreach ($row as $key => $value) {
                $copy[$key] = $value;
            }
            $rows[] = $copy;
        }
    }
    $stmt->close();

    return array('rows' => $rows, 'error' => null);
}

/** Turn a MySQL TIME such as '13:30:00' into '1:30 PM'. Leaves other text unchanged. */
function format_time($value)
{
    if (preg_match('/^(\d{1,2}):(\d{2})/', (string) $value, $m)) {
        $hour = (int) $m[1];
        $suffix = $hour >= 12 ? 'PM' : 'AM';
        $hour = $hour % 12;
        if ($hour === 0) {
            $hour = 12;
        }
        return $hour . ':' . $m[2] . ' ' . $suffix;
    }
    return (string) $value;
}

/** Show a time range, e.g. '10:00 AM – 11:15 AM'. */
function format_time_range($begin, $end)
{
    return format_time($begin) . ' – ' . format_time($end);
}

/** Show only the last 4 digits of an SSN, e.g. '***-**-6789'. */
function mask_ssn($ssn)
{
    return '***-**-' . substr($ssn, -4);
}

/**
 * Print a results table.
 * $columns maps a column heading to either a row key, or a function that builds the cell text from the row.
 */
function render_table($columns, $rows)
{
    echo '<div class="table-wrap"><table class="results">';
    echo '<thead><tr>';
    foreach ($columns as $heading => $unused) {
        echo '<th>' . h($heading) . '</th>';
    }
    echo '</tr></thead><tbody>';
    foreach ($rows as $row) {
        echo '<tr>';
        foreach ($columns as $source) {
            if (is_callable($source)) {
                $cell = call_user_func($source, $row);
            } else {
                $cell = isset($row[$source]) ? $row[$source] : '';
            }
            echo '<td>' . h($cell) . '</td>';
        }
        echo '</tr>';
    }
    echo '</tbody></table></div>';
}

/** A coloured message box. $type is 'info', 'error' or 'preview'. */
function render_notice($type, $message)
{
    echo '<div class="notice notice-' . h($type) . '">' . $message . '</div>';
}

/** The banner shown while a page's SQL has not been filled in yet. */
function render_preview_notice()
{
    render_notice(
        'preview',
        '<strong>Preview mode.</strong> This page is not connected to the database yet, '
        . 'so the rows below are made-up sample data that only show the layout. '
        . 'Do not use these in the report.'
    );
}
