<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$path = $argv[1] ?? null;
if (! $path) { echo "Usage: php import_bdpm_fixed.php /path/to/CIS_bdpm.txt\n"; exit(1); }
if (! file_exists($path)) { echo "File not found: $path\n"; exit(1); }
$fh = fopen($path, 'r'); if (! $fh) { echo "Unable to open file\n"; exit(1); }

$db = $app['db'];
$inserted = $updated = $skipped = 0; $lineNo = 0;
while (($raw = fgets($fh)) !== false) {
    $lineNo++;
    $raw = rtrim($raw, "\r\n");
    if ($raw === '') continue;
    // encoding
    $enc = mb_detect_encoding($raw, ['UTF-8','ISO-8859-1','Windows-1252'], true);
    if ($enc !== 'UTF-8') {
        $raw = mb_convert_encoding($raw, 'UTF-8', $enc ?: 'Windows-1252');
    }
    // Normalize spaces
    $s = preg_replace('/\s{2,}/', "||", $raw); // replace consecutive spaces by separator
    // Now try to split by our separator
    $parts = explode('||', $s);
    // Expect first part to start with code number
    if (preg_match('/^\s*(\d+)\s*(.*)$/u', $parts[0], $m)) {
        $code = $m[1];
        $firstRest = trim($m[2]);
        // Build designation: include firstRest and subsequent parts except last 1-2 parts which may be labo and Oui/Non
        if (count($parts) >= 3) {
            // assume last part is 'Oui' or 'Non' or other flag, and previous is laboratoire
            $maybeFlag = trim(end($parts));
            $maybeLabo = trim($parts[count($parts)-2]);
            if (preg_match('/^(Oui|Non)$/i', $maybeFlag)) {
                $labo = $maybeLabo;
                // designation is concatenation of middle parts
                $middle = array_slice($parts, 0, count($parts)-2);
                // remove leading code from first element
                $middle[0] = preg_replace('/^\s*\d+\s*/', '', $middle[0]);
                $designation = trim(implode(' ', $middle));
            } else {
                // fallback: last part may be labo
                $labo = trim(end($parts));
                $middle = array_slice($parts, 0, count($parts)-1);
                $middle[0] = preg_replace('/^\s*\d+\s*/', '', $middle[0]);
                $designation = trim(implode(' ', $middle));
            }
        } else {
            // fallback: whole rest is designation
            $designation = trim($firstRest . ' ' . ($parts[1] ?? ''));
            $labo = null;
        }
    } else {
        $skipped++; continue;
    }
    // cleanup
    $designation = preg_replace('/\s+/u', ' ', $designation);
    // clean laboratoire: remove trailing 'Oui' or 'Non' flags and normalize whitespace
    if ($labo) {
        $labo = preg_replace('/\s+/u', ' ', $labo); // collapse spaces
        $labo = preg_replace('/\s*(?:Oui|Non)\s*$/iu', '', $labo); // remove trailing Oui/Non
        $labo = trim($labo);
        if ($labo === '') $labo = null;
    } else {
        $labo = null;
    }

    if ($code === '') { $skipped++; continue; }

    try {
        $affected = $db->table('medicament')->where('code_medicament', $code)->update([
            'designation' => $designation ?: '',
            'laboratoire' => $labo ?: null,
        ]);
        if ($affected) $updated++; else {
            try {
                $db->table('medicament')->insert([
                    'code_medicament' => $code,
                    'designation' => $designation ?: '',
                    'laboratoire' => $labo ?: null,
                ]);
                $inserted++;
            } catch (Exception $e) {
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
echo "BDPM import finished: inserted={$inserted}, updated={$updated}, skipped={$skipped}\n";
