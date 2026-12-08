<?php
require __DIR__ . '/auth.php';
unset($_SESSION['user_id']);
session_regenerate_id(true);
header('Location: index.html');
