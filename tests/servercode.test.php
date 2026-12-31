<?php

use Skaidb\SkaidbException;

test('server error codes', function () {
    $dir = getenv('SKAIDB_CONFORMANCE') ?: __DIR__ . '/../conformance';
    $rows = file($dir . '/errors.tsv', FILE_IGNORE_NEW_LINES);
    if (!$rows) throw new RuntimeException('missing errors.tsv');
    foreach ($rows as $row) {
        [$code, $message] = explode("\t", $row);
        assert_eq($code === '-' ? null : $code, (new SkaidbException($message))->serverCode());
    }
});
