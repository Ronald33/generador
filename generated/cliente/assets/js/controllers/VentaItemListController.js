(function(){
    "use strict";
    angular.module('app').controller('VentaItemListController', ventaItemListaController);

    ventaItemListaController.$inject = ['ResVentaItem', '$uibModal', 'Helper'];
    function ventaItemListaController(ResVentaItem, $uibModal, Helper)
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

        function abrir_form(ventaItem)
        {
            var modalInstance = $uibModal.open({
                templateUrl: 'partials/ventaItem/form.html', 
                controller: 'VentaItemFormController', 
                controllerAs: 'vm', 
                bindToController: true, 
                size: 'lg', 
                resolve: { ventaItem: function() { return ventaItem || null; } }
            });

            modalInstance.result.then(function(response){
                if(ventaItem) { Helper.updateObject(ventaItem, response); }
                else { vm.ventaItems.push(response); }
            }, angular.noop);
        }

        function requestDataTable()
        {
            ResVentaItem.query().$promise.then(function(response){
                vm.ventaItems = response.data;
                vm.displayCollection = [].concat(vm.ventaItems);
            });
        }

        function eliminar(ventaItem)
        {
            Helper.eliminar(ResVentaItem, ventaItem, vm.ventaItems, 'Se eliminará el ventaItem: <b>' + ventaItem.nombre + '</b>, ¿Desea continuar?', 'La ventaItem fue eliminada correctamente');
        }
    }
})();