app.controller('EmpleadoFormController', [
    '$scope',
    '$routeParams',
    '$location',
    'EmpleadoService',
    'ProvinciaService',
    function ($scope, $routeParams, $location, EmpleadoService, ProvinciaService) {
        function pad(value) {
            return value < 10 ? '0' + value : value;
        }

        function formatDateToApi(value) {
            if (!value) {
                return '';
            }

            if (angular.isDate(value)) {
                return value.getFullYear() + '-' +
                    pad(value.getMonth() + 1) + '-' +
                    pad(value.getDate());
            }

            if (typeof value === 'string') {
                return value.substring(0, 10);
            }

            return '';
        }

        function toDateObject(value) {
            if (!value) {
                return null;
            }

            if (angular.isDate(value)) {
                return value;
            }

            if (typeof value === 'string') {
                var safeValue = value.substring(0, 10);
                var parts = safeValue.split('-');

                if (parts.length === 3) {
                    return new Date(
                        Number(parts[0]),
                        Number(parts[1]) - 1,
                        Number(parts[2])
                    );
                }
            }

            return null;
        }

        function maxBirthDateForAdult() {
            var today = new Date();
            var maxDate = new Date(
                today.getFullYear() - 18,
                today.getMonth(),
                today.getDate()
            );

            return formatDateToApi(maxDate);
        }

        $scope.alert = {
            type: 'success',
            message: ''
        };

        $scope.errors = {};
        $scope.loading = false;
        $scope.saving = false;
        $scope.activeTab = 'personal';

        $scope.isEdit = !!$routeParams.id;
        $scope.pageTitle = $scope.isEdit ? 'Editar empleado' : 'Nuevo empleado';

        $scope.provincias = [];
        $scope.maxBirthDate = maxBirthDateForAdult();
        $scope.maxIngresoDate = formatDateToApi(new Date());
        $scope.minIngresoDate = '';

        $scope.fotoFile = null;
        $scope.fotoPreview = '';

        $scope.formData = {
            id_empleado: null,
            nombres: '',
            apellidos: '',
            cedula: '',
            email: '',
            telefono: '',
            id_provincia: null,
            fecha_nacimiento: null,
            direccion: '',
            observaciones: '',
            foto: '',
            fecha_ingreso: null,
            cargo: '',
            departamento: '',
            id_provincia_laboral: null,
            sueldo: '',
            jornada_parcial: '0',
            observaciones_laborales: '',
            estado_laboral: 1
        };

        $scope.setTab = function (tab) {
            $scope.activeTab = tab;
        };

        $scope.goBack = function () {
            $location.path('/empleados');
        };

        $scope.triggerFotoInput = function () {
            var input = document.getElementById('fotoInput');
            if (input) {
                input.click();
            }
        };

        $scope.onFotoChange = function (file) {
            if (file) {
                $scope.fotoFile = file;
            }

            if (!$scope.fotoFile) {
                $scope.fotoPreview = '';
                return;
            }

            var allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
            if (allowedTypes.indexOf($scope.fotoFile.type) === -1) {
                $scope.alert.type = 'danger';
                $scope.alert.message = 'La fotografía debe ser JPG o PNG.';
                $scope.fotoFile = null;
                $scope.fotoPreview = '';
                return;
            }

            var maxSize = 2 * 1024 * 1024;
            if ($scope.fotoFile.size > maxSize) {
                $scope.alert.type = 'danger';
                $scope.alert.message = 'La fotografía no puede superar 2 MB.';
                $scope.fotoFile = null;
                $scope.fotoPreview = '';
                return;
            }

            var reader = new FileReader();
            reader.onload = function (event) {
                $scope.$apply(function () {
                    $scope.fotoPreview = event.target.result;
                });
            };
            reader.readAsDataURL($scope.fotoFile);
        };
        $scope.hasInputError = function (form, fieldName) {
            if ($scope.errors[fieldName]) {
                return true;
            }

            if (!form || !form[fieldName]) {
                return false;
            }

            return (form.$submitted || form[fieldName].$touched) && form[fieldName].$invalid;
        };

        $scope.getFieldMessage = function (form, fieldName, label) {
            if ($scope.errors[fieldName]) {
                return $scope.errors[fieldName];
            }

            if (!form || !form[fieldName]) {
                return '';
            }

            var field = form[fieldName];

            if (!(form.$submitted || field.$touched)) {
                return '';
            }

            if (field.$error.required) {
                return 'El campo "' + label + '" es obligatorio.';
            }

            if (field.$error.email) {
                return 'Ingrese un correo electrónico válido.';
            }

            if (field.$error.pattern) {
                if (fieldName === 'cedula') {
                    return 'La cédula debe tener exactamente 10 dígitos numéricos.';
                }

                if (fieldName === 'telefono') {
                    return 'El teléfono debe contener solo números.';
                }
            }

            if (field.$error.date) {
                return 'Ingrese una fecha válida.';
            }

            if (field.$error.min) {
                if (fieldName === 'fecha_ingreso') {
                    return 'La fecha de ingreso no puede ser anterior a la fecha de nacimiento.';
                }

                if (fieldName === 'sueldo') {
                    return 'El sueldo no puede ser menor a 0.';
                }
            }

            if (field.$error.max) {
                if (fieldName === 'fecha_nacimiento') {
                    return 'El empleado debe tener al menos 18 años.';
                }

                return 'La fecha no puede ser mayor a la fecha actual.';
            }

            return '';
        };

        $scope.focusTabWithErrors = function (form) {
            var personalFields = [
                'nombres',
                'apellidos',
                'cedula',
                'email',
                'telefono',
                'id_provincia',
                'fecha_nacimiento'
            ];

            var laboralFields = [
                'fecha_ingreso',
                'cargo',
                'departamento',
                'id_provincia_laboral',
                'sueldo'
            ];

            var personalHasErrors = personalFields.some(function (fieldName) {
                return form[fieldName] && form[fieldName].$invalid;
            }) || !!(
                $scope.errors.nombres ||
                $scope.errors.apellidos ||
                $scope.errors.cedula ||
                $scope.errors.email ||
                $scope.errors.telefono ||
                $scope.errors.id_provincia ||
                $scope.errors.fecha_nacimiento
            );

            var laboralHasErrors = laboralFields.some(function (fieldName) {
                return form[fieldName] && form[fieldName].$invalid;
            }) || !!(
                $scope.errors.fecha_ingreso ||
                $scope.errors.cargo ||
                $scope.errors.departamento ||
                $scope.errors.id_provincia_laboral ||
                $scope.errors.sueldo
            );

            if (personalHasErrors) {
                $scope.activeTab = 'personal';
                return;
            }

            if (laboralHasErrors) {
                $scope.activeTab = 'laboral';
            }
        };

        $scope.continuar = function (form) {
            $scope.alert.message = '';
            $scope.errors = {};

            var personalFields = [
                'nombres',
                'apellidos',
                'cedula',
                'id_provincia',
                'fecha_nacimiento',
                'email',
                'telefono'
            ];

            var hasErrors = personalFields.some(function (fieldName) {
                return form[fieldName] && form[fieldName].$invalid;
            });

            if (hasErrors) {
                $scope.alert.type = 'danger';
                $scope.alert.message = 'Complete correctamente los datos personales antes de continuar.';
                $scope.activeTab = 'personal';
                return;
            }

            $scope.activeTab = 'laboral';
        };

        $scope.loadProvincias = function () {
            ProvinciaService.getAll()
                .then(function (response) {
                    $scope.provincias = response.data.data || [];
                })
                .catch(function () {
                    $scope.alert.type = 'danger';
                    $scope.alert.message = 'No fue posible cargar las provincias.';
                });
        };

        $scope.loadEmployee = function () {
            if (!$scope.isEdit) {
                return;
            }

            $scope.loading = true;

            EmpleadoService.getById($routeParams.id)
                .then(function (response) {
                    var employee = response.data.data;

                    $scope.formData = {
                        id_empleado: employee.id_empleado,
                        nombres: employee.nombres || '',
                        apellidos: employee.apellidos || '',
                        cedula: employee.cedula || '',
                        email: employee.email || '',
                        telefono: employee.telefono || '',
                        id_provincia: employee.id_provincia ? Number(employee.id_provincia) : null,
                        fecha_nacimiento: toDateObject(employee.fecha_nacimiento),
                        direccion: employee.direccion || '',
                        observaciones: employee.observaciones || '',
                        foto: employee.foto || '',
                        fecha_ingreso: toDateObject(employee.fecha_ingreso),
                        cargo: employee.cargo || '',
                        departamento: employee.departamento || '',
                        id_provincia_laboral: employee.id_provincia_laboral ? Number(employee.id_provincia_laboral) : null,
                        sueldo: employee.sueldo ? Number(employee.sueldo) : '',
                        jornada_parcial: String(Number(employee.jornada_parcial || 0)),
                        observaciones_laborales: employee.observaciones_laborales || '',
                        estado_laboral: Number(employee.estado_laboral || 1)
                    };

                    if (employee.foto) {
                        $scope.fotoPreview = employee.foto;
                    }
                })
                .catch(function (error) {
                    $scope.alert.type = 'danger';
                    $scope.alert.message = error.data && error.data.message
                        ? error.data.message
                        : 'No fue posible cargar el empleado.';
                })
                .finally(function () {
                    $scope.loading = false;
                });
        };

        $scope.$watch('formData.fecha_nacimiento', function (newValue) {
            $scope.minIngresoDate = newValue ? formatDateToApi(newValue) : '';

            if ($scope.formData.fecha_ingreso && newValue) {
                var birthDate = toDateObject(newValue);
                var ingresoDate = toDateObject($scope.formData.fecha_ingreso);

                if (birthDate && ingresoDate && ingresoDate < birthDate) {
                    $scope.formData.fecha_ingreso = null;
                }
            }
        });

        $scope.save = function (form) {
            $scope.alert.message = '';
            $scope.errors = {};

            if (form.$invalid) {
                $scope.alert.type = 'danger';
                $scope.alert.message = 'Revise los campos marcados en rojo. Existen datos obligatorios o inválidos.';
                $scope.focusTabWithErrors(form);
                return;
            }

            $scope.saving = true;

            var payload = angular.copy($scope.formData);

            payload.fecha_nacimiento = formatDateToApi(payload.fecha_nacimiento);
            payload.fecha_ingreso = formatDateToApi(payload.fecha_ingreso);
            payload.jornada_parcial = Number(payload.jornada_parcial);

            function submitEmployee(finalPayload) {
                var request = $scope.isEdit
                    ? EmpleadoService.update(finalPayload)
                    : EmpleadoService.create(finalPayload);

                request
                    .then(function (response) {
                        $scope.alert.type = 'success';
                        $scope.alert.message = response.data.message || 'Operación ejecutada correctamente.';

                        setTimeout(function () {
                            $scope.$apply(function () {
                                $location.path('/empleados');
                            });
                        }, 800);
                    })
                    .catch(function (error) {
                        $scope.alert.type = 'danger';
                        $scope.alert.message = error.data && error.data.message
                            ? error.data.message
                            : 'No fue posible guardar el empleado.';

                        $scope.errors = error.data && error.data.errors
                            ? error.data.errors
                            : {};

                        $scope.focusTabWithErrors(form);
                    })
                    .finally(function () {
                        $scope.saving = false;
                    });
            }

            if ($scope.fotoFile && $scope.fotoFile.name) {
                EmpleadoService.uploadPhoto($scope.fotoFile)
                    .then(function (uploadResponse) {
                        payload.foto = uploadResponse.data.data.path;
                        submitEmployee(payload);
                    })
                    .catch(function (error) {
                        $scope.alert.type = 'danger';
                        $scope.alert.message = error.data && error.data.message
                            ? error.data.message
                            : 'No fue posible subir la imagen.';
                        $scope.saving = false;
                    });

                return;
            }

            submitEmployee(payload);
        };
        $scope.loadProvincias();
        $scope.loadEmployee();
        
    }
]);