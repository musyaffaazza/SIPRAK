<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use stdClass;

class PublicIdentifier
{
    public static function resolve(string $value, callable $builder): Model|stdClass
    {
        $record = self::resolveNullable($value, $builder);
        if (!$record) {
            throw new ModelNotFoundException();
        }

        return $record;
    }

    public static function resolveNullable(string $value, callable $builder): Model|stdClass|null
    {
        $trimmed = trim($value);
        $uuidRegex = '/^[0-9a-f]{8}-[0-9a-f]{4}-[1-8][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i';
        $query = preg_match($uuidRegex, $trimmed) === 1
            ? $builder('uuid', $trimmed)
            : $builder('id', ctype_digit($trimmed) ? (int) $trimmed : -1);

        return $query->first();
    }
}
