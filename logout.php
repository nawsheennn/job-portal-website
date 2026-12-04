<?php
session_start();
session_unset();
session_destroy();
header("Location: jobers-login.php");
exit();
