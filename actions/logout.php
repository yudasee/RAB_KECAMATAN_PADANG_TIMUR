<?php

require_once __DIR__ . '/../includes/bootstrap.php';

logout_user();
flash('success', 'Anda telah logout.');
redirect('pages/login.php');
