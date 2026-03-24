app.config(['$routeProvider', '$locationProvider', function ($routeProvider, $locationProvider) {
    $locationProvider.hashPrefix('');

    $routeProvider
        .when('/empleados', {
            templateUrl: 'views/empleados/listado.html',
            controller: 'EmpleadoListController'
        })
        .when('/empleados/nuevo', {
            templateUrl: 'views/empleados/formulario.html',
            controller: 'EmpleadoFormController'
        })
        .when('/empleados/editar/:id', {
            templateUrl: 'views/empleados/formulario.html',
            controller: 'EmpleadoFormController'
        })
        .when('/reporte', {
            templateUrl: 'views/empleados/reporte.html',
            controller: 'ReporteController'
        })
        .otherwise({
            redirectTo: '/empleados'
        });
}]);