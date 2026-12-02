<?php
/**
 * Read DBF file metadata without processing or exporting any records.
 * Usage: php tools/emis-kasb/dbf_schema.php /path/to/file.dbf
 *        php tools/emis-kasb/dbf_schema.php /path/to/directory
 *
 * IMPORTANT: Never commit real DBF/FPT/CDX files, passwords or personal records.
 */
declare(strict_types=1);

function readDbfSchema(string $file): array
{
    $handle = @fopen($file, 'rb');
    if ($handle === false) {
        throw new RuntimeException('Unable to open DBF file');
    }
    try {
        $header = fread($handle, 32);
        if ($header === false || strlen($header) !== 32) {
            throw new RuntimeException('Invalid DBF header');
        }
        $headerLength = unpack('v', substr($header, 8, 2))[1];
        $recordLength = unpack('v', substr($header, 10, 2))[1];
        $recordCount = unpack('V', substr($header, 4, 4))[1];
        if ($headerLength < 33 || $headerLength > 65535 || $recordLength < 1) {
            throw new RuntimeException('Invalid DBF header dimensions');
        }
        $fields = [];
        $position = 32;
        $foundEnd = false;
        while ($position < $headerLength) {
            $first = fread($handle, 1);
            if ($first === false || $first === '') {
                throw new RuntimeException('Unexpected end of field descriptors');
            }
            if (ord($first) === 0x0D) {
                $foundEnd = true;
                break;
            }
            if ($position + 32 > $headerLength) {
                throw new RuntimeException('Truncated field descriptor');
            }
            $rest = fread($handle, 31);
            if ($rest === false || strlen($rest) !== 31) {
                throw new RuntimeException('Invalid field descriptor');
            }
            $descriptor = $first . $rest;
            $fields[] = [
                'name' => rtrim(explode("\0", substr($descriptor, 0, 11), 2)[0], ' '),
                'type' => $descriptor[11],
                'length' => ord($descriptor[16]),
                'decimals' => ord($descriptor[17]),
            ];
            $position += 32;
        }
        if (!$foundEnd) {
            throw new RuntimeException('DBF field descriptor terminator is missing');
        }
        return [
            'file' => basename($file),
            'dbf_version_hex' => sprintf('%02X', ord($header[0])),
            'record_count_from_header' => $recordCount,
            'record_length' => $recordLength,
            'fields' => $fields,
        ];
    } finally {
        fclose($handle);
    }
}

function inspectPath(string $path): array
{
    if (is_file($path)) {
        if (strtolower(pathinfo($path, PATHINFO_EXTENSION)) !== 'dbf') {
            throw new InvalidArgumentException('Only .dbf files are accepted');
        }
        return [readDbfSchema($path)];
    }
    if (!is_dir($path)) {
        throw new InvalidArgumentException('Path does not exist');
    }
    $schemas = [];
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS)
    );
    foreach ($iterator as $item) {
        if ($item->isFile() && strtolower($item->getExtension()) === 'dbf') {
            $schemas[] = readDbfSchema($item->getPathname());
        }
    }
    usort($schemas, static fn (array $a, array $b): int => strcmp($a['file'], $b['file']));
    return $schemas;
}

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    try {
        if ($argc !== 2) {
            throw new InvalidArgumentException('Usage: php dbf_schema.php PATH');
        }
        echo json_encode(
            inspectPath($argv[1]),
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
        ), PHP_EOL;
    } catch (Throwable $e) {
        fwrite(STDERR, 'DBF schema audit failed: ' . $e->getMessage() . PHP_EOL);
        exit(1);
    }
}
