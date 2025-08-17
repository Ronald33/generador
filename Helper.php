<?php
abstract class Helper
{
    private static $connection = NULL;

    public static function getConnection($path_config = __DIR__ . DIRECTORY_SEPARATOR . 'config.ini')
    {
        if (self::$connection == NULL)
        {
            try
            {
                $config = parse_ini_file($path_config);
                if ($config === false) { throw new Exception("No se pudo leer el archivo de configuración: $path_config"); }
                $dsn = 'mysql:host=' . $config['host'] . ';dbname=' . $config['database'];
                self::$connection = new PDO($dsn, $config['user'], $config['password']);
                self::$connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            }
            catch (Exception $e) { throw new Exception("Error de conexión: " . $e->getMessage()); }
        }
        return self::$connection;
    }

    public static function getTables()
    {
        $stmt = self::getConnection()->query('SHOW TABLES');
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function getPrimaryKey($tableName)
    {
        $pdo = self::getConnection();
        $stmt = $pdo->query('SHOW KEYS FROM ' . $tableName . ' WHERE Key_name = "PRIMARY"');
        return $stmt->fetch(PDO::FETCH_ASSOC)['Column_name'] ?? '';
    }

    public static function getUniqueColumns($tableName)
    {
        $pdo = self::getConnection();
        $stmt = $pdo->query("SHOW INDEX FROM $tableName WHERE Non_unique = 0");
        $unique = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $index) {
            $unique[] = $index['Column_name'];
        }
        return array_unique($unique);
    }

    public static function getColumns($tableName)
    {
        $pdo = self::getConnection();
        $stmt = $pdo->query('SHOW COLUMNS FROM ' . $tableName);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getForeignKeys($tableName)
    {
        $pdo = self::getConnection();
        $stmt = $pdo->query('   SELECT  COLUMN_NAME, REFERENCED_TABLE_NAME 
                                FROM    INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
                                WHERE   TABLE_NAME = "' . $tableName . '" 
                                AND     CONSTRAINT_NAME != "PRIMARY" 
                                AND     REFERENCED_TABLE_NAME IS NOT NULL');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getTablePrefix($tableName)
    {
        $parts = explode('_', $tableName);
        if (count($parts) > 1) {
            return substr($parts[0], 0, 2) . substr($parts[1], 0, 2) . '_';
        }
        return substr($tableName, 0, 4) . '_';
    }

    private static function singularize(string $word): string
    {
        if (substr($word, -2) === 'es') {
            return substr($word, 0, -2);
        }
        return rtrim($word, 's');
    }

    public static function getPlural(String $string): string
    {
        $words = explode('_', $string);
        return lcfirst(implode('', array_map('ucfirst', $words)));
    }

    public static function toSingularPascalCase(string $string): string
    {
        $words = array_map([self::class, 'singularize'], explode('_', $string));
        return implode('', array_map('ucfirst', $words));
    }
    
    public static function toSingularCamelCase(string $string): string
    {
        return lcfirst(self::toSingularPascalCase($string));
    }

    public static function toCamelCase(string $string): string
    {
        $words = explode('_', $string);
        return lcfirst(implode('', array_map('ucfirst', $words)));
    }

    public static function getTableInfo()
    {
        $tables = [];
        
        foreach(self::getTables() as $tableName)
        {
            $className = self::toSingularPascalCase($tableName);
            $objectName = self::toSingularCamelCase($tableName);
            $primaryKey = self::getPrimaryKey($tableName);
            $columns = self::getColumns($tableName);
            $uniqueColumns = self::getUniqueColumns($tableName);
            $foreignKeys = self::getForeignKeys($tableName);
            $prefix = self::getTablePrefix($tableName);
            
            $fields = ['primaryKey' => [], 'primitives' => [], 'objects' => []];
            
            foreach($columns as $column)
            {
                $rawName = $column['Field'];
                $type = preg_replace('/\(.+\)/', '', $column['Type']);
                $typeParameter = preg_match('/\((.+)\)/', $column['Type'], $matches) ? $matches[1] : '';
                $allowNull = $column['Null'] === 'YES';
                $propertyName = preg_replace("/^$prefix/", '', $rawName);
                $propertyName = self::toCamelCase($propertyName);
                
                $fieldInfo = [
                    'rawName' => $rawName,
                    'propertyName' => $propertyName,
                    'type' => $type,
                    'typeParameter' => $typeParameter, 
                    'is_int' => $type === 'int',
                    'is_char' => in_array($type, ['char', 'varchar']),
                    'is_text' => $type === 'text',
                    'is_enum' => $type === 'enum',
                    'is_date' => in_array($type, ['date', 'datetime']),
                    'is_tinyint' => $type === 'tinyint',
                    'is_unique' => in_array($rawName, $uniqueColumns)
                ];
                
                if ($rawName === $primaryKey) { $fields['primaryKey'] = $fieldInfo; }
                else
                {
                    $fieldInfo['allowNull'] = $allowNull;
                    $isForeignKey = false;

                    foreach($foreignKeys as $fk)
                    {
                        if($fk['COLUMN_NAME'] === $rawName)
                        {
                            $relatedTable = $fk['REFERENCED_TABLE_NAME'];
                            $relatedClass = self::toSingularPascalCase($relatedTable);
                            $relatedObject = self::toSingularCamelCase($relatedTable);
                            
                            $fields['objects'][] = [
                                'index' => count($fields['objects']),
                                'rawName' => $rawName,
                                'className' => $relatedClass,
                                'objectName' => $relatedObject,
                                'tableName' => $relatedTable,
                                'primaryKey' => self::getPrimaryKey($relatedTable), 
                                'type' => $type,
                                'typeParameter' => $typeParameter,
                                'allowNull' => $allowNull
                            ];
                            $isForeignKey = true;
                            break;
                        }
                    }
                    
                    if(!$isForeignKey) { $fieldInfo['index'] = count($fields['primitives']); $fields['primitives'][] = $fieldInfo; }
                }
            }
            
            $tables[] = [
                '@index' => count($tables),
                '@ID' => $tableName, 
                '@className' => $className,
                '@prefix' => $prefix,
                '@objectName' => $objectName,
                '@plural' => self::getPlural($tableName),
                '@tableName' => $tableName,
                '@primaryKey' => $primaryKey,
                '@isComposite' => !empty($fields['objects']),
                '@fields' => $fields, 
            ];
        }

        foreach($tables as &$table)
        {
            if(isset($table['@fields']['objects']) && is_array($table['@fields']['objects']) && sizeof($table['@fields']['objects']) > 0)
            {
                $objects = &$table['@fields']['objects'];

                foreach($objects as &$object) { $object['isComposite'] = self::getIsComposite($tables, $object['tableName']); }
            }
        }
        
        return $tables;
    }

    private static function getIsComposite($tables, $tableName)
    {
        foreach($tables as &$table)
        {
            if($table['@tableName'] == $tableName) { return $table['@isComposite']; }
        }
    }

    public static function processData($data)
    {
        $data = unserialize(serialize($data));

        $data = array_values(array_filter($data, function($d) { return !empty($d['@include']); }));

        foreach($data as &$d)
        {
            $d['@ObjectName'] = ucfirst($d['@objectName']);
            $d['@Plural'] = ucfirst($d['@plural']);
            if(isset($d['@fields']['primaryKey'])) { $d['@fields']['primaryKey']['PropertyName'] = ucfirst($d['@fields']['primaryKey']['propertyName']); }
            if(isset($d['@fields']['primitives']))
            {
                $primitives = &$d['@fields']['primitives'];
                foreach($primitives as &$primitive) { $primitive['PropertyName'] = ucfirst($primitive['propertyName']); }
            }
            if(isset($d['@fields']['objects']))
            {
                $objects = &$d['@fields']['objects'];
                foreach($objects as &$object) { $object['ObjectName'] = ucfirst($object['objectName']); }
            }
        }

        return $data;
    }
}