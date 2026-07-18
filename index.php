<?php

require_once __DIR__ . '/includes/bootstrap.php';

if (auth_user()) {
    redirect('pages/dashboard.php');
}

redirect('pages/login.php');
