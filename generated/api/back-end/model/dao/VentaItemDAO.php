<?php
class VentaItemDAO
{
    private static $table = 'venta_items';
    private static $pk = 'veit_id';

    public static function getSelectedFields($alias = NULL, $prefix = '')
    {
        $alias = $alias ? $alias . '.' : '';

        return [
            $alias . 'veit_id' => $prefix . 'id',
            $alias . 'veit_cantidad' => $prefix . 'cantidad',
            $alias . 'veit_total' => $prefix . 'total',
            $alias . 'veit_prod_id' => $prefix . 'producto_id',
            $alias . 'veit_vent_id' => $prefix . 'venta_id',
        ];
    }

    private static function getFieldsToInsert(VentaItem $ventaItem)
    {
        $fields = 
        [
            'veit_cantidad' => $ventaItem->getCantidad(),
            'veit_total' => $ventaItem->getTotal(),
            'veit_prod_id' => $ventaItem->getProducto()->getId(), 
            'veit_vent_id' => $ventaItem->getVenta()->getId(), 
        ];

        return $fields;
    }

    private function processRow(&$row, $key, $params = [])
    {
        $row->id = (int) $row->id;
        
        
        $row->total = (int) $row->total;
        

        $cast = isset($params['cast']) ? $params['cast'] : false;
        $set_sub_items = isset($params['set_sub_items']) ? $params['set_sub_items'] : false;

        if($set_sub_items)
        {
            
            $productoDAO = new ProductoDAO();
            $row->producto = $productoDAO->selectById($row->producto_id, false);
            
            $ventaDAO = new VentaDAO();
            $row->venta = $ventaDAO->selectById($row->venta_id, false);
            

            

            unset($row->producto_id);
            unset($row->venta_id);
        }

        if($cast) { $row = VentaItemHelper::castToVentaItem($row, $set_sub_items, $row->id); }
    }

    public function selectAll($cast = true, $set_sub_items = true)
    {
        $results = Repository::getDB()->select(self::$table, self::getSelectedFields(), '', [], 'ORDER BY ' . self::$pk . ' DESC');
        array_walk($results, [$this, 'processRow'], ['cast' => $cast, 'set_sub_items' => $set_sub_items]);
        return ['data' => $results, 'total' => sizeof($results)];
    }

    public function selectById($id, $cast = true, $set_sub_items = true)
    {
        $result = Repository::getDB()->selectOne(self::$table, self::getSelectedFields(), 'veit_id = :id', ['id' => $id]);
        if($result) { $this->processRow($result, 0, ['cast' => $cast, 'set_sub_items' => $set_sub_items]); }
        return $result;
    }

    public function insert(VentaItem $ventaItem)
    {
        $db = Repository::getDB();
        $db->insert(self::$table, self::getFieldsToInsert($ventaItem));
        $ventaItem->setId($db->getLastInsertId());
        return true;
    }

    public function update(VentaItem $ventaItem)
    {
        return Repository::getDB()->update(self::$table, self::getFieldsToInsert($ventaItem), 'veit_id = :id', ['id' => $ventaItem->getId()]);
    }

    public function delete($id) { return Repository::getDB()->delete(self::$table, 'veit_id = :id', ['id' => $id]); }
}
