<?php

namespace App;

final class ContactData
{
    public static function normalize(array $input): array
    {
        if (isset($input['email'])) {
            $input['email'] = mb_strtolower(trim($input['email']));
        }

        return $input;
    }
}
