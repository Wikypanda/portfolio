<?php
echo "<h2>Configuration PHP</h2>";
echo "<pre>";
echo "allow_url_fopen: " . (ini_get('allow_url_fopen') ? '✅ ON' : '❌ OFF') . "\n";
echo "max_execution_time: " . ini_get('max_execution_time') . "s\n";
echo "default_socket_timeout: " . ini_get('default_socket_timeout') . "s\n";
echo "stream_context: " . (function_exists('stream_context_create') ? '✅ Available' : '❌ Not available') . "\n";
echo "</pre>";
?>
