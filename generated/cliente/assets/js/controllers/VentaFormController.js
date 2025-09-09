(function(){
    "use strict";

    angular.module('app').controller('VentaFormController', ventaFormController);

    ventaFormController.$inject = ['$uibModalInstance', 'ResVenta', 'Helper', 'venta'];
    function ventaFormController($uibModalInstance, ResVenta, Helper, venta)
    {
        var vm = this;

        vm.cerrar = cerrar;
        vm.guardar = guardar;

        _init();

        function _init()
        {
            if(venta)
            {
                vm.action = 'Editar';
                ResVenta.get({id: venta.id}, function(response){
                    vm.venta = response;
                });
            }
            else
            {
                vm.action = 'Agregar';
                vm.venta = {};
            }
        }

        function cerrar() { $uibModalInstance.dismiss('cancel'); }

        function guardar()
        {
            var item = angular.copy(vm.venta);
            item.fecha = vm.venta.fechaGuardado.unix();
            
            
            Helper.guardar_modal(ResVenta, item, 'El venta fue guardado correctamente', 'El venta no pudo ser guardado', vm, $uibModalInstance);
        }
    }
})();