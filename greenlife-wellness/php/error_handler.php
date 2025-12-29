<?php
function handleError($errno, $errstr, $errfile, $errline) {
    error_log("Error [$errno] in $errfile at line $errline: $errstr");
    if (!(error_reporting() & $errno)) {
        return;
    }
    http_response_code(500);
    echo "An internal error occurred. Please try again later.";
    exit();
}

function handleException($exception) {
    error_log("Uncaught Exception: " . $exception->getMessage());
    http_response_code(500);
    echo "An internal error occurred. Please try again later.";
    exit();
}

set_error_handler('handleError');
set_exception_handler('handleException');
?>