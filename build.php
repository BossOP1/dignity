<?php
/**
 * Static build for Netlify (or any static host).
 *
 * Netlify has no PHP at request time, so this script renders every PHP page
 * to plain HTML and copies the public assets into ./public, which Netlify
 * serves. Run it after the Tailwind build:
 *
 *   npm run build && php build.php
 *
 * To add a page: create the .php file, then add it to $pages below
 * (source file => output path).
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$root = __DIR__;
$out  = $root . '/public';

// Source PHP file => static output path (pretty URLs: /tms-therapy/ -> tms-therapy/index.html).
$pages = [
    'index.php'                       => 'index.html',
    'privacy-policies/index.php'      => 'privacy-policies/index.html',
    'hipaa-policy/index.php'          => 'hipaa-policy/index.html',
    'terms-of-service/index.php'      => 'terms-of-service/index.html',
    'acceptable-use-policy/index.php' => 'acceptable-use-policy/index.html',
    'contact-us/index.php'            => 'contact-us/index.html',
];

// Files and folders copied as they are.
$copy = [
    'dist/styles.css',
    'assets/js',
    'assets/fonts',
    'assets/images',
    'favicon.ico',
    'robots.txt',
    'sitemap.xml',
];

// Never published: raw client uploads and working files.
$exclude = [
    'assets/images/02_Staff Photos',
    'assets/images/03_Office Photos',
];

function fail(string $msg): never
{
    fwrite(STDERR, "✗ {$msg}\n");
    exit(1);
}

function rrmdir(string $dir): void
{
    if (!is_dir($dir)) {
        return;
    }
    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($it as $f) {
        $f->isDir() ? rmdir($f->getPathname()) : unlink($f->getPathname());
    }
    rmdir($dir);
}

function copy_path(string $src, string $dst, array $exclude, string $root): int
{
    $rel = ltrim(substr($src, strlen($root)), '/');
    if (in_array($rel, $exclude, true) || basename($src) === '.DS_Store') {
        return 0;
    }
    if (is_file($src)) {
        @mkdir(dirname($dst), 0755, true);
        copy($src, $dst) || fail("Could not copy {$rel}");
        return 1;
    }
    $n = 0;
    foreach (scandir($src) as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        $n += copy_path("{$src}/{$item}", "{$dst}/{$item}", $exclude, $root);
    }
    return $n;
}

// 1. Preconditions.
if (!is_file("{$root}/dist/styles.css")) {
    fail('dist/styles.css is missing. Run "npm run build" first.');
}

// 2. Fresh output folder.
rrmdir($out);
mkdir($out, 0755, true);

// 3. Copy assets.
$files = 0;
foreach ($copy as $path) {
    $src = "{$root}/{$path}";
    if (!file_exists($src)) {
        fail("Missing {$path}");
    }
    $files += copy_path($src, "{$out}/{$path}", $exclude, $root);
}

// 4. Render pages. Each page is rendered in its own PHP process so that
//    page-level variables and constants never leak between pages.
foreach ($pages as $source => $target) {
    if (!is_file("{$root}/{$source}")) {
        fail("Page {$source} not found");
    }
    $cmd  = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg("{$root}/{$source}");
    $html = shell_exec("cd " . escapeshellarg($root) . " && {$cmd}");
    if (!is_string($html) || stripos($html, '</html>') === false) {
        fail("Rendering {$source} failed (no complete HTML returned)");
    }
    if (preg_match('/<b>(Fatal error|Warning|Notice|Deprecated)<\/b>|PHP (Fatal error|Warning|Notice)/', $html)) {
        fail("Rendering {$source} produced PHP errors");
    }
    $dest = "{$out}/{$target}";
    @mkdir(dirname($dest), 0755, true);
    file_put_contents($dest, $html);
    printf("  ✓ %-28s → public/%s (%s KB)\n", $source, $target, number_format(strlen($html) / 1024, 1));
}

// 5. A simple branded 404 page that Netlify serves for unknown URLs.
$notFound = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>Page not found | Dignity Brain Health</title>
<link rel="icon" href="/favicon.ico" sizes="any">
<link rel="stylesheet" href="/dist/styles.css">
</head>
<body class="flex min-h-screen items-center justify-center bg-brand-50 px-6 text-center font-sans text-ink">
<main>
<img src="/assets/images/dignity-brain-health-logo.webp" alt="Dignity Brain Health" width="800" height="169" class="mx-auto h-10 w-auto">
<h1 class="mt-10 font-display text-3xl font-semibold text-brand-950">This page is on its way</h1>
<p class="mx-auto mt-4 max-w-md text-ink/75">We're rebuilding our website. The page you're looking for isn't ready yet.</p>
<a href="/" class="btn-cta mt-8 px-6 py-3">Back to the Homepage</a>
<p class="mt-6 text-sm text-ink/65">Or call us at <a href="tel:+16178557288" class="font-semibold text-brand-800">(617) 855-7288</a></p>
</main>
</body>
</html>
HTML;
file_put_contents("{$out}/404.html", $notFound);

printf("✓ Built %d page(s) and %d asset file(s) into public/\n", count($pages), $files);
