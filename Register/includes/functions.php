<?php
function e($text): string
{
    return htmlspecialchars((string) $text);
}

function post_text(string $key, bool $trim = true): string
{
    $value = $_POST[$key] ?? '';
    if (!is_string($value)) {
        return '';
    }
    if ($trim) {
        return trim($value);
    }
    return $value;
}

function post_list(string $key): array
{
    $value = $_POST[$key] ?? [];
    if (!is_array($value)) {
        return [];
    }
    return array_values(array_filter($value, 'is_string'));
}

function show_error(string $message): void
{
    if ($message !== '') {
        echo '<span class="error">' . e($message) . '</span>';
    }
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}
