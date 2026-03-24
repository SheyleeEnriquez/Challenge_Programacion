angular.module('employeeApp')
    .controller('NavbarController', function ($scope) {
        $scope.menuOpen = false;

        $scope.toggleMenu = function () {
            $scope.menuOpen = !$scope.menuOpen;
        };
    });