<?php

namespace App\Support;

/** Blog posts copied from gogreecetours.com link to pages that do not exist here: keep the words, drop the link. */
class DeadLinks
{
    private const PATHS = ['no-such-page'];

    public static function strip(?string $html): ?string
    {
        if ($html === null) {
            return null;
        }
        $dead = '(?:wp-content/[^"]*|(?:'.implode('|', self::PATHS).')/?(?:[?#][^"]*)?)';

        return preg_replace('~<a\b[^>]*?\bhref="(?:https?://(?:www\.)?gogreecetours\.com)?/'.$dead.'"[^>]*>(.*?)</a>~is', '$1', $html);
    }
}
