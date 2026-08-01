<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
logout();
flash('info', 'You have been signed out.');
redirect('/index.php');