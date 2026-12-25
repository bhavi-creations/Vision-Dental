<?php
// LOCAL TESTING ONLY. Do not upload this file to the live site.
// On localhost/<folder>/ it turns links like /about-us into /<folder>/about-us.php.
(function () {
    $host = preg_replace('/:\d+$/', '', strtolower($_SERVER['HTTP_HOST'] ?? ''));
    $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    if (!in_array($host, ['localhost', '127.0.0.1'], true) || $base === '') {
        return;
    }
    ob_start(function ($html) use ($base) {
        $out = preg_replace_callback(
            '~(\bhref\s*=\s*)(["\'])/(?!/)([A-Za-z0-9_-]*)(?=["\'?#])~i',
            function ($m) use ($base) {
                if ($m[3] === '') {
                    return $m[1] . $m[2] . $base . '/';
                }
                $ext = is_file(__DIR__ . '/' . $m[3] . '.php') ? '.php' : '';
                return $m[1] . $m[2] . $base . '/' . $m[3] . $ext;
            },
            $html
        );
        return $out ?? $html;
    });
})();
