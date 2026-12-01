<?php
// 1. Start session with strict security parameters
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Strict');
ini_set('session.use_only_cookies', 1);
ini_set('session.name', 'LMS_SECURE_SESS');

session_start();

// 2. SECURITY HEADERS (Must be called before any HTML output)
// Prevent Clickjacking (Section 5.5)
header("X-Frame-Options: DENY");

// Prevent MIME-type sniffing (Section 5.5)
header("X-Content-Type-Options: nosniff");

// Content Security Policy (Section 5.5)
// Only allows scripts/styles from our own domain, blocking inline malicious scripts
header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:;");