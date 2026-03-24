app.service('EmpleadoService', ['$http', function ($http) {
    var baseUrl = '/api';

    this.getAll = function (filters) {
        return $http.get(baseUrl + '/empleados', {
            params: {
                name: filters && filters.name ? filters.name : '',
                code: filters && filters.code ? filters.code : ''
            }
        });
    };

    this.getById = function (id) {
        return $http.get(baseUrl + '/empleado', {
            params: {
                id: id
            }
        });
    };

    this.create = function (payload) {
        return $http.post(baseUrl + '/empleados', payload);
    };

    this.update = function (payload) {
        return $http.put(baseUrl + '/empleados', payload);
    };

    this.remove = function (id) {
        return $http.delete(baseUrl + '/empleados', {
            params: {
                id: id
            }
        });
    };

    this.updateApproval = function (payload) {
        return $http.post(baseUrl + '/empleados/aprobacion', payload);
    };

    this.uploadPhoto = function (file) {
        var formData = new FormData();
        formData.append('photo', file);

        return $http.post(baseUrl + '/upload-image', formData, {
            transformRequest: angular.identity,
            headers: {
                'Content-Type': undefined
            }
        });
    };
}]);