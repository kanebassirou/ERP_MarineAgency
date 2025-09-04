<script>
    class ContractTypeAdmin {
        constructor() {
            this.currentEditId = null;
            this.modal = $("#contractTypeModal");
            this.form = $("#contractTypeForm");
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
                const response = await fetch("/api/rh-paie/contract-types", {credentials: 'same-origin'});
                const data = await response.json();

                const tbody = $("#contractTypesTable tbody");
                tbody.empty();

                data.forEach(item => {
                    tbody.append(`
                    <tr>
                        <td>${item.nom}</td>
                        <td>${item.description || ''}</td>
                        <td>${item.jours_conges_annuels}</td>
                        <td>${new Date(item.created_at).toLocaleDateString()}</td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-primary" onclick="contractTypeAdmin.edit(${item.id})">
                                <i class="fa-duotone fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger" onclick="contractTypeAdmin.delete(${item.id}, '${item.nom}')">
                                <i class="fa-duotone fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `);
                });

            } catch (error) {
                console.error("Erreur lors du chargement des types de contrat:", error);
                toastr.error("Erreur lors du chargement des types de contrat");
            }
        }

        refreshTable() {
            this.loadTable();
        }

        async handleSubmit(e) {
            e.preventDefault();

            const formData = {
                nom: $('input[id="contract-type"]').val(),
                jours_conges_annuels: $('input[name="jours_conges_annuels"]').val(),
                description: $('textarea[name="description"]').val()
            };

            console.log(formData);
            let url = "/api/rh-paie/contract-types";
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

                const text = await response.text();

                let result;
                try {
                    result = JSON.parse(text);
                } catch (jsonError) {
                    console.error("Réponse non JSON reçue:", text);
                    toastr.error("Erreur serveur: voir console pour détails");
                    return;
                }

                if (result.success) {
                    toastr.success(result.message);
                    this.modal.modal("hide");
                    this.refreshTable();
                    this.currentEditId = null;
                } else {
                    console.error("Erreur lors de l'enregistrement:", result.message || "Erreur inconnue");
                    toastr.error(result.message || "Erreur inconnue");
                }

            } catch (error) {
                console.error("Erreur JS lors de la requête:", error);
                toastr.error("Erreur lors de l'enregistrement: voir console pour détails");
            }
        }


        edit(id) {
            fetch(`/api/rh-paie/contract-types/${id}`, {credentials: 'same-origin'})
                .then(res => res.json())
                .then(item => {
                    this.currentEditId = id;
                    $("#contractTypeModalTitle").text("Modifier le type de contrat");
                    $('input[name="nom"]').val(item.nom);
                    $('input[name="jours_conges_annuels"]').val(item.jours_conges_annuels);
                    $('textarea[name="description"]').val(item.description || '');
                    this.modal.modal("show");
                })
                .catch(err => {
                    console.error("Erreur lors du chargement du type de contrat:", err);
                    toastr.error("Impossible de charger le type de contrat");
                });
        }

        delete(id, name) {
            this.currentEditId = id;
            $("#deleteMessage").text(`Êtes-vous sûr de vouloir supprimer le type "${name}" ?`);
            $("#deleteModal").modal("show");
        }

        async confirmDelete() {
            try {
                const response = await fetch(`/api/rh-paie/contract-types/${this.currentEditId}`, {
                    method: "DELETE",
                    headers: {"X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')},
                    credentials: 'same-origin'
                });

                const result = await response.json();

                if(result.success) {
                    toastr.success(result.message);
                    $("#deleteModal").modal("hide");
                    this.refreshTable();
                } else {
                    console.error("Erreur lors de la suppression:", result.message);
                    toastr.error(result.message);
                }

            } catch (error) {
                console.error("Erreur JS lors de la suppression:", error);
                toastr.error("Erreur lors de la suppression");
            }

            this.currentEditId = null;
        }

        resetForm() {
            this.currentEditId = null;
            $("#contractTypeModalTitle").text("Nouveau type de contrat");
            this.form[0].reset();
        }
    }

    // Initialisation
    const contractTypeAdmin = new ContractTypeAdmin();
</script>
