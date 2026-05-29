<?php
// utils/response.php

function jsonResponse($data = null, string $message = "", int $status = 200): void {
    http_response_code($status);
    echo json_encode([
        "success" => $status < 400,
        "message" => $message,
        "data" => $data
    ]);
    exit;
}