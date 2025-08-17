<?php
require_once 'vendor/autoload.php';
require_once 'Helper.php';

// echo '<pre>'; print_r(Helper::getTableInfo()); echo '</pre>'; die();

$mustache = new Mustache\Engine();
echo $mustache->render(file_get_contents('form.mustache'), ['tables' => Helper::getTableInfo()]);