<?php

function loadEnvFile(string $path): void
{
    if (!is_readable($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $line = trim($line);

        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        if (str_starts_with($line, 'export ')) {
            $line = trim(substr($line, 7));
        }

        $parts = explode('=', $line, 2);
        if (count($parts) !== 2) {
            continue;
        }

        $key = trim($parts[0]);
        if ($key === '') {
            continue;
        }

        // Respetar variables ya definidas por el sistema.
        if (getenv($key) !== false || array_key_exists($key, $_ENV)) {
            continue;
        }

        $value = trim($parts[1]);
        if ($value === '') {
            $parsedValue = '';
        } else {
            $isDoubleQuoted = str_starts_with($value, '"') && str_ends_with($value, '"');
            $isSingleQuoted = str_starts_with($value, "'") && str_ends_with($value, "'");

            if ($isDoubleQuoted || $isSingleQuoted) {
                $parsedValue = substr($value, 1, -1);
            } else {
                // Permite comentarios inline: KEY=valor # comentario
                $commentPos = strpos($value, ' #');
                if ($commentPos !== false) {
                    $value = substr($value, 0, $commentPos);
                }
                $parsedValue = trim($value);
            }
        }

        $_ENV[$key] = $parsedValue;
        $_SERVER[$key] = $parsedValue;
        putenv($key . '=' . $parsedValue);
    }
}
