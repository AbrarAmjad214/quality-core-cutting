<?php

namespace App\Support;

/**
 * Conservative CSS minifier (no extra dependencies): removes comments and
 * whitespace only. Quoted strings are protected, and spaces around + and -
 * are kept so calc() keeps working.
 */
class CssMinifier
{
    /** Minified CSS, or null if the result looks broken (unbalanced braces). */
    public static function minify(string $css): ?string
    {
        // protect quoted strings
        $strings = [];
        $css = preg_replace_callback('/"(?:[^"\\\\]|\\\\.)*"|\'(?:[^\'\\\\]|\\\\.)*\'/s', function ($m) use (&$strings) {
            $strings[] = $m[0];

            return "\x00" . (count($strings) - 1) . "\x00";
        }, $css);

        $css = preg_replace('#/\*.*?\*/#s', '', $css);         // comments
        $css = preg_replace('/\s+/', ' ', $css);                // collapse whitespace
        $css = preg_replace('/\s*([{};,>~])\s*/', '$1', $css);  // around punctuation
        $css = preg_replace('/:\s+/', ':', $css);               // after colon (never before: ".a :hover" differs)
        $css = str_replace(';}', '}', trim($css));

        $css = preg_replace_callback('/\x00(\d+)\x00/', fn ($m) => $strings[(int) $m[1]], $css);

        return substr_count($css, '{') === substr_count($css, '}') ? $css : null;
    }

    /**
     * Write $src (absolute path to a .css file) to its .min.css sibling.
     * Returns the .min path, or null if minifying or writing failed.
     */
    public static function build(string $src): ?string
    {
        $out = preg_replace('/\.css$/', '.min.css', $src);
        $css = is_file($src) ? self::minify(file_get_contents($src)) : null;

        if ($css === null || $out === $src) {
            return null;
        }

        // write to a temp file and rename, so a request never sees half a file
        $tmp = $out . '.' . getmypid() . '.tmp';
        if (@file_put_contents($tmp, $css) === false || ! @rename($tmp, $out)) {
            @unlink($tmp);

            return null;
        }

        return $out;
    }
}
