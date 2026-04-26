<?php
// DESTROY SESSION COMPLETELY
session_start();
session_unset();           // Clear all session variables
session_destroy();         // Destroy session
session_write_close();     // Force close session file

// Clear browser cache & cookies
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');
header('Location: index.php');  // Redirect immediately
exit();                        // STOP ALL CODE EXECUTION
?>
<!DOCTYPE html>
<html>
<!-- This HTML won't show because of redirect above -->
<head><title>Redirecting...</title></head>
<body>
    <p>Redirecting to login...</p>
    <script>window.location.href='index.php';</script>
</body>
</html>