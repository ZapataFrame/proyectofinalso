<?php 
header('Content-Type: application/json');
echo json_encode([
    'status' => 'success',
    'request_method' => $_SERVER['REQUEST_METHOD'],
    'working_dir' => __DIR__,
    'request_uri' => $_SERVER['REQUEST_URI']
]);