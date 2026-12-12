<?php

declare(strict_types=1);

$root = getcwd();
if (! is_file($root.'/artisan') || ! is_dir($root.'/app') || ! is_file($root.'/composer.lock')) {
    fwrite(STDERR, "Run from the Laravel project root.\n");
    exit(2);
}

function run(array $command, array $validExitCodes = [0]): void
{
    echo '$ '.json_encode($command, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR).PHP_EOL;
    $process = proc_open($command, [0 => STDIN, 1 => STDOUT, 2 => STDERR], $pipes);
    if (! is_resource($process)) {
        exit(2);
    }
    $code = proc_close($process);
    echo "[exit=$code]".PHP_EOL.PHP_EOL;
    if (! in_array($code, $validExitCodes, true)) {
        exit($code > 0 ? $code : 2);
    }
}

function signals(string $id, string $label, string $pattern, array $paths): void
{
    echo "[$id] $label (triage signal)".PHP_EOL;
    $paths = array_values(array_filter($paths, 'file_exists'));
    if ($paths === []) {
        echo 'No applicable paths.'.PHP_EOL;

        return;
    }
    run(['rg', '--no-config', '--color', 'never', '--sort', 'path', '--path-separator', '/', '--line-number',
        '--with-filename', '--glob', '*.php', '--glob', '*.xml', '--', $pattern, ...$paths], [0, 1]);
}

function artisan(array $arguments): void
{
    if (! is_file('vendor/autoload.php')) {
        echo 'Artisan unavailable: install the locked dependencies and repeat this mode.'.PHP_EOL;
        exit(3);
    }
    run([PHP_BINARY, 'artisan', ...$arguments, '--no-ansi']);
}

$mode = $argv[1] ?? '';
if (! in_array($mode, ['security', 'performance', 'database', 'architecture', 'testing'], true)) {
    fwrite(STDERR, "Usage: php .agents/audit/collect.php security|performance|database|architecture|testing\n");
    exit(2);
}

printf("collector=1.0.0 mode=%s UTC=%s PHP=%s\n", $mode, gmdate(DATE_ATOM), PHP_VERSION);
run(['rg', '--version']);
if (is_dir('.git')) {
    run(['git', 'rev-parse', 'HEAD']);
    run(['git', 'status', '--porcelain', '--', 'app', 'routes', 'resources', 'database', 'tests']);
}

switch ($mode) {
    case 'security':
        signals('S01', 'Raw SQL and dynamic identifiers', 'DB::(raw|statement|unprepared|select)\(|(whereRaw|orderByRaw|selectRaw|orderBy)\(', ['app']);
        signals('S02', 'Unescaped rendering', '\{!!|innerHTML', ['resources/views']);
        signals('S03', 'CSRF form markers and middleware configuration', '<form|@csrf|ValidateCsrfToken|preventRequestForgery|csrf', ['resources/views', 'bootstrap', 'routes']);
        signals('S04', 'Authorization declarations', 'middleware\(|authorize\(|Gate::|can:|isAdmin|hasRole|abort(_unless)?\(403', ['app', 'routes', 'bootstrap']);
        signals('S05', 'Mass-assignment boundaries', '\$fillable|\$guarded|->(all|validated|validate|only)\(|forceFill\(', ['app/Http', 'app/Models']);
        artisan(['route:list', '--except-vendor', '-vv']);
        break;
    case 'performance':
        signals('P01', 'Cache paths and invalidation', '(Cache|Setting)::|cache\(|->remember\(', ['app', 'resources/views']);
        signals('P02', 'Materialization, streaming and pagination', '::all\(|->(get|paginate|simplePaginate|cursor|lazy|chunk|chunkById|limit|take)\(', ['app', 'resources/views']);
        signals('P03', 'Rendering and assets', '@vite|<img|loading="lazy"|<script', ['resources/views']);
        if (is_dir('public/build/assets')) {
            foreach (glob('public/build/assets/*') as $asset) {
                if (is_file($asset)) {
                    printf("asset %s bytes=%d\n", basename($asset), filesize($asset));
                }
            }
        }
        break;
    case 'database':
        signals('D01', 'Relationship declarations and preloads', '(belongsTo|belongsToMany|hasOne|hasMany|with|withCount|load|loadMissing)\(', ['app']);
        signals('D02', 'Iterated data and relationship access', 'foreach|->(first|find|count|exists|get)\(|\$\w+->\w+(\?->|->)', ['resources/views', 'app/Services', 'app/Http/Controllers']);
        signals('D03', 'Indexes, foreign keys and query shape', '->(index|unique|foreignId|constrained|where|whereIn|orderBy|latest)\(', ['database/migrations', 'app']);
        break;
    case 'architecture':
        signals('A01', 'State changes and transaction boundaries', 'transaction\(|beginTransaction|rollBack|lockForUpdate|->(save|delete|update|increment|decrement|sync|updateOrCreate)\(', ['app/Http', 'app/Services', 'app/Models']);
        signals('A02', 'Fallbacks, casts, validation and error handling', 'catch\s*\(|abort(_if|_unless)?\(|Str::slug|->validate\(|nullable|integer|empty\(|json_decode|in_array\(', ['app']);
        signals('A03', 'Route patterns and binding', 'Route::|->where\(|->scopeBindings\(', ['routes', 'bootstrap']);
        break;
    case 'testing':
        signals('T01', 'Existing feature assertions and test data patterns', 'it\(|test\(|assert(Successful|NotFound|Forbidden|Invalid|SessionHasErrors|DatabaseHas|Redirect)|::fake\(', ['tests/Feature']);
        signals('T02', 'Test environment settings', 'DB_CONNECTION|DB_DATABASE|CACHE_STORE|SESSION_DRIVER|MAIL_MAILER|QUEUE_CONNECTION', ['phpunit.xml']);
        $bootstrap = getenv('LASHOP_AUDIT_PHPUNIT_BOOTSTRAP');
        artisan($bootstrap === false ? ['test'] : ['test', '--bootstrap='.$bootstrap]);
        break;
}
