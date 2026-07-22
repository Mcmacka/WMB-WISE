<?php
$lines = file('storage/framework/views/52348fda1af8d4ac5e9959b22cdec568.php');
foreach ($lines as $n => $line) {
    if (strpos($line, '<?php if') !== false || strpos($line, '<?php else') !== false || strpos($line, '<?php elseif') !== false || strpos($line, '<?php endif') !== false) {
        printf("%4d %s", $n+1, $line);
    }
}
