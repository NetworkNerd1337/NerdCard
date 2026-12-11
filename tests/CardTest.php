<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use NerdCard\Card;

$failures = 0;

function test(string $name, callable $fn): void
{
    global $failures;
    try {
        $fn();
        echo "PASS: $name\n";
    } catch (\Throwable $e) {
        echo "FAIL: $name — " . $e->getMessage() . "\n";
        $failures++;
    }
}

function assertTrue(bool $condition, string $message = ''): void
{
    if (!$condition) {
        throw new \RuntimeException($message ?: 'Expected true');
    }
}

function assertEqual(mixed $expected, mixed $actual, string $message = ''): void
{
    if ($expected !== $actual) {
        throw new \RuntimeException(
            $message ?: sprintf('Expected %s, got %s', var_export($expected, true), var_export($actual, true))
        );
    }
}

// Test 1: a card can be created with a title
test('card is created with a title', function () {
    $card = new Card(title: 'My Card');
    assertEqual('My Card', $card->title);
});

// Test 2: default contact fields are filled in by withDefaults
test('withDefaults fills missing contact fields', function () {
    $card = new Card(title: 'My Card');
    $filled = $card->withDefaults(['name' => 'Alice']);
    assertEqual('Alice', $filled->contact['name']);
    assertEqual('', $filled->contact['email']);
    assertEqual('', $filled->contact['phone']);
});

echo "\n";
if ($failures > 0) {
    echo "$failures test(s) failed\n";
    exit(1);
}
echo "All tests passed\n";
exit(0);
