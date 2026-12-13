<?php
$root = dirname(__DIR__);

$required = [
    'src/bootstrap.php',
    'src/index.php',
    'src/login.php',
    'src/register.php',
    'src/dashboard.php',
    'src/portfolio.php',
    'src/assessments.php',
    'database/schema.sql',
    'docs/SRS.md',
    'docs/SDD.md',
];

$missing = [];

foreach ($required as $path) {
    if (!is_file($root . DIRECTORY_SEPARATOR . $path)) {
        $missing[] = $path;
    }
}

if ($missing) {
    fwrite(STDERR, "Missing required project files:\n- " . implode("\n- ", $missing) . "\n");
    exit(1);
}

$schema = file_get_contents($root . '/database/schema.sql');

foreach ([
    'CREATE TABLE IF NOT EXISTS users',
    'portfolio_items',
    'assessments'
] as $needle) {
    if (strpos($schema, $needle) === false) {
        fwrite(STDERR, "Schema check failed: {$needle}\n");
        exit(1);
    }
}

// CR-003: Verify portfolio composite index
$indexChecks = [
    'idx_portfolio_user_created',
    'KEY idx_portfolio_user_created (user_id, created_at)'
];

foreach ($indexChecks as $needle) {
    if (strpos($schema, $needle) === false) {
        fwrite(STDERR, "CR-003 index check failed: {$needle}\n");
        exit(1);
    }
}

echo "EduTrack repository smoke checks passed.\n";
