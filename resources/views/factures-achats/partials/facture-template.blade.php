{{-- resources/views/factures-achats/partials/facture-template.blade.php --}}
<div class="card shadow-lg facture-content">
    <div class="facture-header" style="background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%); color: white; padding: 20px; margin: -15px -15px 20px -15px;">
        <div class="row align-items-center">
            <div class="col-md-2">
                <div class="company-logo" style="width: 80px; height: 80px; background: white; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #2c3e50;">
                    LOGO
                </div>
            </div>
            <div class="col-md-6">
                <h4 class="mb-1">{{ config('app.name', 'Marine Intelligency & Trade') }}</h4>
                <p class="mb-0">EXPERTISE - CONTRÔLE - INSPECTION</p>
                <small>- RECOGNISED SECURITY ORGANISM -</small><br>
                <small>MARINE POLICY & GOVERNANCE CONSULTANCY</small>
            </div>
            <div class="col-md-4 text-end">
                <h2 class="mb-0">
                    @if($facture->type === 'Pro Forma')
                        FACTURE PRO FORMA
                    @else
                        FACTURE STANDARD
                    @endif
                </h2>
                @if($facture->devis)
                    <div class="badge bg-light text-dark mt-2">N° Devis: {{ $facture->devis->numero ?? 'N/A' }}</div>
                @endif
            </div>
        </div>
        
        <!-- Adresse de l'entreprise -->
        <div class="row mt-3">
            <div class="col-12">
                <small>
                    Port Area – facing Port the Office of Lomé Office<br>
                    Lomé, 09 Po Box: 9081 Phone: (228) 9056-0797 / 9087 – 8797 email: infos@marine-intelligency.com; www.marine-intelligency.com
                </small>
            </div>
        </div>
    </div>

    <div class="card-body p-4">
        <!-- Informations client et facture -->
        <div class="row">
            <div class="col-md-6">
                <div class="client-info" style="background: #e8f6f3; border-left: 4px solid #1abc9c; padding: 15px; margin: 15px 0;">
                    <h6 class="text-success mb-2">👤 Informations Client</h6>
                    <div class="row">
                        <div class="col-4"><strong>Type:</strong></div>
                        <div class="col-8">Particulier</div>
                    </div>
                    <div class="row">
                        <div class="col-4"><strong>Nom:</strong></div>
                        <div class="col-8">{{ $facture->client ?? ($facture->fournisseur->nom ?? 'N/A') }}</div>
                    </div>
                    @if($facture->fournisseur && $facture->fournisseur->email)
                        <div class="row">
                            <div class="col-4"><strong>Email:</strong></div>
                            <div class="col-8 text-primary">{{ $facture->fournisseur->email }}</div>
                        </div>
                    @endif
                    @if($facture->fournisseur && $facture->fournisseur->telephone)
                        <div class="row">
                            <div class="col-4"><strong>Téléphone:</strong></div>
                            <div class="col-8">{{ $facture->fournisseur->telephone }}</div>
                        </div>
                    @endif
                    <div class="row">
                        <div class="col-4"><strong>Adresse:</strong></div>
                        <div class="col-8">{{ $facture->fournisseur->adresse ?? 'Non renseignée' }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="facture-info" style="background: #f8f9fa; border-left: 4px solid #3498db; padding: 15px; margin: 15px 0;">
                    <h6 class="text-primary mb-2">📄 Informations Devis</h6>
                    <div class="row">
                        <div class="col-6"><strong>N° Devis:</strong></div>
                        <div class="col-6 text-danger fw-bold">{{ $facture->numero_facture }}</div>
                    </div>
                    <div class="row">
                        <div class="col-6"><strong>Date de validité:</strong></div>
                        <div class="col-6">{{ $facture->date_echeance ? $facture->date_echeance->format('d/m/Y') : 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="col-6"><strong>Statut:</strong></div>
                        <div class="col-6">
                            <span class="badge" style="background-color: #6c757d; color: white; padding: 4px 8px; border-radius: 4px;">
                                Validé
                            </span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6"><strong>Date de création:</strong></div>
                        <div class="col-6">{{ $facture->date_facture ? $facture->date_facture->format('d/m/Y') : 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="col-6"><strong>Date de validation:</strong></div>
                        <div class="col-6">{{ $facture->date_facture ? $facture->date_facture->format('d/m/Y') : 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="col-6"><strong>Devise:</strong></div>
                        <div class="col-6">FCFA</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tableau des détails de commande -->
        <div class="mt-4">
            <table class="table table-bordered" style="border: 2px solid #dee2e6;">
                <thead style="background: #f8f9fa;">
                    <tr>
                        <th style="width: 5%; text-align: center; font-weight: bold; font-size: 0.85rem;">P.O. DATE</th>
                        <th style="width: 20%; text-align: center; font-weight: bold; font-size: 0.85rem;">REQUISITIONER</th>
                        <th style="width: 15%; text-align: center; font-weight: bold; font-size: 0.85rem;">DATE EXC.</th>
                        <th style="width: 15%; text-align: center; font-weight: bold; font-size: 0.85rem;">SHIPPING DATE</th>
                        <th style="width: 10%; text-align: center; font-weight: bold; font-size: 0.85rem;">TERMS</th>
                        <th style="width: 35%; text-align: center; font-weight: bold; font-size: 0.85rem;">Currency / Monnaie</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="text-align: center;">{{ $facture->date_facture ? $facture->date_facture->format('d/m/Y') : 'N/A' }}</td>
                        <td style="text-align: center;">{{ $facture->client ?? ($facture->fournisseur->nom ?? 'N/A') }}</td>
                        <td style="text-align: center;">{{ $facture->date_echeance ? $facture->date_echeance->format('d/m/Y') : 'N/A' }}</td>
                        <td style="text-align: center;">{{ $facture->date_facture ? $facture->date_facture->format('d/m/Y') : 'N/A' }}</td>
                        <td style="text-align: center;">-</td>
                        <td style="text-align: center;">Euros (1€) = 656,957 XoF = 0,975 USD</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Tableau des articles/services -->
        <div class="table-responsive mt-3">
            <table class="table table-bordered" style="border: 2px solid #dee2e6;">
                <thead style="background: #e9ecef;">
                    <tr>
                        <th style="width: 8%; text-align: center; font-weight: bold; font-size: 0.85rem;">N°</th>
                        <th style="width: 8%; text-align: center; font-weight: bold; font-size: 0.85rem;">QTY</th>
                        <th style="width: 50%; text-align: center; font-weight: bold; font-size: 0.85rem;">DESCRIPTION</th>
                        <th style="width: 17%; text-align: center; font-weight: bold; font-size: 0.85rem;">UNIT PRICE<br>(FCFA)</th>
                        <th style="width: 17%; text-align: center; font-weight: bold; font-size: 0.85rem;">TOTAL (FCFA)</th>
                    </tr>
                </thead>
                <tbody>
                    @if($facture->achat && $facture->achat->servicesAchat && $facture->achat->servicesAchat->count() > 0)
                        @foreach($facture->achat->servicesAchat as $index => $service)
                            <tr>
                                <td style="text-align: center;">{{ $index + 1 }}</td>
                                <td style="text-align: center;">{{ number_format($service->pivot->quantite ?? $service->quantite, 1) }}</td>
                                <td>
                                    {{ $service->produit_service }}
                                    @if($service->description)
                                        <br><small class="text-muted">{{ $service->description }}</small>
                                    @endif
                                </td>
                                <td style="text-align: right;">{{ number_format($service->pivot->prix_unitaire ?? $service->prix_unitaire, 2, ',', ' ') }} FCFA</td>
                                <td style="text-align: right;">{{ number_format($service->pivot->total_ttc ?? ($service->prix_unitaire * $service->quantite), 2, ',', ' ') }} FCFA</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td style="text-align: center;">1</td>
                            <td style="text-align: center;">1.0</td>
                            <td>{{ $facture->description ?? 'Service' }}</td>
                            <td style="text-align: right;">{{ number_format($facture->montant_ht, 2, ',', ' ') }} FCFA</td>
                            <td style="text-align: right;">{{ number_format($facture->montant_ttc, 2, ',', ' ') }} FCFA</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Section totaux avec le design des images -->
        <div class="row mt-3">
            <div class="col-md-8"></div>
            <div class="col-md-4">
                <table class="table table-bordered">
                    <tr>
                        <td style="text-align: right; padding: 8px;"><strong>Total</strong></td>
                        <td style="text-align: right; padding: 8px;">{{ number_format($facture->montant_ht, 2, ',', ' ') }}<br>FCFA</td>
                    </tr>
                    <tr>
                        <td style="text-align: right; padding: 8px;"><strong>VAT</strong></td>
                        <td style="text-align: center; padding: 8px;">{{ $facture->tva_taux ?? 0 }}%</td>
                        <td style="text-align: right; padding: 8px;">{{ number_format($facture->tva_montant ?? 0, 2, ',', ' ') }} FCFA</td>
                    </tr>
                    <tr>
                        <td style="text-align: right; padding: 8px;"><strong>TF</strong></td>
                        <td style="text-align: center; padding: 8px;">N/A</td>
                        <td style="text-align: right; padding: 8px;">0.00</td>
                    </tr>
                    <tr style="background: #fff3cd;">
                        <td style="text-align: right; padding: 8px;"><strong>TOTAL GÉNÉRAL TVAT</strong></td>
                        <td style="text-align: center; padding: 8px;"><strong>HT + TVA</strong></td>
                        <td style="text-align: right; padding: 8px;"><strong>{{ number_format($facture->montant_ttc, 2, ',', ' ') }}<br>FCFA</strong></td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Montant en lettres -->
        <div style="background: #fff3cd; border: 2px solid #ffc107; border-radius: 8px; padding: 15px; margin-top: 20px;">
            <strong>Total Amount: 
                @php
                    $formatter = new NumberFormatter('fr', NumberFormatter::SPELLOUT);
                    $montantEnLettres = $formatter->format($facture->montant_ttc);
                @endphp
                {{ strtoupper($montantEnLettres) }} ({{ number_format($facture->montant_ttc, 0, ',', ' ') }}) Francs CFA
            </strong>
        </div>

        <!-- Notes et conditions -->
        <div style="background: #f8f9fa; border-radius: 8px; padding: 15px; margin-top: 20px;">
            <h6>Nota:</h6>
            <div class="mb-2">
                <strong>1.</strong> 70% = prefunding, 30% = balance after job completion<br>
                <strong>2.</strong> All other charges at shipowner care
            </div>
            @if($facture->notes)
                <p class="mb-2">{{ $facture->notes }}</p>
            @endif
            @if($facture->description && $facture->description !== $facture->notes)
                <p class="mb-2">{{ $facture->description }}</p>
            @endif
            <div class="mt-2">
                <strong>3.</strong> NIF: 1001722163 RCCM : TG-LFW1-2020-B13-00102
            </div>
        </div>

        <!-- Informations bancaires -->
        <div style="background: #d4edda; border: 2px solid #28a745; border-radius: 8px; padding: 15px; margin-top: 20px;">
            <h6 class="text-success mb-3"><strong>VEUILLEZ PAYER PAR VIREMENT BANCAIRE SUR LE COMPTE:</strong></h6>
            <div class="row">
                <div class="col-md-6">
                    <strong>BANK NAME:</strong> BSIC TOGO<br>
                    <strong>CODE BANK:</strong> TG133<br>
                    <strong>SWIFT code:</strong> QRBTGTG<br>
                    <strong>Code Guichet:</strong> 01001<br>
                </div>
                <div class="col-md-6">
                    <strong>Bank Account Num:</strong> 78574400501 <strong>RIB:</strong> 60<br>
                    <strong>Code IBAN:</strong> TG53TG160100778574400500192
                </div>
            </div>
        </div>

        <!-- Signature et cachet -->
        <div class="row mt-5">
            <div class="col-md-8"></div>
            <div class="col-md-4 text-center">
                <div style="border-top: 2px solid #dee2e6; padding-top: 20px; margin-top: 30px;">
                    <strong>Date, Signature et Cachet</strong>
                </div>
            </div>
        </div>

        <!-- Statut de paiement si applicable -->
        @if($facture->statut_facture === 'Payee' || $facture->statut_facture === 'Payé')
            <div class="alert alert-success mt-4" style="border: 2px solid #28a745;">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-success">✓ FACTURE PAYÉE</h6>
                        <strong>Montant payé:</strong> {{ number_format($facture->montant_paye ?? $facture->montant_ttc, 0, ',', ' ') }} FCFA
                    </div>
                    <div class="col-md-6">
                        <strong>Date de paiement:</strong> {{ $facture->updated_at->format('d/m/Y') }}<br>
                        <strong>Solde restant:</strong> {{ number_format($facture->solde_restant ?? 0, 0, ',', ' ') }} FCFA
                    </div>
                </div>
            </div>
        @elseif($facture->montant_paye > 0)
            <div class="alert alert-warning mt-4" style="border: 2px solid #ffc107;">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-warning">⚠ PAIEMENT PARTIEL</h6>
                        <strong>Montant payé:</strong> {{ number_format($facture->montant_paye, 0, ',', ' ') }} FCFA
                    </div>
                    <div class="col-md-6">
                        <strong>Montant dû:</strong> {{ number_format($facture->montant_ttc, 0, ',', ' ') }} FCFA<br>
                        <strong>Solde restant:</strong> {{ number_format($facture->solde_restant ?? ($facture->montant_ttc - $facture->montant_paye), 0, ',', ' ') }} FCFA
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>{{-- resources/views/factures/partials/facture-template.blade.php --}}
<div class="card shadow-lg facture-content">
    <div class="facture-header" style="background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%); color: white; padding: 20px; margin: -15px -15px 20px -15px;">
        <div class="row align-items-center">
            <div class="col-md-2">
                <div class="company-logo" style="width: 80px; height: 80px; background: white; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #2c3e50;">
                    LOGO
                </div>
            </div>
            <div class="col-md-6">
                <h4 class="mb-1">{{ config('app.name', 'Marine Intelligency & Trade') }}</h4>
                <p class="mb-0">EXPERTISE - CONTRÔLE - INSPECTION</p>
                <small>- RECOGNISED SECURITY ORGANISM -</small><br>
                <small>MARINE POLICY & GOVERNANCE CONSULTANCY</small>
            </div>
            <div class="col-md-4 text-end">
                <h2 class="mb-0">
                    @if($facture->type === 'Pro Forma')
                        FACTURE PRO FORMA
                    @else
                        FACTURE STANDARD
                    @endif
                </h2>
                @if($facture->devis)
                    <div class="badge bg-light text-dark mt-2">N° Devis: {{ $facture->devis->numero ?? 'N/A' }}</div>
                @endif
            </div>
        </div>
        
        <!-- Adresse de l'entreprise -->
        <div class="row mt-3">
            <div class="col-12">
                <small>
                    Port Area – facing Port the Office of Lomé Office<br>
                    Lomé, 09 Po Box: 9081 Phone: (228) 9056-0797 / 9087 – 8797 email: infos@marine-intelligency.com; www.marine-intelligency.com
                </small>
            </div>
        </div>
    </div>

    <div class="card-body p-4">
        <!-- Informations client et facture -->
        <div class="row">
            <div class="col-md-6">
                <div class="client-info" style="background: #e8f6f3; border-left: 4px solid #1abc9c; padding: 15px; margin: 15px 0;">
                    <h6 class="text-success mb-2">👤 Informations Client</h6>
                    <div class="row">
                        <div class="col-4"><strong>Type:</strong></div>
                        <div class="col-8">Particulier</div>
                    </div>
                    <div class="row">
                        <div class="col-4"><strong>Nom:</strong></div>
                        <div class="col-8">{{ $facture->client ?? ($facture->fournisseur->nom ?? 'N/A') }}</div>
                    </div>
                    @if($facture->fournisseur && $facture->fournisseur->email)
                        <div class="row">
                            <div class="col-4"><strong>Email:</strong></div>
                            <div class="col-8 text-primary">{{ $facture->fournisseur->email }}</div>
                        </div>
                    @endif
                    @if($facture->fournisseur && $facture->fournisseur->telephone)
                        <div class="row">
                            <div class="col-4"><strong>Téléphone:</strong></div>
                            <div class="col-8">{{ $facture->fournisseur->telephone }}</div>
                        </div>
                    @endif
                    <div class="row">
                        <div class="col-4"><strong>Adresse:</strong></div>
                        <div class="col-8">{{ $facture->fournisseur->adresse ?? 'Non renseignée' }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="facture-info" style="background: #f8f9fa; border-left: 4px solid #3498db; padding: 15px; margin: 15px 0;">
                    <h6 class="text-primary mb-2">📄 Informations Devis</h6>
                    <div class="row">
                        <div class="col-6"><strong>N° Devis:</strong></div>
                        <div class="col-6 text-danger fw-bold">{{ $facture->numero_facture }}</div>
                    </div>
                    <div class="row">
                        <div class="col-6"><strong>Date de validité:</strong></div>
                        <div class="col-6">{{ $facture->date_echeance ? $facture->date_echeance->format('d/m/Y') : 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="col-6"><strong>Statut:</strong></div>
                        <div class="col-6">
                            <span class="badge" style="background-color: #6c757d; color: white; padding: 4px 8px; border-radius: 4px;">
                                Validé
                            </span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6"><strong>Date de création:</strong></div>
                        <div class="col-6">{{ $facture->date_facture ? $facture->date_facture->format('d/m/Y') : 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="col-6"><strong>Date de validation:</strong></div>
                        <div class="col-6">{{ $facture->date_facture ? $facture->date_facture->format('d/m/Y') : 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="col-6"><strong>Devise:</strong></div>
                        <div class="col-6">FCFA</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tableau des détails de commande -->
        <div class="mt-4">
            <table class="table table-bordered" style="border: 2px solid #dee2e6;">
                <thead style="background: #f8f9fa;">
                    <tr>
                        <th style="width: 5%; text-align: center; font-weight: bold; font-size: 0.85rem;">P.O. DATE</th>
                        <th style="width: 20%; text-align: center; font-weight: bold; font-size: 0.85rem;">REQUISITIONER</th>
                        <th style="width: 15%; text-align: center; font-weight: bold; font-size: 0.85rem;">DATE EXC.</th>
                        <th style="width: 15%; text-align: center; font-weight: bold; font-size: 0.85rem;">SHIPPING DATE</th>
                        <th style="width: 10%; text-align: center; font-weight: bold; font-size: 0.85rem;">TERMS</th>
                        <th style="width: 35%; text-align: center; font-weight: bold; font-size: 0.85rem;">Currency / Monnaie</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="text-align: center;">{{ $facture->date_facture ? $facture->date_facture->format('d/m/Y') : 'N/A' }}</td>
                        <td style="text-align: center;">{{ $facture->client ?? ($facture->fournisseur->nom ?? 'N/A') }}</td>
                        <td style="text-align: center;">{{ $facture->date_echeance ? $facture->date_echeance->format('d/m/Y') : 'N/A' }}</td>
                        <td style="text-align: center;">{{ $facture->date_facture ? $facture->date_facture->format('d/m/Y') : 'N/A' }}</td>
                        <td style="text-align: center;">-</td>
                        <td style="text-align: center;">Euros (1€) = 656,957 XoF = 0,975 USD</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Tableau des articles/services -->
        <div class="table-responsive mt-3">
            <table class="table table-bordered" style="border: 2px solid #dee2e6;">
                <thead style="background: #e9ecef;">
                    <tr>
                        <th style="width: 8%; text-align: center; font-weight: bold; font-size: 0.85rem;">N°</th>
                        <th style="width: 8%; text-align: center; font-weight: bold; font-size: 0.85rem;">QTY</th>
                        <th style="width: 50%; text-align: center; font-weight: bold; font-size: 0.85rem;">DESCRIPTION</th>
                        <th style="width: 17%; text-align: center; font-weight: bold; font-size: 0.85rem;">UNIT PRICE<br>(FCFA)</th>
                        <th style="width: 17%; text-align: center; font-weight: bold; font-size: 0.85rem;">TOTAL (FCFA)</th>
                    </tr>
                </thead>
                <tbody>
                    @if($facture->achat && $facture->achat->servicesAchat && $facture->achat->servicesAchat->count() > 0)
                        @foreach($facture->achat->servicesAchat as $index => $service)
                            <tr>
                                <td style="text-align: center;">{{ $index + 1 }}</td>
                                <td style="text-align: center;">{{ number_format($service->pivot->quantite ?? $service->quantite, 1) }}</td>
                                <td>
                                    {{ $service->produit_service }}
                                    @if($service->description)
                                        <br><small class="text-muted">{{ $service->description }}</small>
                                    @endif
                                </td>
                                <td style="text-align: right;">{{ number_format($service->pivot->prix_unitaire ?? $service->prix_unitaire, 2, ',', ' ') }} FCFA</td>
                                <td style="text-align: right;">{{ number_format($service->pivot->total_ttc ?? ($service->prix_unitaire * $service->quantite), 2, ',', ' ') }} FCFA</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td style="text-align: center;">1</td>
                            <td style="text-align: center;">1.0</td>
                            <td>{{ $facture->description ?? 'Service' }}</td>
                            <td style="text-align: right;">{{ number_format($facture->montant_ht, 2, ',', ' ') }} FCFA</td>
                            <td style="text-align: right;">{{ number_format($facture->montant_ttc, 2, ',', ' ') }} FCFA</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Section totaux avec le design des images -->
        <div class="row mt-3">
            <div class="col-md-8"></div>
            <div class="col-md-4">
                <table class="table table-bordered">
                    <tr>
                        <td style="text-align: right; padding: 8px;"><strong>Total</strong></td>
                        <td style="text-align: right; padding: 8px;">{{ number_format($facture->montant_ht, 2, ',', ' ') }}<br>FCFA</td>
                    </tr>
                    <tr>
                        <td style="text-align: right; padding: 8px;"><strong>VAT</strong></td>
                        <td style="text-align: center; padding: 8px;">{{ $facture->tva_taux ?? 0 }}%</td>
                        <td style="text-align: right; padding: 8px;">{{ number_format($facture->tva_montant ?? 0, 2, ',', ' ') }} FCFA</td>
                    </tr>
                    <tr>
                        <td style="text-align: right; padding: 8px;"><strong>TF</strong></td>
                        <td style="text-align: center; padding: 8px;">N/A</td>
                        <td style="text-align: right; padding: 8px;">0.00</td>
                    </tr>
                    <tr style="background: #fff3cd;">
                        <td style="text-align: right; padding: 8px;"><strong>TOTAL GÉNÉRAL TVAT</strong></td>
                        <td style="text-align: center; padding: 8px;"><strong>HT + TVA</strong></td>
                        <td style="text-align: right; padding: 8px;"><strong>{{ number_format($facture->montant_ttc, 2, ',', ' ') }}<br>FCFA</strong></td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Montant en lettres -->
        <div style="background: #fff3cd; border: 2px solid #ffc107; border-radius: 8px; padding: 15px; margin-top: 20px;">
            <strong>Total Amount: 
                @php
                    $formatter = new NumberFormatter('fr', NumberFormatter::SPELLOUT);
                    $montantEnLettres = $formatter->format($facture->montant_ttc);
                @endphp
                {{ strtoupper($montantEnLettres) }} ({{ number_format($facture->montant_ttc, 0, ',', ' ') }}) Francs CFA
            </strong>
        </div>

        <!-- Notes et conditions -->
        <div style="background: #f8f9fa; border-radius: 8px; padding: 15px; margin-top: 20px;">
            <h6>Nota:</h6>
            <div class="mb-2">
                <strong>1.</strong> 70% = prefunding, 30% = balance after job completion<br>
                <strong>2.</strong> All other charges at shipowner care
            </div>
            @if($facture->notes)
                <p class="mb-2">{{ $facture->notes }}</p>
            @endif
            @if($facture->description && $facture->description !== $facture->notes)
                <p class="mb-2">{{ $facture->description }}</p>
            @endif
            <div class="mt-2">
                <strong>3.</strong> NIF: 1001722163 RCCM : TG-LFW1-2020-B13-00102
            </div>
        </div>

        <!-- Informations bancaires -->
        <div style="background: #d4edda; border: 2px solid #28a745; border-radius: 8px; padding: 15px; margin-top: 20px;">
            <h6 class="text-success mb-3"><strong>VEUILLEZ PAYER PAR VIREMENT BANCAIRE SUR LE COMPTE:</strong></h6>
            <div class="row">
                <div class="col-md-6">
                    <strong>BANK NAME:</strong> BSIC TOGO<br>
                    <strong>CODE BANK:</strong> TG133<br>
                    <strong>SWIFT code:</strong> QRBTGTG<br>
                    <strong>Code Guichet:</strong> 01001<br>
                </div>
                <div class="col-md-6">
                    <strong>Bank Account Num:</strong> 78574400501 <strong>RIB:</strong> 60<br>
                    <strong>Code IBAN:</strong> TG53TG160100778574400500192
                </div>
            </div>
        </div>

        <!-- Signature et cachet -->
        <div class="row mt-5">
            <div class="col-md-8"></div>
            <div class="col-md-4 text-center">
                <div style="border-top: 2px solid #dee2e6; padding-top: 20px; margin-top: 30px;">
                    <strong>Date, Signature et Cachet</strong>
                </div>
            </div>
        </div>

        <!-- Statut de paiement si applicable -->
        @if($facture->statut_facture === 'Payee' || $facture->statut_facture === 'Payé')
            <div class="alert alert-success mt-4" style="border: 2px solid #28a745;">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-success">✓ FACTURE PAYÉE</h6>
                        <strong>Montant payé:</strong> {{ number_format($facture->montant_paye ?? $facture->montant_ttc, 0, ',', ' ') }} FCFA
                    </div>
                    <div class="col-md-6">
                        <strong>Date de paiement:</strong> {{ $facture->updated_at->format('d/m/Y') }}<br>
                        <strong>Solde restant:</strong> {{ number_format($facture->solde_restant ?? 0, 0, ',', ' ') }} FCFA
                    </div>
                </div>
            </div>
        @elseif($facture->montant_paye > 0)
            <div class="alert alert-warning mt-4" style="border: 2px solid #ffc107;">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-warning">⚠ PAIEMENT PARTIEL</h6>
                        <strong>Montant payé:</strong> {{ number_format($facture->montant_paye, 0, ',', ' ') }} FCFA
                    </div>
                    <div class="col-md-6">
                        <strong>Montant dû:</strong> {{ number_format($facture->montant_ttc, 0, ',', ' ') }} FCFA<br>
                        <strong>Solde restant:</strong> {{ number_format($facture->solde_restant ?? ($facture->montant_ttc - $facture->montant_paye), 0, ',', ' ') }} FCFA
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>