<?php
header('Content-Type: application/json');

// Simple test response
echo json_encode(['test' => 'working', 'timestamp' => date('Y-m-d H:i:s')]);
?>
