<?php
require_once('tcpdf_include.php');

function ReadFileSafe($file)
{
    if (!file_exists($file)) {
        die('Error: File not found: ' . $file);
    }

    $f = fopen($file, 'rb');
    if (!$f) {
        die('Error: Cannot open file: ' . $file);
    }

    $content = fread($f, filesize($file));
    fclose($f);

    return $content;
}

function MakeFont($fontfile)
{
    $file = ReadFileSafe($fontfile);

    // Validasi Type1 font
    $pos = strpos($file, 'eexec');
    if ($pos === false) {
        die('Error: font file does not seem to be valid Type1');
    }

    $size1 = $pos + 6;

    while ($size1 < strlen($file) && 
          ($file[$size1] == "\r" || 
           $file[$size1] == "\n" || 
           $file[$size1] == " ")) {
        $size1++;
    }

    $pos = strpos($file, '00000000');
    if ($pos === false) {
        die('Error: font file is corrupted');
    }

    $size2 = $pos - $size1;

    $header = substr($file, 0, $size1);
    $body = substr($file, $size1, $size2);

    echo "Font successfully processed.\n";
}

// ==========================
// EKSEKUSI
// ==========================

if (isset($argv[1])) {
    $fontfile = $argv[1];
    MakeFont($fontfile);
} else {
    echo "Usage: php makefont.php fontfile.pfb\n";
}