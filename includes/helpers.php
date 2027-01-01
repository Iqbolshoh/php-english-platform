<?php

// Shared helpers: session start, output escaping, search highlighting and CSRF tokens.

function start_session()
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    // Logins last 30 days through the session cookie itself, no extra "remember me" cookies.
    $lifetime = 86400 * 30;
    ini_set('session.gc_maxlifetime', (string) $lifetime);
    ini_set('session.use_strict_mode', '1');

    session_set_cookie_params([
        'lifetime' => $lifetime,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Escapes the text and wraps every case-insensitive match of the search term in a highlight span.
function highlight($text, $search)
{
    $text = (string) $text;
    $search = (string) $search;

    if ($search === '') {
        return e($text);
    }

    $parts = preg_split('/(' . preg_quote($search, '/') . ')/iu', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
    if ($parts === false) {
        return e($text);
    }

    $html = '';
    foreach ($parts as $i => $part) {
        $html .= $i % 2 === 1 ? "<span class='highlight'>" . e($part) . '</span>' : e($part);
    }

    return $html;
}

// JSON for an inline event handler attribute: encoded, then HTML-escaped so entities cannot break out.
function js_attr($data)
{
    return e(json_encode($data, JSON_UNESCAPED_UNICODE));
}

function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

// Every POST must carry the session token, as the X-CSRF-Token header (AJAX) or the csrf_token field (forms).
function verify_csrf()
{
    $sent = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['csrf_token'] ?? '');

    if (!is_string($sent) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $sent)) {
        http_response_code(403);
        header('Content-Type: application/json');
        exit(json_encode(['status' => 'error', 'success' => false, 'message' => 'Your session has expired. Please reload the page.']));
    }
}

function json_response($data, $code = 200)
{
    http_response_code($code);
    header('Content-Type: application/json');
    exit(json_encode($data));
}

// FPDF core fonts are Windows-1252; letters outside it (ş, ğ) are transliterated instead of printed as garbage.
function pdf_text($value)
{
    $converted = @iconv('UTF-8', 'windows-1252//TRANSLIT', (string) $value);

    return $converted === false ? (string) $value : $converted;
}
