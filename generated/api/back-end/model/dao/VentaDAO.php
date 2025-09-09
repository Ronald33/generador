<?php
class VentaDAO
{
    private static $table = 'ventas';
    private static $pk = 'vent_id';

    public static function getSelectedFields($alias = NULL, $prefix = '')
    {
        $alias = $alias ? $alias . '.' : '';

        return [
            $alias . 'vent_id' => $prefix . 'id',
            'UNIX_TIMESTAMP(' . $alias . 'vent_fecha_guardado)' => $prefix . 'fechaGuardado',
            $alias . 'vent_anulado' => $prefix . 'anulado',
            $alias . 'vent_editable' => $prefix . 'editable',
            $alias . 'vent_vendedor_id' => $prefix . 'vendedor_id',
            $alias . 'vent_term_id' => $prefix . 'terminal_id',
        ];
    }

    private static function getFieldsToInsert(Venta $venta)
    {
        $fields = 
        [
            'vent_fecha_guardado' => Helper::getDateTimeFromTimestamp($venta->getFechaGuardado()), 
            'vent_anulado' => $venta->getAnulado(),
            'vent_editable' => $venta->getEditable(),
            'vent_vendedor_id' => $venta->getVendedor()->getId(), 
            'vent_term_id' => $venta->getTerminal()->getId(), 
        ];

        return $fields;
    }

    private function processRow(&$row, $key, $params = [])
    {
        $row->id = (int) $row->id;
        
        
        
        $row->anulado = (bool) $row->anulado;
        
        $row->editable = (bool) $row->editable;

        $cast = isset($params['cast']) ? $params['cast'] : false;
        $set_sub_items = isset($params['set_sub_items']) ? $params['set_sub_items'] : false;

        if($set_sub_items)
        {
            
            $vendedorDAO = new UsuarioDAO();
            $row->vendedor = $vendedorDAO->selectById($row->vendedor_id, false);
            
            $terminalDAO = new TerminalDAO();
            $row->terminal = $terminalDAO->selectById($row->terminal_id, false);
            

            

            unset($row->vendedor_id);
            unset($row->terminal_id);
        }

        if($cast) { $row = VentaHelper::castToVenta($row, $set_sub_items, $row->id); }
    }

    public function selectAll($cast = true, $set_sub_items = true)
    {
        $results = Repository::getDB()->select(self::$table, self::getSelectedFields(), '', [], 'ORDER BY ' . self::$pk . ' DESC');
        array_walk($results, [$this, 'processRow'], ['cast' => $cast, 'set_sub_items' => $set_sub_items]);
        return ['data' => $results, 'total' => sizeof($results)];
    }

    public function selectById($id, $cast = true, $set_sub_items = true)
    {
        $result = Repository::getDB()->selectOne(self::$table, self::getSelectedFields(), 'vent_id = :id', ['id' => $id]);
        if($result) { $this->processRow($result, 0, ['cast' => $cast, 'set_sub_items' => $set_sub_items]); }
        return $result;
    }

    public function insert(Venta $venta)
    {
        $db = Repository::getDB();
        $db->insert(self::$table, self::getFieldsToInsert($venta));
        $venta->setId($db->getLastInsertId());
        return true;
    }

    public function update(Venta $venta)
    {
        return Repository::getDB()->update(self::$table, self::getFieldsToInsert($venta), 'vent_id = :id', ['id' => $venta->getId()]);
    }

    public function delete($id) { return Repository::getDB()->delete(self::$table, 'vent_id = :id', ['id' => $id]); }
}
