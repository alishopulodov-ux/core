<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/dbf_schema.php';

function makeField(string $name, string $type, int $length): string
{
    return str_pad($name, 11, "\0") . $type . str_repeat("\0", 4) .
        chr($length) . chr(0) . str_repeat("\0", 14);
}
$file = tempnam(sys_get_temp_dir(), 'kasb_test_');
if ($file === false) {
    throw new RuntimeException('Cannot create test fixture');
}
$path = $file . '.dbf';
rename($file, $path);
try {
    $header = chr(0x30) . chr(26) . chr(12) . chr(2) .
        pack('V', 2) . pack('v', 97) . pack('v', 15) . str_repeat("\0", 20);
    $data = $header . makeField('IKOD', 'I', 4) .
        makeField('CNOM', 'C', 10) . chr(0x0D);
    if (file_put_contents($path, $data) === false) {
        throw new RuntimeException('Cannot write fixture');
    }
    $schema = readDbfSchema($path);
    assert($schema['record_count_from_header'] === 2);
    assert($schema['record_length'] === 15);
    assert(count($schema['fields']) === 2);
    assert($schema['fields'][0]['name'] === 'IKOD');
    assert($schema['fields'][0]['type'] === 'I');
    assert($schema['fields'][1]['name'] === 'CNOM');
    if ($schema['record_count_from_header'] !== 2 ||
        $schema['fields'][0]['name'] !== 'IKOD' ||
        $schema['fields'][1]['name'] !== 'CNOM') {
        throw new RuntimeException('DBF parser assertion failed');
    }
    echo "DBF metadata-only test passed\n";
} finally {
    @unlink($path);
}
