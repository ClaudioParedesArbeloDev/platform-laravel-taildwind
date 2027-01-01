<?php

namespace App\Support;

use Illuminate\Http\Request;

class SafeRedirect
{
    /**
     * Return $target only when it stays on this site, otherwise $fallback.
     */
    public static function to(Request $request, mixed $target, string $fallback): string
    {
        // Browsers read "\" as "/" and drop tabs and line breaks, so reject them.
        if (! is_string($target) || preg_match('/[\\\\\x00-\x20]/', $target)) {
            return $fallback;
        }

        // A path on this site, but not a protocol-relative "//host" URL.
        if (str_starts_with($target, '/') && ! str_starts_with($target, '//')) {
            return $target;
        }

        $parts = parse_url($target);

        $sameSite = is_array($parts)
            && in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true)
            && strcasecmp($parts['host'] ?? '', $request->getHost()) === 0
            && ! isset($parts['user']);

        return $sameSite ? $target : $fallback;
    }
}
