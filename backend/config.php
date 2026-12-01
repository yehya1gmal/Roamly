<?php
declare(strict_types=1);
const ROAMLY_ALLOWED_ORIGIN = '*';
const ROAMLY_DATA_FILE = __DIR__ . '/data/travel.json';
const ROAMLY_BOOKINGS_DIR = __DIR__ . '/data/bookings';
function roamly_json_response(array $payload, int $status = 200): never { http_response_code($status); header('Content-Type: application/json; charset=utf-8'); header('Access-Control-Allow-Origin: ' . ROAMLY_ALLOWED_ORIGIN); header('Access-Control-Allow-Headers: Content-Type'); header('Access-Control-Allow-Methods: GET, POST, OPTIONS'); echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES); exit; }
function roamly_handle_options(): void { if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') roamly_json_response(['success' => true]); }
