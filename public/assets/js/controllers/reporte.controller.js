app.controller('ReporteController', [
    '$scope',
    '$location',
    'EmpleadoService',
    function ($scope, $location, EmpleadoService) {
        $scope.alert = {
            type: 'success',
            message: ''
        };

        $scope.loading = false;
        $scope.empleados = [];
        $scope.quickSearch = '';
        $scope.sortColumn = 'codigo_empleado';
        $scope.sortReverse = false;
        $scope.today = new Date();

        $scope.loadReport = function () {
            $scope.loading = true;

            EmpleadoService.getAll({ name: '', code: '' })
                .then(function (response) {
                    $scope.empleados = response.data.data || [];
                })
                .catch(function (error) {
                    $scope.alert.type = 'danger';
                    $scope.alert.message = error.data && error.data.message
                        ? error.data.message
                        : 'No fue posible cargar el reporte.';
                })
                .finally(function () {
                    $scope.loading = false;
                });
        };

        $scope.setSort = function (column) {
            if ($scope.sortColumn === column) {
                $scope.sortReverse = !$scope.sortReverse;
                return;
            }

            $scope.sortColumn = column;
            $scope.sortReverse = false;
        };

        $scope.goBack = function () {
            $location.path('/empleados');
        };

        $scope.loadReport();
        
    }
]);