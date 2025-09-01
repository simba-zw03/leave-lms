<?php // auth/logout.php
require_once __DIR__.'/../config.php';
session_destroy();
header('Location: ' . base_url('auth/login.php'));
exit;