app.service('ProvinciaService', ['$http', function ($http) {
    var baseUrl = '/api';

    this.getAll = function () {
        return $http.get(baseUrl + '/provincias');
    };
}]);