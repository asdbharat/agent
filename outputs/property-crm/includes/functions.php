<?php

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function active_nav(string $needle): string
{
    return str_contains($_SERVER['REQUEST_URI'] ?? '', $needle) ? 'is-active' : '';
}

function money_range(?string $min, ?string $max): string
{
    if (!$min && !$max) {
        return 'Not set';
    }

    return trim(number_format((float) $min) . ' - ' . number_format((float) $max));
}

function badge_class(string $status): string
{
    return match (strtolower($status)) {
        'new' => 'status-blue',
        'interested', 'overdue' => 'status-orange',
        'site visit' => 'status-purple',
        'booked', 'completed', 'available' => 'status-green',
        'lost', 'sold' => 'status-red',
        default => 'status-muted',
    };
}
