<?php
abstract class VentaItemHelper
{
    public static function castToVentaItem($object, $set_sub_items = true, $id = NULL)
    {
        $ventaItem = Helper::cast('VentaItem', $object);

        if($id === NULL)
        {
            // Set values by default
        }
        else
        {

        }

        if($set_sub_items)
        {
            $ventaItem->setProducto(ProductoHelper::castToProducto($object->producto, true, isset($object->producto->id) ? $object->producto->id : NULL));
            $ventaItem->setVenta(VentaHelper::castToVenta($object->venta, true, isset($object->venta->id) ? $object->venta->id : NULL));

            if($id === NULL)
            {
                // Set values by default
            }
            else
            {

            }
        }

        return $ventaItem;
    }

    public static function fillValidator($validator, $data, $id = NULL)
    {
        $validator->addInputFromObject('Cantidad', $data, 'cantidad');
        $validator->addInputFromObject('Total', $data, 'total')->addRule('isPositive');

        $productoId = (isset($data->producto) && isset($data->producto->id)) ? $data->producto->id : NULL;
        $validator->addInput('Producto', $productoId)->addRule(['rowExists', 'Ingrese un producto válido'], 'productos', 'prod_id');
        $ventaId = (isset($data->venta) && isset($data->venta->id)) ? $data->venta->id : NULL;
        $validator->addInput('Venta', $ventaId)->addRule(['rowExists', 'Ingrese un venta válido'], 'ventas', 'vent_id');

        if($id != NULL) // For edit cases
        {

        }
    }
}