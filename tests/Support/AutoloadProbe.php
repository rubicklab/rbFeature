<?php

declare(strict_types=1);

namespace Rubick\RbFeature\Tests\Support;

/**
 * Classe-sonda usada para verificar que o `autoload-dev`
 * (`Rubick\RbFeature\Tests\` -> `tests/`) está corretamente configurado.
 */
final class AutoloadProbe
{
    public static function ping(): string
    {
        return 'rbfeature';
    }
}
