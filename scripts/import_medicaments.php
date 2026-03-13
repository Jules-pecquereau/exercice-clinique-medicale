<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$path = $argv[1] ?? null;
if (! $path) {
    echo "Usage: php import_medicaments.php /path/to/CIS_bdpm.txt\n";
    exit(1);
}
if (! file_exists($path)) {
    echo "File not found: $path\n";
    exit(1);
}

$fh = fopen($path, 'r');
if (! $fh) {
    echo "Unable to open file: $path\n";
    exit(1);
}

// Find first non-empty line to detect delimiter and header
$headerLine = null;
while (($line = fgets($fh)) !== false) {
    $line = trim($line);
    if ($line !== '') { $headerLine = $line; break; }
}
if ($headerLine === null) { echo "File is empty\n"; exit(1); }

// Detect delimiter
$delim = "|";
if (strpos($headerLine, '|') !== false) { $delim = '|'; }
elseif (strpos($headerLine, '\t') !== false) { $delim = "\t"; }
elseif (strpos($headerLine, ';') !== false) { $delim = ';'; }
elseif (strpos($headerLine, ',') !== false) { $delim = ','; }

$headers = str_getcsv($headerLine, $delim);
$norm = array_map(function($h){ return mb_strtoupper(trim(preg_replace('/[^A-Z0-9_]/i','_', $h))); }, $headers);

// Determine indexes
$idxCode = null; $idxDesignation = null; $idxLabo = null;
foreach ($norm as $i => $h) {
    if ($idxCode === null && (stripos($h, 'CIS') !== false || stripos($h, 'CIP') !== false || stripos($h, 'CODE') !== false)) { $idxCode = $i; }
    if ($idxDesignation === null && (stripos($h, 'DENOM') !== false || stripos($h, 'NOM') !== false || stripos($h, 'DENomination') !== false || stripos($h, 'DCI') !== false)) { $idxDesignation = $i; }
    if ($idxLabo === null && (stripos($h, 'LABO') !== false || stripos($h, 'LABOR') !== false || stripos($h, 'LABORATOIRE') !== false)) { $idxLabo = $i; }
}

// If header doesn't look like header (e.g., file doesn't have header), reset file pointer and assume positions
if ($idxCode === null && $idxDesignation === null) {
    // fallback: assume pipe-separated with columns: CIS|DENOM|LABO...
    rewind($fh);
    $delim = '|';
    echo "No header detected, assuming pipe-separated with CIS, denomination, laboratoire in first columns.\n";
}

// If still missing indexes, make best-guess: 0,1,2
if ($idxCode === null) $idxCode = 0;
if ($idxDesignation === null) $idxDesignation = 1;
if ($idxLabo === null) $idxLabo = 2;

echo "Using delimiter: '" . ($delim === "\t" ? '\\t' : $delim) . "'\n";
echo "Mapping columns -> code: $idxCode, designation: $idxDesignation, labo: $idxLabo\n";

// If we used header line as first data line, we need to continue from next line; otherwise file pointer is at start
if (ftell($fh) !== 0) {
    // pointer after headerLine; continue reading from current pointer
} else {
    // we rewound and will read all lines including header as data; skip header if it looks like header
    $first = fgets($fh);
    $sample = str_getcsv(trim($first), $delim);
    $maybeHeader = false;
    foreach ($sample as $s) {
        if (preg_match('/[A-Za-z]/', $s)) { $maybeHeader = true; break; }
    }
    if ($maybeHeader) {
        // skip header
    } else {
        // move pointer back to start
        rewind($fh);
    }
}

$inserted = 0; $updated = 0; $skipped = 0; $lineNo = 0;
$db = $app['db'];
while (($line = fgets($fh)) !== false) {
    $lineNo++;
    $line = trim($line);
    if ($line === '') continue;
    // Try to ensure UTF-8 encoding (file may be Windows-1252 / ISO-8859-1)
    $enc = mb_detect_encoding($line, ['UTF-8', 'ISO-8859-1', 'Windows-1252'], true);
    if ($enc !== 'UTF-8') {
        $line = mb_convert_encoding($line, 'UTF-8', $enc ?: 'Windows-1252');
    }
    $cols = str_getcsv($line, $delim);
    // normalize indices
    $code = isset($cols[$idxCode]) ? trim($cols[$idxCode], " \t\n\r\0\x0B\"'") : null;
    $designation = isset($cols[$idxDesignation]) ? trim($cols[$idxDesignation], " \t\n\r\0\x0B\"'") : null;
    $labo = isset($cols[$idxLabo]) ? trim($cols[$idxLabo], " \t\n\r\0\x0B\"'") : null;
    if ($code === null || $code === '') { $skipped++; continue; }

    try {
        // Try update first; if no rows affected, insert
        $affected = $db->table('medicament')->where('code_medicament', $code)->update([
            'designation' => $designation ?: '',
            'laboratoire' => $labo ?: null,
        ]);
        if ($affected) {
            $updated++;
        } else {
            // insert may throw duplicate key if race condition, handle
            try {
                $db->table('medicament')->insert([
                    'code_medicament' => $code,
                    'designation' => $designation ?: '',
                    'laboratoire' => $labo ?: null,
                ]);
                $inserted++;
            } catch (Exception $e) {
                // maybe inserted by concurrent process; try update again
                $db->table('medicament')->where('code_medicament', $code)->update([
                    'designation' => $designation ?: '',
                    'laboratoire' => $labo ?: null,
                ]);
                $updated++;
            }
        }
    } catch (Exception $e) {
        echo "Line $lineNo: DB error: " . $e->getMessage() . PHP_EOL;
        $skipped++;
    }
}
fclose($fh);

echo "Import finished: inserted={$inserted}, updated={$updated}, skipped={$skipped}\n";
