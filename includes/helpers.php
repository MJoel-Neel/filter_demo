<?php
declare(strict_types=1);
require_once __DIR__.'/../config/database.php';
function e(mixed $v): string { return htmlspecialchars((string)$v, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }
function startSession(): void { if(session_status()===PHP_SESSION_ACTIVE)return; session_set_cookie_params(['httponly'=>true,'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off','samesite'=>'Lax']); session_start(); }
function csrf(): string { return $_SESSION['csrf']??=bin2hex(random_bytes(32)); }
function checkCsrf(): bool { return is_string($_POST['csrf']??null) && hash_equals(csrf(),$_POST['csrf']); }
function loggedIn(): bool { return !empty($_SESSION['admin']); }
function input(string $key): string { $v=$_GET[$key]??''; return is_string($v)?trim($v):''; }
function length(string $s): int { return function_exists('mb_strlen')?mb_strlen($s,'UTF-8'):preg_match_all('/./us',$s); }
function fail(Throwable $e): void { error_log((string)$e); http_response_code(500); }
function headers(): void { header("Content-Security-Policy: default-src 'self'; style-src 'self'; script-src 'self'; object-src 'none'; base-uri 'self'; frame-ancestors 'none'"); header('X-Content-Type-Options: nosniff'); header('Referrer-Policy: strict-origin-when-cross-origin'); header('Permissions-Policy: camera=(), microphone=(), geolocation=()'); if(!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off') header('Strict-Transport-Security: max-age=31536000'); }
function jsonResponse(array $data,int $status=200): never { http_response_code($status); header('Content-Type: application/json; charset=utf-8'); echo json_encode($data,JSON_THROW_ON_ERROR|JSON_INVALID_UTF8_SUBSTITUTE); exit; }
