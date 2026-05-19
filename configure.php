<?php

declare(strict_types=1);

/**
 * One-shot configurator for the Bagisto Visual custom blocks template.
 * Run after cloning with `php configure.php`. Replaces the placeholder
 * strings across the package, then offers to delete itself.
 */

function ask(string $question, ?string $default = null): string
{
    $hint = $default !== null && $default !== '' ? " [{$default}]" : '';
    fwrite(STDOUT, "{$question}{$hint}: ");
    $answer = trim((string) fgets(STDIN));

    return $answer !== '' ? $answer : (string) ($default ?? '');
}

function confirm(string $question, bool $default = true): bool
{
    $hint = $default ? 'Y/n' : 'y/N';
    fwrite(STDOUT, "{$question} ({$hint}): ");
    $answer = strtolower(trim((string) fgets(STDIN)));

    if ($answer === '') {
        return $default;
    }

    return in_array($answer, ['y', 'yes'], true);
}

function studly(string $value): string
{
    return str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', $value)));
}

function replaceInFile(string $path, array $replacements): bool
{
    if (! file_exists($path)) {
        return false;
    }

    $contents = (string) file_get_contents($path);
    $updated = str_replace(array_keys($replacements), array_values($replacements), $contents);

    if ($updated === $contents) {
        return false;
    }

    file_put_contents($path, $updated);

    return true;
}

echo "\nBagisto Visual custom blocks template configurator\n";
echo "==================================================\n\n";

do {
    $vendor = strtolower(ask('Composer vendor (e.g. mycompany)'));
} while ($vendor === '');

$vendorNs = ask('PHP vendor namespace', studly($vendor));

do {
    $package = strtolower(ask('Composer package name (e.g. promo-blocks)'));
} while ($package === '');

$packageNs = ask('PHP package namespace', studly($package));

$slug = strtolower(ask(
    'Internal slug (view namespace, npm name, build directory)',
    str_replace(['-', '_'], '', $package)
));

echo "\nSummary\n";
echo "-------\n";
echo "  Composer name : {$vendor}/{$package}\n";
echo "  PHP namespace : {$vendorNs}\\{$packageNs}\n";
echo "  Slug          : {$slug}\n\n";

if (! confirm('Apply these values?', true)) {
    echo "Aborted. No files were changed.\n";
    exit(1);
}

$replacements = [
    // JSON and PHP string-literal form (double backslash).
    'Acme\\\\CustomBlocks' => "{$vendorNs}\\\\{$packageNs}",
    // Namespace and use-statement form (single backslash).
    'Acme\\CustomBlocks'   => "{$vendorNs}\\{$packageNs}",
    // Composer package name.
    'acme/custom-blocks'   => "{$vendor}/{$package}",
    // View namespace, translation namespace, block type prefix, npm name, build slug.
    'customblocks'         => $slug,
];

$files = [
    'composer.json',
    'package.json',
    'src/ServiceProvider.php',
    'src/Blocks/Hero.php',
    'resources/views/style.blade.php',
    'vite.config.ts',
    'README.md',
];

echo "\n";
foreach ($files as $file) {
    $status = replaceInFile($file, $replacements) ? 'updated  ' : 'unchanged';
    echo "  {$status}  {$file}\n";
}

echo "\nDone. Next, run `composer install` and `npm install`.\n";

if (confirm("\nDelete configure.php?", true)) {
    @unlink(__FILE__);
    echo "Removed configure.php.\n";
}
