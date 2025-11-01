<?php
require_once __DIR__ . DIRECTORY_SEPARATOR . 'vendor/autoload.php';
require_once __DIR__ . DIRECTORY_SEPARATOR . 'Helper.php';

$files = parse_ini_file(__DIR__ . DIRECTORY_SEPARATOR . 'files.ini', true);
$tables = Helper::processData($_POST['data']);

// echo '<pre>'; print_r($tables); echo '</pre>'; die();

foreach($tables as $data)
{
    foreach($files as $key => $value)
    {
        if($key == 'daos.mustache' && $data['@isComposite'] == 1) { continue; }
        if($key == 'dao.mustache' && $data['@isComposite'] == 0) { continue; }
        $mustache = new Mustache\Engine();
        $path = str_replace('{{name}}', $data['@objectName'], $value['path']);
        $name = str_replace('{{name}}', $data['@className'], $value['name']);
        if(!is_dir($path)) { mkdir($path, 0777, true); }
        $file = $path . DIRECTORY_SEPARATOR . $name;
        $template = __DIR__ . DIRECTORY_SEPARATOR . 'templates' . DIRECTORY_SEPARATOR . $key;
        assert(file_exists($template));
        file_put_contents($file, $mustache->render(file_get_contents($template), $data));
    }
}

echo 'Todo bien';