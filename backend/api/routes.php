<?php
declare(strict_types=1);
require_once __DIR__ . '/../config.php';
roamly_handle_options();
if ($_SERVER['REQUEST_METHOD'] !== 'GET') roamly_json_response(['success' => false, 'message' => 'Method not allowed'], 405);
$contents = file_get_contents(ROAMLY_DATA_FILE);
if ($contents === false) roamly_json_response(['success' => false, 'message' => 'Travel data unavailable'], 500);
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: ' . ROAMLY_ALLOWED_ORIGIN);
echo $contents;
