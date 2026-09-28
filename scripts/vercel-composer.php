<?php

$appDir = dirname(__DIR__) . '/Upload_Code';
$cmd = 'composer install --working-dir=' . escapeshellarg($appDir)
    . ' --no-dev --optimize-autoloader --no-interaction --ignore-platform-reqs --no-scripts --no-progress';

passthru($cmd, $code);
exit((int) $code);
