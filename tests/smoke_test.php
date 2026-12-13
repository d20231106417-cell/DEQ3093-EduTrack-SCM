<?php
declare(strict_types=1);


$root = dirname(__DIR__);

/**
 * Fail the smoke test with a message and a non-zero exit code.
 */
function fail(string $message): void
{
    fwrite(STDERR, $message . "\n");
    exit(1);
}

/**
 * Read a project file, failing the test if it cannot be read.
 */
function read_file(string $root, string $path): string
{
    $contents = file_get_contents($root . DIRECTORY_SEPARATOR . $path);
    if ($contents === false) {
        fail("Could not read file: {$path}");
    }
    return $contents;
}

// 1. Required project files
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
    'tests/test_cases.md',
    'tests/smoke_test.php',
    'RELEASE_NOTES.md',
];
$missing = [];
foreach ($required as $path) {
    if (!is_file($root . DIRECTORY_SEPARATOR . $path)) {
        $missing[] = $path;
    }
}
if ($missing) {
    fail("Missing required project files:\n- " . implode("\n- ", $missing));
}

// 2. Schema checks (base tables + CR-003 index)
$schema = read_file($root, 'database/schema.sql');
$schemaChecks = [
    'CREATE TABLE IF NOT EXISTS users',
    'portfolio_items',
    'assessments',
    'idx_portfolio_user_created', // CR-003
];
foreach ($schemaChecks as $needle) {
    if (strpos($schema, $needle) === false) {
        fail("Schema check failed: {$needle}");
    }
}
if (!preg_match('/idx_portfolio_user_created\s*\(\s*`?user_id`?\s*,\s*`?created_at`?\s*\)/i', $schema)) {
    fail('Schema check failed: idx_portfolio_user_created must be on (user_id, created_at)');
}

// 3. Test case traceability (CR-001, CR-002, CR-003)
$testCases = read_file($root, 'tests/test_cases.md');
foreach (['CR-001', 'CR-002', 'CR-003'] as $cr) {
    if (strpos($testCases, $cr) === false) {
        fail("Test case check failed: tests/test_cases.md does not reference {$cr}");
    }
}

// 4. CR-001: email normalization present in login and register
foreach (['src/login.php', 'src/register.php'] as $path) {
    $code = read_file($root, $path);
    if (stripos($code, 'strtolower') === false || stripos($code, 'trim') === false) {
        fail("CR-001 check failed: {$path} should trim and lowercase the email");
    }
}

// 5. Merge conflict markers must not be committed
$scan = array_merge($required, []);
foreach ($scan as $path) {
    if (substr($path, -4) === '.php' || substr($path, -3) === '.md' || substr($path, -4) === '.sql') {
        $contents = read_file($root, $path);
        if (preg_match('/^(<<<<<<< |=======$|>>>>>>> )/m', $contents)) {
            fail("Unresolved merge conflict markers found in {$path}");
        }
    }
}

echo "EduTrack repository smoke checks passed.\n";
