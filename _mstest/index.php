<?php header('Content-Type: text/plain'); echo 'ok ' . ($_SERVER['REQUEST_METHOD'] ?? '') . ' ' . strlen(file_get_contents('php://input'));
