<?php
ini_set('session.save_handler', 'redis');
ini_set('session.save_path', 'tcp://redis:6379');
session_start();
$_SESSION = [];
session_destroy();
// Xóa session_id phía client (localStorage)
echo "<script>
    localStorage.removeItem('session_id');
    window.location.href = 'login.php';
</script>";

?>