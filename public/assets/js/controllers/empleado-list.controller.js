app.controller('EmpleadoListController', [
    '$scope',
    '$location',
    'EmpleadoService',
    function ($scope, $location, EmpleadoService) {
        $scope.alert = {
            type: 'success',
            message: ''
        };

        $scope.filters = {
            name: '',
            code: ''
        };

        $scope.empleados = [];
        $scope.loading = false;
        $scope.sortColumn = 'codigo_empleado';
        $scope.sortReverse = false;

        $scope.loadEmployees = function () {
            $scope.loading = true;

            // Limpia alert antes de cada búsqueda
            $scope.alert.type = 'success';
            $scope.alert.message = '';

            EmpleadoService.getAll($scope.filters)
                .then(function (response) {
                    $scope.empleados = response.data.data || [];

                    // Si carga bien, asegúrese de no dejar errores viejos visibles
                    $scope.alert.message = '';
                })
                .catch(function (error) {
                    $scope.empleados = [];

                    $scope.alert.type = 'danger';
                    $scope.alert.message = error.data && error.data.message
                        ? error.data.message
                        : 'No fue posible obtener los empleados';
                })
                .finally(function () {
                    $scope.loading = false;
                });
        };

        $scope.search = function () {
            $scope.loadEmployees();
        };

        $scope.clearSearch = function () {
            $scope.filters.name = '';
            $scope.filters.code = '';
            $scope.loadEmployees();
        };

        $scope.setSort = function (column) {
            if ($scope.sortColumn === column) {
                $scope.sortReverse = !$scope.sortReverse;
                return;
            }

            $scope.sortColumn = column;
            $scope.sortReverse = false;
        };

        $scope.goToCreate = function () {
            $location.path('/empleados/nuevo');
        };

        $scope.goToEdit = function (id) {
            $location.path('/empleados/editar/' + id);
        };

        $scope.confirmSalir = function () {
            var confirmed = confirm('¿Desea salir del módulo de empleados?');

            if (!confirmed) {
                return;
            }

            $location.path('/empleados');
        };

        $scope.remove = function (empleado) {
            var confirmed = confirm(
                '¿Está seguro de eliminar lógicamente a ' +
                empleado.nombre_completo +
                '?'
            );

            if (!confirmed) {
                return;
            }

            EmpleadoService.remove(empleado.id_empleado)
                .then(function (response) {
                    $scope.alert.type = 'success';
                    $scope.alert.message = response.data.message || 'Empleado eliminado correctamente.';
                    $scope.loadEmployees();
                })
                .catch(function (error) {
                    $scope.alert.type = 'danger';
                    $scope.alert.message = error.data && error.data.message
                        ? error.data.message
                        : 'No fue posible eliminar el empleado.';
                });
        };

        $scope.changeApproval = function (empleado, status) {
            var observation = prompt(
                'Ingrese una observación para ' + status + ':',
                ''
            );

            if (observation === null) {
                return;
            }

            EmpleadoService.updateApproval({
                id_empleado: empleado.id_empleado,
                estado_aprobacion: status,
                observacion_aprobacion: observation
            })
                .then(function (response) {
                    $scope.alert.type = 'success';
                    $scope.alert.message = response.data.message || 'Estado actualizado correctamente.';
                    $scope.loadEmployees();
                })
                .catch(function (error) {
                    $scope.alert.type = 'danger';
                    $scope.alert.message = error.data && error.data.message
                        ? error.data.message
                        : 'No fue posible actualizar el estado de aprobación.';
                });
        };

        $scope.loadEmployees();
        
    }
]);