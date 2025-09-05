<script>
    class EmployeeAdmin {
        constructor() {
            this.currentEditId = null;
            this.modal = $("#employeeModal");
            this.form = $("#employeeForm");
            this.init();
        }

        init() {
            this.loadTable();
            this.bindEvents();
        }

        bindEvents() {
            this.form.on("submit", (e) => this.handleSubmit(e));
            $("#confirmDelete").on("click", () => this.confirmDelete());
            this.modal.on("hidden.bs.modal", () => this.resetForm());
        }

        async loadTable() {
            try {
                const response = await fetch("/api/employees", {credentials: 'same-origin'});
                const data = await response.json();

                const tbody = $("#employeesTable tbody");
                tbody.empty();

                data.forEach(emp => {
                    tbody.append(`
                    <tr>
                        <td>${emp.nom}</td>
                        <td>${emp.prenom}</td>
                        <td>${emp.email || ''}</td>
                        <td>${emp.telephone || ''}</td>
                        <td>${
                            emp.statut
                                ? '<span class="badge bg-success">Actif</span>'
                                : '<span class="badge bg-danger">Inactif</span>'}</td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-primary" onclick="employeeAdmin.edit(${emp.id})">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger" onclick="employeeAdmin.delete(${emp.id}, '${emp.nom} ${emp.prenom}')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `);
                });

            } catch (error) {
                console.error(error);
                toastr.error("Erreur lors du chargement des employés");
            }
        }

        async handleSubmit(e) {
            e.preventDefault();

            const formData = {
                matricule: $('input[name="matricule"]').val(),
                nom: $('input[name="nom"]').val(),
                prenom: $('input[name="prenom"]').val(),
                email: $('input[name="email"]').val(),
                telephone: $('input[name="telephone"]').val(),
                date_arrivee: $('input[name="date_arrivee"]').val(),
                date_depart: $('input[name="date_depart"]').val(),
                salaire_base: $('input[name="salaire_base"]').val(),
                statut: $('select[name="statut"]').val(),
            };

            let url = "/api/employees";
            let method = "POST";

            if (this.currentEditId) {
                url += `/${this.currentEditId}`;
                method = "PUT";
            }

            try {
                const response = await fetch(url, {
                    method: method,
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
                    },
                    body: JSON.stringify(formData),
                    credentials: 'same-origin'
                });

                const result = await response.json();

                if(result.success) {
                    toastr.success(result.message);
                    this.modal.modal("hide");
                    this.loadTable();
                    this.currentEditId = null;
                } else {
                    toastr.error(result.message || "Erreur inconnue");
                }
            } catch (error) {
                console.error(error);
                toastr.error("Erreur lors de l'enregistrement");
            }
        }

        edit(id) {
            fetch(`/api/employees/${id}`, {credentials: 'same-origin'})
                .then(res => res.json())
                .then(emp => {
                    this.currentEditId = id;
                    $("#employeeModalTitle").text("Modifier l'employé");
                    $('input[name="matricule"]').val(emp.matricule);
                    $('input[name="nom"]').val(emp.nom);
                    $('input[name="prenom"]').val(emp.prenom);
                    $('input[name="email"]').val(emp.email);
                    $('input[name="telephone"]').val(emp.telephone);
                    $('input[name="date_arrivee"]').val(emp.date_arrivee);
                    $('input[name="date_depart"]').val(emp.date_depart);
                    $('input[name="salaire_base"]').val(emp.salaire_base);
                    $('select[name="statut"]').val(emp.statut ? 1 : 0);
                    this.modal.modal("show");
                })
                .catch(err => {
                    console.error(err);
                    toastr.error("Impossible de charger l'employé");
                });
        }

        delete(id, name) {
            this.currentEditId = id;
            $("#deleteMessage").text(`Êtes-vous sûr de vouloir supprimer l'employé "${name}" ?`);
            $("#deleteModal").modal("show");
        }

        async confirmDelete() {
            try {
                const response = await fetch(`/api/employees/${this.currentEditId}`, {
                    method: "DELETE",
                    headers: {"X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')},
                    credentials: 'same-origin'
                });

                const result = await response.json();

                if(result.success) {
                    toastr.success(result.message);
                    $("#deleteModal").modal("hide");
                    this.loadTable();
                } else {
                    toastr.error(result.message);
                }
            } catch (error) {
                console.error(error);
                toastr.error("Erreur lors de la suppression");
            }

            this.currentEditId = null;
        }

        resetForm() {
            this.currentEditId = null;
            $("#employeeModalTitle").text("Nouvel Employé");
            this.form[0].reset();
        }
    }

    const employeeAdmin = new EmployeeAdmin();

</script>
