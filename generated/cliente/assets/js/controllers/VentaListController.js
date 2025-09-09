(function(){
    "use strict";
    angular.module('app').controller('VentaListController', ventaListaController);

    ventaListaController.$inject = ['ResVenta', '$uibModal', 'Helper'];
    function ventaListaController(ResVenta, $uibModal, Helper)
    {
        var vm = this;
        
        vm.abrir_form = abrir_form;
        vm.requestDataTable = requestDataTable;
        vm.eliminar = eliminar;

        _init();

        function _init()
        {
            requestDataTable();
        }

        function abrir_form(venta)
        {
            var modalInstance = $uibModal.open({
                templateUrl: 'partials/venta/form.html', 
                controller: 'VentaFormController', 
                controllerAs: 'vm', 
                bindToController: true, 
                size: 'lg', 
                resolve: { venta: function() { return venta || null; } }
            });

            modalInstance.result.then(function(response){
                if(venta) { Helper.updateObject(venta, response); }
                else { vm.ventas.push(response); }
            }, angular.noop);
        }

        function requestDataTable()
        {
            ResVenta.query().$promise.then(function(response){
                vm.ventas = response.data;
                vm.displayCollection = [].concat(vm.ventas);
            });
        }

        function eliminar(venta)
        {
            Helper.eliminar(ResVenta, venta, vm.ventas, 'Se eliminará el venta: <b>' + venta.nombre + '</b>, ¿Desea continuar?', 'La venta fue eliminada correctamente');
        }
    }
})();