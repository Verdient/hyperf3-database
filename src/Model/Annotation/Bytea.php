<?php

declare(strict_types=1);

namespace Verdient\Hyperf3\Database\Model\Annotation;

use Attribute;
use Hyperf\Database\Schema\Blueprint;
use Hyperf\Database\Schema\ColumnDefinition;
use InvalidArgumentException;
use Override;
use Verdient\Hyperf3\Database\Model\Driver;

/**
 * PostgreSQL二进制数据
 *
 * @author Verdient。
 */
#[Attribute(Attribute::TARGET_PROPERTY)]
class Bytea extends AbstractProperty
{
    /**
     * @author Verdient。
     */
    #[Override]
    public function blueprint(string $name, Blueprint $blueprint, Driver $driver): ColumnDefinition
    {
        if ($driver !== Driver::PostgreSQL) {
            throw new InvalidArgumentException('The bytea column type requires PostgreSQL.');
        }

        return $blueprint
            ->binary($name)
            ->comment($this->comment())
            ->nullable($this->nullable());
    }
}
