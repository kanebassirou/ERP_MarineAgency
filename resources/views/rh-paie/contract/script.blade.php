<script>
    class ContractAdmin {
        constructor() {
            this.currentEditId = null;
            this.modal = $("#contractModal");
            this.form = $("#contractForm");
            this.init();
        }

        init() {
            this.loadTable();
            this.bindEvents();
        }

        bindEvents() {
            this.form.on("submit", (e) => this.handleSubmit(e));
            $("#confirmDeleteContract").on("click", () => this.confirmDelete());
            this.modal.on("hidden.bs.modal", () => this.resetForm());
            this.modal.on("show.bs.modal", () => this.loadSelectOptions()); // 🚀 ici
        }

        async loadTable() {
            try {
                const response = await fetch("/api/rh-paie/contracts", { credentials: 'same-origin' });
                const data = await response.json();

                const tbody = $("#contractsTable tbody");
                tbody.empty();

                data.forEach(contract => {
                    tbody.append(`
                        <tr>
                            <td>${contract.employee.nom} ${contract.employee.prenom}</td>
                            <td>${contract.contract_type.nom}</td>
                            <td>${contract.salaire} FCFA</td>
                            <td>${new Date(contract.date_debut).toLocaleDateString()}</td>
                            <td>${contract.date_fin ? new Date(contract.date_fin).toLocaleDateString() : '-'}</td>
                            <td>
                                ${contract.actif
                        ? '<span class="badge bg-success">Actif</span>'
                        : '<span class="badge bg-danger">Inactif</span>'}
                            </td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-primary" onclick="contractAdmin.edit(${contract.id})">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger" onclick="contractAdmin.delete(${contract.id})">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    `);
                });

            } catch (error) {
                console.error(error);
                toastr.error("Erreur lors du chargement des contrats");
            }
        }

        async loadSelectOptions() {
            try {
                const empSelect = $('select[name="employee_id"]');
                const typeSelect = $('select[name="contract_type_id"]');

                empSelect.find('option:not(:first)').remove();
                typeSelect.find('option:not(:first)').remove();

                const [empRes, typeRes] = await Promise.all([
                    fetch('/api/employees', {credentials:'same-origin'}),
                    fetch('/api/rh-paie/contract-types', {credentials:'same-origin'})
                ]);

                const [employees, types] = await Promise.all([empRes.json(), typeRes.json()]);

                employees.forEach(e => {
                    empSelect.append(new Option(`${e.nom} ${e.prenom}`, e.id));
                });

                types.forEach(t => {
                    typeSelect.append(new Option(t.nom, t.id));
                });

            } catch (err) {
                console.error(err);
                toastr.error("Impossible de charger les données");
            }
        }

        async handleSubmit(e) {
            e.preventDefault();

            const formData = {
                employee_id: $('select[name="employee_id"]').val(),
                contract_type_id: $('select[name="contract_type_id"]').val(),
                salaire: $('input[name="salaire"]').val(),
                date_debut: $('input[name="date_debut"]').val(),
                date_fin: $('input[name="date_fin"]').val(),
                actif: $('input[name="actif"]').is(":checked") ? 1 : 0,
            };

            let url = "/api/rh-paie/contracts";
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

                if (result.success) {
                    toastr.success(result.message);
                    this.modal.modal("hide");
                    this.loadTable();
                } else {
                    toastr.error(result.message || "Erreur inconnue");
                }
            } catch (error) {
                console.error(error);
                toastr.error("Erreur lors de l'enregistrement");
            }
        }

        edit(id) {
            fetch(`/api/rh-paie/contracts/${id}`, { credentials: 'same-origin' })
                .then(res => res.json())
                .then(async contract => {
                    this.currentEditId = id;
                    $("#contractModalTitle").text("Modifier le contrat");

                    // Charger les employés et les types de contrat avant d'affecter les valeurs
                    await this.loadSelectOptions();

                    $('select[name="employee_id"]').val(contract.employee_id).trigger("change");
                    $('select[name="contract_type_id"]').val(contract.contract_type_id).trigger("change");
                    $('input[name="salaire"]').val(contract.salaire);
                    $('input[name="date_debut"]').val(contract.date_debut);
                    $('input[name="date_fin"]').val(contract.date_fin);
                    $('input[name="actif"]').prop("checked", contract.actif);

                    this.modal.modal("show");
                })
                .catch(err => {
                    console.error(err);
                    toastr.error("Impossible de charger le contrat");
                });
        }


        delete(id) {
            this.currentEditId = id;
            $("#deleteContractModal").modal("show");
        }

        async confirmDelete() {
            try {
                const response = await fetch(`/api/rh-paie/contracts/${this.currentEditId}`, {
                    method: "DELETE",
                    headers: {"X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')},
                    credentials: 'same-origin'
                });

                const result = await response.json();

                if (result.success) {
                    toastr.success(result.message);
                    $("#deleteContractModal").modal("hide");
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
            $("#contractModalTitle").text("Nouveau contrat");
            this.form[0].reset();
        }
    }

    const contractAdmin = new ContractAdmin();
</script>
