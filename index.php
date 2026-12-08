<?php
require_once __DIR__ . '/helpers.php';
redirect(is_logged_in() ? 'dashboard.php' : 'login.php');
