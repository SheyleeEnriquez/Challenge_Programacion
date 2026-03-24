app.directive('fileModel', ['$parse', function ($parse) {
    return {
        restrict: 'A',
        link: function (scope, element, attrs) {
            var model = $parse(attrs.fileModel);
            var modelSetter = model.assign;
            var onFileChange = attrs.onFileChange ? $parse(attrs.onFileChange) : null;

            element.bind('change', function () {
                scope.$apply(function () {
                    var file = element[0].files[0] || null;
                    modelSetter(scope, file);

                    if (onFileChange) {
                        onFileChange(scope, { $file: file });
                    }
                });
            });
        }
    };
}]);