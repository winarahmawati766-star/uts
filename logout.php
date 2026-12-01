<?php

require_once 'config/koneksi.php';
require_once 'classes/Authentication.php';

$auth = new Authentication($conn);

$auth->logout();

header("Location: index.php");
exit;

?>