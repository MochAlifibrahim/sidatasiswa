<?php
$h = @get_headers('http://127.0.0.1:8000/majors');
if (! $h) {
    echo "NO_RESPONSE\n";
    exit(1);
}
echo $h[0] . PHP_EOL;
foreach ($h as $k => $v) {
    if (is_string($k)) {
        echo $k . ': ' . (is_array($v) ? implode(', ', $v) : $v) . PHP_EOL;
    }
}
