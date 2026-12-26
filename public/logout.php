<?php
require dirname(__DIR__) . '/src/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    sign_out();
    flash('You have signed out.');
}
redirect('/index.php');
