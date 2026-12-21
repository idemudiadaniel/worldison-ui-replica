<?php

/**
 * Worldison Academy
 * Environment Loader
 *
 * Loads environment variables from the project .env file.
 */

function load_dotenv(string $path): void
{
    if (!is_file($path)) {
        return;
    }

    $lines = file(
        $path,
        FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES
    );

    foreach ($lines as $line) {

        $line = trim($line);

        // Ignore comments
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        // Ignore invalid lines
        if (strpos($line, '=') === false) {
            continue;
        }

        [$name, $value] = explode('=', $line, 2);

        $name = trim($name);
        $value = trim($value);

        // Remove surrounding quotes
        if (
            strlen($value) >= 2 &&
            (
                ($value[0] === '"' && $value[-1] === '"') ||
                ($value[0] === "'" && $value[-1] === "'")
            )
        ) {
            $value = substr($value, 1, -1);
        }

        if ($name === '') {
            continue;
        }

        // For this project, .env is the source of truth.
        putenv($name . '=' . $value);

        $_ENV[$name] = $value;
        $_SERVER[$name] = $value;
    }
}


// Project root
$root = dirname(__DIR__) . '/.env';

load_dotenv($root);