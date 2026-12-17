<?php
session_start();
unset($_SESSION['admin_id'], $_SESSION['admin_nome']);
header("Location: entrar.php");
exit;