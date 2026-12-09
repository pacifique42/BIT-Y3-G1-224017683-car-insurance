<?php
if (session_status() === PHP_SESSION_NONE) session_start();
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function logged_in() { return isset($_SESSION['user_id']); }
function require_login() { if (!logged_in()) { header('Location: login.php'); exit; } }
function is_agent() { return isset($_SESSION['role']) && $_SESSION['role'] === 'agent'; }
function require_agent() { require_login(); if (!is_agent()) { http_response_code(403); exit('Access denied. This page is for agents.'); } }
function flash($message = null) { if ($message !== null) { $_SESSION['flash'] = $message; return; } $m = $_SESSION['flash'] ?? ''; unset($_SESSION['flash']); return $m; }
function policy_status($status, $endDate) { if ($status === 'active' && $endDate < date('Y-m-d')) return 'expired'; return $status; }
