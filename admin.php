<?php

$pw = password_hash('admin', PASSWORD_DEFAULT);
echo $pw . PHP_EOL;