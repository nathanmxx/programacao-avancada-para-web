<?php
declare(strict_types=1);

function app_base_url(): string
{
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $directory = trim(dirname($scriptName), '/');

    if ($directory === '' || $directory === '.') {
        return '';
    }

    $segments = explode('/', $directory);
    $last = end($segments);

    if (in_array($last, ['pages', 'endpoints'], true)) {
        array_pop($segments);
    }

    if ($segments === []) {
        return '';
    }

    return '/' . implode('/', $segments);
}

function app_url(string $path = ''): string
{
    $base = app_base_url();
    $normalized = ltrim($path, '/');

    if ($normalized === '') {
        return $base === '' ? '/' : $base . '/';
    }

    return $base === '' ? '/' . $normalized : $base . '/' . $normalized;
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function render_header(string $title, string $activePage = ''): void
{
    require __DIR__ . '/../../templates/header.php';
}

function render_footer(): void
{
    require __DIR__ . '/../../templates/footer.php';
}

function format_currency(float $value): string
{
    return 'R$ ' . number_format($value, 2, ',', '.');
}

function format_number(float $value, int $decimals = 2): string
{
    return number_format($value, $decimals, ',', '.');
}

function parse_decimal(mixed $value, string $fieldLabel = 'valor'): float
{
    if (is_int($value) || is_float($value)) {
        return (float) $value;
    }

    $raw = trim((string) $value);

    if ($raw === '') {
        throw new InvalidArgumentException("Informe um {$fieldLabel} valido.");
    }

    $hasComma = str_contains($raw, ',');
    $hasDot = str_contains($raw, '.');

    if ($hasComma && $hasDot) {
        $lastComma = strrpos($raw, ',');
        $lastDot = strrpos($raw, '.');

        if ($lastComma !== false && $lastDot !== false && $lastComma > $lastDot) {
            $raw = str_replace('.', '', $raw);
            $raw = str_replace(',', '.', $raw);
        } else {
            $raw = str_replace(',', '', $raw);
        }
    } elseif ($hasComma) {
        $raw = str_replace(',', '.', $raw);
    }

    if (!is_numeric($raw)) {
        throw new InvalidArgumentException("Informe um {$fieldLabel} valido.");
    }

    return (float) $raw;
}

function parse_int(mixed $value, string $fieldLabel = 'valor'): int
{
    $raw = trim((string) $value);

    if ($raw === '' || filter_var($raw, FILTER_VALIDATE_INT) === false) {
        throw new InvalidArgumentException("Informe um {$fieldLabel} inteiro valido.");
    }

    return (int) $raw;
}
