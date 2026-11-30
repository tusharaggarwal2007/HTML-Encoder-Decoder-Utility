<?php
// Enforce global UTF-8 encoding delivery parameters cleanly
header('Content-Type: text/html; charset=utf-8');

// Force production security protocols on remote web hosts
if (isset($_SERVER['HTTP_HOST']) && $_SERVER['HTTP_HOST'] !== 'localhost' && $_SERVER['HTTP_HOST'] !== '127.0.0.1') {
    if (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === "off") {
        $redirect = 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        header('HTTP/1.1 301 Moved Permanently');
        header('Location: ' . $redirect);
        exit();
    }
}

$input_data = isset($_POST['code_data']) ? $_POST['code_data'] : '';
$operation = isset($_POST['operation']) ? $_POST['operation'] : 'encrypt';
$output_result = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($input_data)) {
    if ($operation === 'encrypt') {
        // Pure server-side Base64 conversion pipeline
        $base64_payload = base64_encode($input_data);
        
        // Output template using clear HTML tags and native client-side decoding scripts
        $output_result = "<script>document.write(new TextDecoder().decode(Uint8Array.from(atob('" . $base64_payload . "'), c => c.charCodeAt(0))));</script>";
    } else {
        // Standard stripping matrix for text restoration
        $clean_input = $input_data;
        if (strpos($clean_input, "atob('") !== false) {
            preg_match("/atob\('(.*?)'\)/", $clean_input, $matches);
            if (isset($matches[1])) { $clean_input = $matches[1]; }
        }
        $clean_input = trim(str_replace(["'", '"', ';', '<script>', '</script>'], "", $clean_input));
        $decoded = base64_decode($clean_input, true);
        $output_result = ($decoded !== false) ? $decoded : "ERROR: String alignment stream mismatch. Re-verify source template data.";
    }
}
?>
