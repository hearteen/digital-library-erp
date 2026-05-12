<?php
session_start();
session_unset();
session_destroy();
// Redirect back to index with a smooth transition
header("Location: index.php?logout=success");
exit();
?>