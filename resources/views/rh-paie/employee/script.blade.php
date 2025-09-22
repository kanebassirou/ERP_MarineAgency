<script>
    $(document).ready(function() {
        // Initialisation de DataTable
        const table = $('#employeesTable').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            ajax: "{{ route('admin.employees.index') }}",
            columns: [
                {
                    data: null,
                    defaultContent: '',
                    orderable: false,
                    searchable: false,
                    width: '20px',
                    render: function(data, type, row) {
                        return `<div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" value="${row.id}">
                        <label class="custom-control-label"></label>
                    </div>`;
                    }
                },
                { data: 'matricule', name: 'matricule' },
                {
                    data: null,
                    name: 'nom',
                    render: function(data, type, row) {
                        return `${row.nom} ${row.prenom}`;
                    }
                },
                { data: 'email', name: 'email' },
                { data: 'telephone', name: 'telephone' },
                {
                    data: 'date_arrivee',
                    name: 'date_arrivee',
                    render: function(data) { return data ? moment(data).format('DD/MM/YYYY') : ''; }
                },
                {
                    data: 'date_depart',
                    name: 'date_depart',
                    render: function(data) { return data ? moment(data).format('DD/MM/YYYY') : ''; }
                },
                {
                    data: 'salaire_base',
                    name: 'salaire_base',
                    render: function(data) { return data ? data.toLocaleString() + ' FCFA' : ''; }
                },
                {
                    data: 'statut',
                    name: 'statut',
                    className: 'text-center',
                    render: function(data) {
                        return data ? '<span class="badge bg-success">Actif</span>' : '<span class="badge bg-danger">Inactif</span>';
                    }
                },
                {
                    data: 'id',
                    name: 'actions',
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row) {
                        return `<div class="btn-group btn-group-sm">
                        <button type="button" class="btn btn-primary" onclick="editEmployee(${row.id})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button type="button" class="btn btn-danger" onclick="deleteEmployee(${row.id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>`;
                    }
                }
            ],
            order: [[1, 'asc']],
            language: { url: "{{ asset('js/datatable-fr.json') }}" }
        });

        // Réinitialisation du formulaire à la fermeture du modal
        $('.modal').on('hidden.bs.modal', function() {
            $(this).find('form')[0].reset();
            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').remove();
            $('#employeeForm').removeData('id');
            $('#employeeModalTitle').text('Nouvel employé');
        });

        // Fonction pour rafraîchir la table
        window.refreshTable = function() {
            table.ajax.reload();
        };

        // Soumission du formulaire pour créer ou mettre à jour un employé
        $('#employeeForm').on('submit', function(e) {
            e.preventDefault();

            let formData = $(this).serializeArray().map(field => {
                if(field.name === 'statut') {
                    field.value = $(`[name="statut"]`).is(':checked') ? 1 : 0;
                }
                return field;
            });

            let id = $(this).data('id') || '';
            let url = id ? `/rh-paie/employee/${id}` : `/rh-paie/employee`;
            let method = id ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                type: method,
                data: $.param(formData),
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    if(response.success) {
                        $('#employeeModal').modal('hide');
                        refreshTable();
                        toastr.success(response.message);
                    } else {
                        toastr.error(response.message || 'Erreur inconnue');
                    }
                },
                error: function(xhr) {
                    if(xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        for(let field in errors) {
                            let input = $(`[name="${field}"]`);
                            input.addClass('is-invalid');
                            if(!input.next('.invalid-feedback').length) {
                                input.after(`<div class="invalid-feedback">${errors[field][0]}</div>`);
                            }
                        }
                    } else {
                        toastr.error('Erreur serveur');
                    }
                }
            });
        });

        // Édition d'un employé
        window.editEmployee = function(id) {
            $.get(`/rh-paie/employee/${id}/edit`, function(employee) {
                $('#employeeForm').data('id', id);
                $('#employeeModalTitle').text('Modifier Employé');

                for(let key in employee) {
                    $(`[name="${key}"]`).val(employee[key]);
                    if(key === 'statut') $(`[name="statut"]`).prop('checked', employee[key]);
                }

                $('#employeeModal').modal('show');
            });
        };

        // Suppression d'un employé
        window.deleteEmployee = function(id) {
            if(confirm('Voulez-vous vraiment supprimer cet employé ?')) {
                $.ajax({
                    url: `/rh-paie/employee/${id}`,
                    type: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(response) {
                        if(response.success) {
                            refreshTable();
                            toastr.success(response.message);
                        } else {
                            toastr.error(response.message);
                        }
                    }
                });
            }
        };
    });
</script>
