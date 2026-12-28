<?php
declare(strict_types=1);

// MagentaTretung SETENV-PHP
// MagentaTretung BSD 2-Clause
// Development Complete.
// Development Completion Date: 2026-12-28 01:49 CET
// Function Version: 1
// Function Revision: 3

function setenv(
    string $key,
    string $value,
    string $type = 'softwarevariable'
): bool {

    switch ($type) {

        case 'softwarevariable':
            $_ENV[$key] = $value;
            return true;

        case 'environmentvariable':
            return putenv("{$key}={$value}");

        case 'both':
            $_ENV[$key] = $value;
            return putenv("{$key}={$value}");

        default:
            throw new InvalidArgumentException(
                "Invalid environment variable type: {$type}"
            );

    }

}

?>