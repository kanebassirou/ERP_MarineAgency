@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- En-tête -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-1">
                        <i class="bi bi-pencil text-warning me-2"></i>
                        Modifier le Courrier
                    </h1>
                    <p class="text-muted mb-0">{{ $courriersNormaux->reference_number }} - {{ $courriersNormaux->subject }}</p>
                </div>
                <div class="btn-group">
                    <a href="{{ route('courriers-normaux.show', $courriersNormaux) }}" class="btn btn-outline-info">
                        <i class="bi bi-eye me-2"></i>Voir
                    </a>
                    <a href="{{ route('courriers-normaux.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Retour
                    </a>
                </div>
            </div>

            <form method="POST" action="{{ route('courriers-normaux.update', $courriersNormaux) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                <div class="row">
                    <!-- Formulaire principal -->
                    <div class="col-lg-8">
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="mb-0">
                                    <i class="bi bi-file-text me-2"></i>
                                    Informations du Courrier
                            </h5>
                            </div>
                            <div class="card-body">
                                <!-- Informations de base -->
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label for="reference_number" class="form-label">Référence</label>
                                        <input type="text" class="form-control"
                                               value="{{ $courriersNormaux->reference_number }}" readonly>
                                        <small class="text-muted">Non modifiable</small>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="letter_date" class="form-label">Date de la lettre <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control @error('letter_date') is-invalid @enderror"
                                               id="letter_date" name="letter_date"
                                               value="{{ old('letter_date', $courriersNormaux->letter_date->format('Y-m-d')) }}" required>
                                        @error('letter_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Expéditeur -->
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label for="from" class="form-label">De <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('from') is-invalid @enderror"
                                               id="from" name="from"
                                               value="{{ old('from', $courriersNormaux->from) }}" required>
                                        @error('from')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                <div class="col-md-6">
                                        <label for="on_behalf_of_receivers" class="form-label">Au nom de <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('on_behalf_of_receivers') is-invalid @enderror"
                                               id="on_behalf_of_receivers" name="on_behalf_of_receivers"
                                               value="{{ old('on_behalf_of_receivers', $courriersNormaux->on_behalf_of_receivers) }}" required>
                                        @error('on_behalf_of_receivers')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Destinataire -->
                                <div class="row g-3 mb-4">
                                    <div class="col-md-4">
                                        <label for="to_title" class="form-label">Titre du destinataire <span class="text-danger">*</span></label>
                                        <select class="form-select @error('to_title') is-invalid @enderror"
                                                id="to_title" name="to_title" rquired>
                                            <option value="">Sélectionner...</option>
                                            @foreach($titles as $value => $label)
                                                <option value="{{ $value }}"
                                                        {{ old('to_title', $courriersNormaux->to_title) == $value ? 'selected' : '' }}>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('to_title')
            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="to_name" class="form-label">Nom du destinataire <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('to_name') is-invalid @enderror"
                                               id="to_name" name="to_name"
                                               value="{{ old('to_name', $courriersNormaux->to_name) }}" required>
                                        @error('to_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="to_vessel" class="form-label">Navire</label>
                                        <input type="text" class="form-control @error('to_vessel') is-invalid @enderror"
                                               id="to_vessel" name="to_vessel"
                                               value="{{ old('to_vessel', $courriersNormaux->to_vessel) }}"
                                               placeholder="M/V ARUNA BERK">
                                        @error('to_vessel')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Email du destinataire -->
                                <div class="row g-3 mb-4">
                                    <div class="col-md-12">
                                        <label for="recipient_email" class="form-label">
                                            <i class="bi bi-envelope me-1"></i>Email du destinataire
                                            <span class="text-muted">(optionnel - pour l'envoi automatique)</span>
                                        </label>
                                        <input type="email" class="form-control @error('recipient_email') is-invalid @enderror"
                                               id="recipient_email" name="recipient_email"
                                               value="{{ old('recipient_email', $courriersNormaux->recipient_email) }}"
                                               placeholder="exemple@domaine.com">
                                        <small class="text-muted">
                                            <i class="bi bi-info-circle me-1"></i>
                                            Si vous fournissez une adresse email, le courrier sera automatiquement envoyé au destinataire lors de la validation.
                                        </small>
                                        @error('recipient_email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    </div>
                                </div>

                                <!-- Lieu et objet -->
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label for="place" class="form-label">Lieu et date <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('place') is-invalid @enderror"
                                               id="place" name="place"
                                               value="{{ old('place', $courriersNormaux->place) }}" required>
                                        @error('place')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                <div class="col-md-6">
                                        <label for="subject" class="form-label">Objet <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('subject') is-invalid @enderror"
                                               id="subject" name="subject"
                                               value="{{ old('subject', $courriersNormaux->subject) }}" required>
                                        @error('subject')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    </div>
                                </div>

                                <!-- Salutation -->
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label for="salutation" class="form-label">Salutation <span class="text-danger">*</span></label>
                                        <select class="form-select @error('salutation') is-invalid @enderror"
                                                id="salutation" name="salutation" required>
                                            @foreach($salutations as $value => $label)
                                                <option value="{{ $value }}"
                                                        {{ old('salutation', $courriersNormaux->salutation) == $value ? 'selected' : '' }}>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('salutation')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                <div class="col-md-6">
                                        <label for="status" class="form-label">Statut <span class="text-danger">*</span></label>
                                        <select class="form-select @error('status') is-invalid @enderror"
                                                id="status" name="status" required>
                                            <option value="draft" {{ old('status', $courriersNormaux->status) == 'draft' ? 'selected' : '' }}>Brouillon</option>
                                            <option value="sent" {{ old('status', $courriersNormaux->status) == 'sent' ? 'selected' : '' }}>Envoyer</option>
                                        </select>
                                        @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    </div>
                                </div>

                                <!-- Corps du courrier -->
                                <div class="mb-4">
                                    <label for="body" class="form-label">Contenu du courrier <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('body') is-invalid @enderror"
                                              id="body" name="body" rows="15" required>{{ old('body', $courriersNormaux->body) }}</textarea>
                                    @error('body')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">
                                        Utilisez les balises [DATE], [TIME], [VESSEL_NAME] pour les remplacer automatiquement.
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- Signature -->
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0">
                                    <i class="bi bi-pen me-2"></i>
                                    Signature
                            </h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label for="signed_by" class="form-label">Signé par <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('signed_by') is-invalid @enderror"
                                               id="signed_by" name="signed_by"
                                               value="{{ old('signed_by', $courriersNormaux->signed_by) }}" required>
                                        @error('signed_by')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                                    <div class="col-md-4">
                                        <label for="signed_title" class="form-label">Titre/Entreprise <span class="text-danger">*</span></label>

                             <input type="text" class="form-control @error('signed_title') is-invalid @enderror"
                                               id="signed_title" name="signed_title"
                                               value="{{ old('signed_title', $courriersNormaux->signed_title) }}" required>
                                        @error('signed_title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                                    <div class="col-md-4">
                                        <label for="signed_on_behalf_of" class="form-label">Au nom de</label>
                                        <input type="text" class="form-control @error('signed_on_behalf_of') is-invalid @enderror"
                                               id="signed_on_behalf_of" name="signed_on_behalf_of"
                                               value="{{ old('signed_on_behalf_of', $courriersNormaux->signed_on_behalf_of) }}">
                                        @error('signed_on_behalf_of')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Panneau latéral -->
                    <div class="col-lg-4">
                        <!-- Pièces jointes existantes -->
                        @if($courriersNormaux->attachments && count($courriersNormaux->attachments) > 0)
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0">
                                    <i class="bi bi-paperclip me-2"></i>
                                    Pièces Jointes Existantes
                                </h5>
                            </div>
                            <div class="card-body">
                                @foreach($courriersNormaux->attachments as $index => $attachment)
                                    <div class="d-flex align-items-center justify-content-between p-2 bg-light rounded mb-2">
                                        <div class="d-flex align-items-center">
                                            @if(str_contains($attachment['type'], 'pdf'))
                                                <i class="bi bi-file-earmark-pdf text-danger me-2"></i>
                                            @elseif(str_contains($attachment['type'], 'image'))
                                                <i class="bi bi-file-earmark-image text-primary me-2"></i>
                                            @elseif(str_contains($attachment['type'], 'word'))
                                                <i class="bi bi-file-earmark-word text-primary me-2"></i>
                                            @else
                                                <i class="bi bi-file-earmark me-2"></i>
                                            @endif
                                    <div>
                                                <small class="fw-bold">{{ $attachment['name'] }}</small>
                                                <br><small class="text-muted">{{ number_format($attachment['size'] / 1024 / 1024, 2) }} MB</small>
                                            </div>
                                        </div>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ Storage::url($attachment['path']) }}" target="_blank" class="btn btn-outline-primary">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger" onclick="removeAttachment({{ $index }})">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                                </div>
                                @endif

                        <!-- Nouvelles pièces jointes -->
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">
                                    <i class="bi bi-plus-circle me-2"></i>
                                    Ajouter des Pièces Jointes
                                </h5>
                            </div>
                            <div class="card-body">
                            <div class="mb-3">
                                    <label for="attachments" class="form-label">Nouveaux fichiers</label>
                                    <input type="file" class="form-control @error('attachments') is-invalid @enderror"
                                           id="attachments" name="attachments[]" multiple
                                           accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                    @error('attachments')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                    <small class="text-muted">
                                        Formats acceptés: PDF, DOC, DOCX, JPG, PNG (max 10MB chacun)
                                    </small>
                                </div>
                                <div id="attachments-preview" class="mt-3"></div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="card shadow-sm">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="mb-0">
                                    <i class="bi bi-gear me-2"></i>
                                    Actions
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-warning btn-lg">
                                        <i class="bi bi-save me-2"></i>
                                        Mettre à Jour
                                    </button>
                                    <button type="button" class="btn btn-outline-info" onclick="previewLetter()">
                                        <i class="bi bi-eye me-2"></i>
                                        Prévisualiser
                                    </button>
                                    <a href="{{ route('courriers-normaux.show', $courriersNormaux) }}" class="btn btn-outline-secondary">
                                        <i class="bi bi-x-circle me-2"></i>
                                        Annuler
                                    </a>
                </div>
            </div>
        </div>

                        <!-- Aide -->
                        <div class="card shadow-sm mt-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                                    <i class="bi bi-question-circle me-2"></i>
                                    Aide
                    </h6>
                </div>
                <div class="card-body">
                                <small class="text-muted">
                                    <strong>Variables disponibles :</strong><br>
                                    • [DATE] → Date actuelle<br>
                                    • [TIME] → Heure actuelle<br>
                                    • [VESSEL_NAME] → Nom du navire<br>
                                    • [REFERENCE] → Numéro de référence
                                </small>
                    </div>
                    </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Prévisualisation des pièces jointes
document.getElementById('attachments').addEventListener('change', function(e) {
    const files = e.target.files;
    const preview = document.getElementById('attachments-preview');

    preview.innerHTML = '';

    Array.from(files).forEach(file => {
        const div = document.createElement('div');
        div.className = 'd-flex align-items-center justify-content-between p-2 bg-light rounded mb-2';
        div.innerHTML = `
            <div>
                <i class="bi bi-file-earmark me-2"></i>
                <small>${file.name}</small>
                <br><small class="text-muted">${(file.size / 1024 / 1024).toFixed(2)} MB</small>
            </div>
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="this.parentElement.remove()">
                <i class="bi bi-x"></i>
            </button>
        `;
        preview.appendChild(div);
    });
});

// Fonction de prévisualisation
function previewLetter() {
    // Ouvrir une nouvelle fenêtre pour la prévisualisation
    const previewWindow = window.open('', '_blank', 'width=900,height=800,scrollbars=yes');

    // Récupérer les valeurs du formulaire
    const formData = {
        reference_number: document.getElementById('reference_number').value,
        from: document.getElementById('from').value,
        on_behalf_of_receivers: document.getElementById('on_behalf_of_receivers').value,
        to_title: document.getElementById('to_title').value,
        to_name: document.getElementById('to_name').value,
        to_vessel: document.getElementById('to_vessel').value,
        place: document.getElementById('place').value,
        letter_date: document.getElementById('letter_date').value,
        subject: document.getElementById('subject').value,
        salutation: document.getElementById('salutation').value,
        body: document.getElementById('body').value,
        signed_by: document.getElementById('signed_by').value,
        signed_title: document.getElementById('signed_title').value,
        signed_on_behalf_of: document.getElementById('signed_on_behalf_of').value
    };

    // Formater la date
    const dateObj = new Date(formData.letter_date);
    const months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
    const formattedDate = dateObj.getDate() + ' ' + months[dateObj.getMonth()] + ' ' + dateObj.getFullYear();

    // Générer le HTML de prévisualisation
    const previewHTML = `
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prévisualisation - ${formData.reference_number}</title>
    <style>
        body {
            font-family: 'Times New Roman', serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            font-size: 12px;
            background-color: #f5f5f5;
        }
        .preview-container {
            max-width: 800px;
            margin: 0 auto;
            background-color: white;
            padding: 40px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .letter-header {
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .company-logo {
            width: 60px;
            height: 60px;
            background: #0d6efd;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
            font-weight: bold;
            margin-right: 15px;
            vertical-align: middle;
        }
        .letter-title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin: 15px 0;
            color: #0d6efd;
            text-transform: uppercase;
        }
        .reference-number {
            text-align: center;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .info-row {
            display: flex;
            margin-bottom: 20px;
        }
        .info-col {
            flex: 1;
        }
        .letter-body {
            margin: 20px 0;
            text-align: justify;
            white-space: pre-wrap;
        }
        .signature-section {
            margin-top: 30px;
        }
        .acknowledgment-section {
            margin-top: 30px;
            padding: 15px;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 3px;
        }
        .stamp-placeholder {
            width: 80px;
            height: 80px;
            border: 2px dashed #0d6efd;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #0d6efd;
            font-size: 10px;
            text-align: center;
        }
        .preview-notice {
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
        }
        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 10px 20px;
            background-color: #0d6efd;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }
        .print-button:hover {
            background-color: #0b5ed7;
        }
        @media print {
            .preview-notice, .print-button {
                display: none;
            }
            .preview-container {
                box-shadow: none;
                padding: 0;
            }
            body {
                background-color: white;
            }
        }
    </style>
</head>
<body>
    <button class="print-button" onclick="window.print()">
        🖨️ Imprimer
    </button>

    <div class="preview-container">
        <div class="preview-notice">
            <strong>⚠️ PRÉVISUALISATION</strong><br>
            Ceci est une prévisualisation de votre courrier. Les modifications ne sont pas encore enregistrées.
                    </div>

        <!-- En-tête -->
        <div class="letter-header">
            <div class="company-logo">MIT</div>
            <div style="display: inline-block; vertical-align: middle;">
                <h3 style="margin: 0; color: #0d6efd; font-size: 16px;">Marine Intelligency Trade</h3>
                <p style="margin: 5px 0; color: #0d6efd; font-size: 10px;">
                    RECOGNISED SECURITY ORGANISM (RSO)<br>
                    EXPERTISE - CONTROL - INSPECTION - TEST & CALIBRATION - MARINE PROJECT LOGISTIC SUPPORT
                </p>
            </div>
            <div style="text-align: center; margin-top: 15px;">
                <small style="color: #0d6efd; font-size: 10px;">
                    <strong>Jenunate - Satisfy - Progress</strong>
                </small>
            </div>
        </div>

        <!-- Titre -->
        <div class="letter-title">LETTER OF PROTEST</div>

        <!-- Référence -->
        <div class="reference-number">Réf. n° ${formData.reference_number}</div>

        <!-- Informations -->
        <div class="info-row">
            <div class="info-col">
                <strong>From:</strong> ${formData.from}<br>
                <strong>On behalf of Receivers:</strong> ${formData.on_behalf_of_receivers}<br>
                <strong>Place and date:</strong> ${formData.place}, ${formattedDate}
            </div>
            <div class="info-col">
                <strong>To:</strong> ${formData.to_title}, ${formData.to_name}<br>
                ${formData.to_vessel ? '<strong>Vessel:</strong> ' + formData.to_vessel + '<br>' : ''}
                <strong>Owners / Operators</strong>
            </div>
        </div>

        <!-- Objet -->
        <div style="margin-bottom: 20px;">
            <strong>Subject:</strong> ${formData.subject}
        </div>

        <!-- Salutation -->
        <div style="margin-bottom: 15px;">
            ${formData.salutation}
        </div>

        <!-- Corps -->
        <div class="letter-body">${formData.body}</div>

        <!-- Signature -->
        <div class="signature-section">
            <div style="display: flex;">
                <div style="flex: 1;">
                    <strong>${formData.signed_by}</strong><br>
                    ${formData.signed_title}<br>
                    ${formData.signed_on_behalf_of ? 'On behalf of ' + formData.signed_on_behalf_of : ''}
                    </div>
                <div style="flex: 1; text-align: center;">
                    <div class="stamp-placeholder">Signature / Stamp</div>
                </div>
                </div>
            </div>

        <!-- Accusé de réception -->
        <div class="acknowledgment-section">
            <h6 style="margin-bottom: 15px;"><strong>Acknowledge by Master</strong></h6>
            <div style="display: flex;">
                <div style="flex: 1;">
                    <strong>Master, ${formData.to_vessel || 'M/V [VESSEL_NAME]'}</strong><br>
                    <strong>Name:</strong> __________________<br>
                    <strong>Date / Time:</strong> ___________<br>
                    <strong>Signature / Stamp:</strong> _____
                </div>
                <div style="flex: 1; text-align: center;">
                    <div class="stamp-placeholder">Master's Stamp</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
    `;

    // Écrire le HTML dans la nouvelle fenêtre
    previewWindow.document.open();
    previewWindow.document.write(previewHTML);
    previewWindow.document.close();
}

// Supprimer une pièce jointe existante
function removeAttachment(index) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette pièce jointe ?')) {
        // Ici vous pouvez ajouter la logique pour supprimer la pièce jointe
        alert('Fonctionnalité de suppression à implémenter');
    }
}

// Auto-remplissage des variables
document.getElementById('body').addEventListener('input', function() {
    let content = this.value;

    // Remplacer les variables
    const now = new Date();
    content = content.replace(/\[DATE\]/g, now.toLocaleDateString('fr-FR'));
    content = content.replace(/\[TIME\]/g, now.toLocaleTimeString('fr-FR'));
    content = content.replace(/\[VESSEL_NAME\]/g, document.getElementById('to_vessel').value || '[NOM_DU_NAVIRE]');
    content = content.replace(/\[REFERENCE\]/g, '{{ $courriersNormaux->reference_number }}');

    this.value = content;
});
</script>
@endsection
