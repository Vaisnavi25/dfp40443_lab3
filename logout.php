<?php

require_once __DIR__ . '/session_guard.php';

// End session
end_session();

// Return to login page
header('Location: login.php');

exit;