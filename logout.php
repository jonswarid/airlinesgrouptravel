<?php require __DIR__.'/../includes/auth.php';admin();if($_SERVER['REQUEST_METHOD']!=='POST')fail('POST required');check();$_SESSION=[];session_destroy();redirect('admin/login.php');
