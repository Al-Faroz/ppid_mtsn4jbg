<?php

namespace App\Libraries;

final class PageContentTypePolicy
{
    /**
     * @param list<mixed> $allowedObjectCodes
     * @param list<mixed> $referencedObjectCodes
     */
    public static function allows(array $allowedObjectCodes, array $referencedObjectCodes): bool
    {
        foreach ($referencedObjectCodes as $code) {
            if (! is_string($code) || ! in_array($code, $allowedObjectCodes, true)) {
                return false;
            }
        }

        return true;
    }
}
