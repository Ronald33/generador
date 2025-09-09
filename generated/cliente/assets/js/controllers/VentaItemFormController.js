(function(){
    "use strict";

    angular.module('app').controller('VentaItemFormController', ventaItemFormController);

    ventaItemFormController.$inject = ['$uibModalInstance', 'ResVentaItem', 'Helper', 'ventaItem'];
    function ventaItemFormController($uibModalInstance, ResVentaItem, Helper, ventaItem)
    {
        var vm = this;

        vm.cerrar = cerrar;
        vm.guardar = guardar;

        _init();

        function _init()
        {
            if(ventaItem)
            {
                vm.action = 'Editar';
                ResVentaItem.get({id: ventaItem.id}, function(response){
                    vm.ventaItem = response;
                });
            }
            else
            {
                vm.action = 'Agregar';
                vm.ventaItem = {};
            }
        }

        function cerrar() { $uibModalInstance.dismiss('cancel'); }

        function guardar()
        {
            var item = angular.copy(vm.ventaItem);
            
            
            Helper.guardar_modal(ResVentaItem, item, 'El ventaItem fue guardado correctamente', 'El ventaItem no pudo ser guardado', vm, $uibModalInstance);
        }
    }
})();