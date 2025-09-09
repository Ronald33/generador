<?php
abstract class VentaHelper
{
    public static function castToVenta($object, $set_sub_items = true, $id = NULL)
    {
        $venta = Helper::cast('Venta', $object);

        if($id === NULL)
        {
            // Set values by default
        }
        else
        {

        }

        if($set_sub_items)
        {
            $venta->setVendedor(VendedorHelper::castToVendedor($object->vendedor, true, isset($object->vendedor->id) ? $object->vendedor->id : NULL));
            $venta->setTerminal(TerminalHelper::castToTerminal($object->terminal, isset($object->terminal->id) ? $object->terminal->id : NULL));

            if($id === NULL)
            {
                // Set values by default
            }
            else
            {

            }
        }

        return $venta;
    }

    public static function fillValidator($validator, $data, $id = NULL)
    {
        $validator->addInputFromObject('FechaGuardado', $data, 'fechaGuardado')->addRule('isPositiveOrZero');
        $validator->addInputFromObject('Anulado', $data, 'anulado');
        $validator->addInputFromObject('Editable', $data, 'editable');

        $vendedorId = (isset($data->vendedor) && isset($data->vendedor->id)) ? $data->vendedor->id : NULL;
        $validator->addInput('Vendedor', $vendedorId)->addRule(['rowExists', 'Ingrese un vendedor válido'], 'usuarios', 'usua_id');
        $terminalId = (isset($data->terminal) && isset($data->terminal->id)) ? $data->terminal->id : NULL;
        $validator->addInput('Terminal', $terminalId)->addRule(['rowExists', 'Ingrese un terminal válido'], 'terminales', 'term_id');

        if($id != NULL) // For edit cases
        {

        }
    }
}