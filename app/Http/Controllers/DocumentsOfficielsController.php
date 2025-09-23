<?php

namespace App\Http\Controllers;

use App\Models\DocumentOfficiel;
use App\Models\User; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use ZipArchive;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

// Pour PDF - choisissez l'une des options selon ce que vous avez installé
use Barryvdh\DomPDF\Facade\Pdf as PDF; // Si vous utilisez barryvdh/laravel-dompdf

class DocumentsOfficielsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $query = DocumentOfficiel::with(['employee', 'createdBy'])
                                    ->orderBy('created_at', 'desc');

            // Filtres
            if ($request->filled('type')) {
                $query->where('type', $request->type);
            }

            if ($request->filled('statut')) {
                $query->where('statut', $request->statut);
            }

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('numero_document', 'like', "%{$search}%")
                      ->orWhere('nom_beneficiaire', 'like', "%{$search}%")
                      ->orWhere('prenom_beneficiaire', 'like', "%{$search}%")
                      ->orWhere('objet', 'like', "%{$search}%");
                });
            }

            $documents = $query->paginate(15);

            return view('documents-officiels.index', compact('documents'));
        } catch (\Exception $e) {
            Log::error('Erreur dans DocumentsOfficielsController@index: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Une erreur est survenue lors du chargement des documents.');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        try {
            $type = $request->get('type', 'attestation');
            
            // Vérifier que le type est valide
            if (!in_array($type, ['attestation', 'certificat'])) {
                $type = 'attestation';
            }

            // Récupérer les employés (Users actifs)
            try {
                // Récupérer les utilisateurs actifs
                $employees = User::where('statut', 1) // ou true selon votre logique
                               ->orderBy('name')
                               ->orderBy('prenom')
                               ->get();
                
                Log::info('Employés trouvés: ' . $employees->count());
            } catch (\Exception $e) {
                // Si erreur, récupérons tous les utilisateurs
                $employees = User::orderBy('name')
                               ->orderBy('prenom')
                               ->get();
                Log::warning('Erreur lors de la récupération des employés actifs, récupération de tous: ' . $e->getMessage());
            }

            return view('documents-officiels.create', compact('type', 'employees'));
        } catch (\Exception $e) {
            Log::error('Erreur dans DocumentsOfficielsController@create: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return redirect()->route('documents-officiels.index')
                           ->with('error', 'Une erreur est survenue lors de l\'ouverture du formulaire: ' . $e->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // Validation des données
            $validated = $request->validate([
                'type' => 'required|in:attestation,certificat',
                'objet' => 'required|string|max:255',
                'employee_id' => 'nullable|exists:users,id', // Changé de employees à users
                'nom_beneficiaire' => 'required|string|max:255',
                'prenom_beneficiaire' => 'required|string|max:255',
                'date_naissance_beneficiaire' => 'nullable|date',
                'poste_beneficiaire' => 'nullable|string|max:255',
                'matricule_beneficiaire' => 'nullable|string|max:255',
                'contenu' => 'required|string',
                'date_debut' => 'nullable|date',
                'date_fin' => 'nullable|date|after_or_equal:date_debut',
                'lieu' => 'required|string|max:255',
                'responsable' => 'nullable|string|max:255',
                'poste_responsable' => 'nullable|string|max:255',
                'observations' => 'nullable|string',
                'action' => 'required|in:save,finalize'
            ]);

            // Ajouter l'utilisateur connecté
            $validated['created_by'] = Auth::id();
            $validated['statut'] = $request->action === 'finalize' ? 'finalise' : 'brouillon';
            $validated['date_emission'] = now();

            // Log pour debug
            Log::info('Données validées pour création document:', $validated);

            // Créer le document
            $document = DocumentOfficiel::create($validated);
            
            Log::info('Document créé avec succès:', ['id' => $document->id, 'numero' => $document->numero_document]);

            // Si on finalise directement, générer le PDF
            if ($request->action === 'finalize') {
                try {
                    $this->generatePDF($document);
                } catch (\Exception $e) {
                    Log::warning('Erreur génération PDF: ' . $e->getMessage());
                    // Continue sans PDF pour l'instant
                }
            }

            $message = $request->action === 'finalize' 
                ? 'Document créé et finalisé avec succès!' 
                : 'Brouillon sauvegardé avec succès!';

            return redirect()->route('documents-officiels.show', $document)
                            ->with('success', $message);

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Erreurs de validation:', $e->errors());
            return redirect()->back()
                           ->withErrors($e->errors())
                           ->withInput();
        } catch (\Exception $e) {
            Log::error('Erreur dans DocumentsOfficielsController@store: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return redirect()->back()
                           ->with('error', 'Une erreur est survenue lors de la création du document: ' . $e->getMessage())
                           ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(DocumentOfficiel $documentsOfficiel)
    {
        try {
            $documentsOfficiel->load(['employee', 'createdBy']);
            return view('documents-officiels.show', compact('documentsOfficiel'));
        } catch (\Exception $e) {
            Log::error('Erreur dans DocumentsOfficielsController@show: ' . $e->getMessage());
            return redirect()->route('documents-officiels.index')
                           ->with('error', 'Document non trouvé.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DocumentOfficiel $documentsOfficiel)
    {
        try {
            if (!$documentsOfficiel->estModifiable()) {
                return redirect()->route('documents-officiels.show', $documentsOfficiel)
                               ->with('error', 'Ce document ne peut plus être modifié.');
            }

            // Récupérer les employés avec la même logique que create
            try {
                $employees = User::where('statut', 1)
                               ->orderBy('name')
                               ->orderBy('prenom')
                               ->get();
            } catch (\Exception $e) {
                $employees = User::orderBy('name')
                               ->orderBy('prenom')
                               ->get();
            }

            return view('documents-officiels.edit', compact('documentsOfficiel', 'employees'));
        } catch (\Exception $e) {
            Log::error('Erreur dans DocumentsOfficielsController@edit: ' . $e->getMessage());
            return redirect()->route('documents-officiels.index')
                           ->with('error', 'Une erreur est survenue.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DocumentOfficiel $documentsOfficiel)
    {
        try {
            if (!$documentsOfficiel->estModifiable()) {
                return redirect()->route('documents-officiels.show', $documentsOfficiel)
                               ->with('error', 'Ce document ne peut plus être modifié.');
            }

            $validated = $request->validate([
                'objet' => 'required|string|max:255',
                'employee_id' => 'nullable|exists:users,id', // Changé de employees à users
                'nom_beneficiaire' => 'required|string|max:255',
                'prenom_beneficiaire' => 'required|string|max:255',
                'date_naissance_beneficiaire' => 'nullable|date',
                'poste_beneficiaire' => 'nullable|string|max:255',
                'matricule_beneficiaire' => 'nullable|string|max:255',
                'contenu' => 'required|string',
                'date_debut' => 'nullable|date',
                'date_fin' => 'nullable|date|after_or_equal:date_debut',
                'lieu' => 'required|string|max:255',
                'responsable' => 'nullable|string|max:255',
                'poste_responsable' => 'nullable|string|max:255',
                'observations' => 'nullable|string',
                'action' => 'required|in:save,finalize'
            ]);

            $validated['statut'] = $request->action === 'finalize' ? 'finalise' : 'brouillon';

            $documentsOfficiel->update($validated);

            // Si on finalise, générer le PDF
            if ($request->action === 'finalize') {
                try {
                    $this->generatePDF($documentsOfficiel);
                } catch (\Exception $e) {
                    Log::warning('Erreur génération PDF: ' . $e->getMessage());
                }
            }

            $message = $request->action === 'finalize' 
                ? 'Document mis à jour et finalisé avec succès!' 
                : 'Brouillon mis à jour avec succès!';

            return redirect()->route('documents-officiels.show', $documentsOfficiel)
                            ->with('success', $message);

        } catch (\Exception $e) {
            Log::error('Erreur dans DocumentsOfficielsController@update: ' . $e->getMessage());
            return redirect()->back()
                           ->with('error', 'Une erreur est survenue lors de la mise à jour.')
                           ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
public function destroy(DocumentOfficiel $documentsOfficiel)
{
    try {
        // Debug: Log des informations de base
        Log::info('Début de suppression document', [
            'document_id' => $documentsOfficiel->id,
            'numero' => $documentsOfficiel->numero_document,
            'statut' => $documentsOfficiel->statut,
            'user_id' => Auth::id()
        ]);

        // Vérifier les permissions de suppression
        if ($documentsOfficiel->statut === 'envoye') {
            Log::warning('Tentative suppression document envoyé', [
                'document_id' => $documentsOfficiel->id
            ]);
            
            return redirect()->route('documents-officiels.index')
                           ->with('error', 'Impossible de supprimer un document déjà envoyé.');
        }

        // Sauvegarder les informations avant suppression
        $numeroDocument = $documentsOfficiel->numero_document;
        $typeDocument = $documentsOfficiel->type_formatte;
        $fichierPath = $documentsOfficiel->fichier;

        // Supprimer le fichier PDF s'il existe
        if ($fichierPath) {
            try {
                Log::info('Tentative suppression fichier', ['fichier' => $fichierPath]);
                
                // Vérifier plusieurs chemins possibles
                $paths = [
                    $fichierPath,
                    'public/' . $fichierPath,
                    'documents/' . basename($fichierPath)
                ];

                foreach ($paths as $path) {
                    if (Storage::disk('public')->exists($path)) {
                        Storage::disk('public')->delete($path);
                        Log::info('Fichier supprimé', ['path' => $path]);
                        break;
                    }
                }
                
                // Alternative: supprimer directement du système de fichiers
                $fullPath = storage_path('app/public/' . $fichierPath);
                if (file_exists($fullPath)) {
                    unlink($fullPath);
                    Log::info('Fichier supprimé directement', ['path' => $fullPath]);
                }
                
            } catch (\Exception $e) {
                Log::warning('Erreur suppression fichier: ' . $e->getMessage(), [
                    'fichier' => $fichierPath,
                    'error' => $e->getMessage()
                ]);
                // Continue même si le fichier ne peut pas être supprimé
            }
        }

        // Supprimer le document de la base de données
        $documentsOfficiel->delete();

        Log::info('Document supprimé avec succès', [
            'numero' => $numeroDocument,
            'type' => $typeDocument,
            'deleted_by' => Auth::id()
        ]);

        // Redirection avec message de succès
        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Le {$typeDocument} N° {$numeroDocument} a été supprimé avec succès."
            ]);
        }

        return redirect()->route('documents-officiels.index')
                        ->with('success', "Le {$typeDocument} N° {$numeroDocument} a été supprimé avec succès.");

    } catch (\Exception $e) {
        Log::error('Erreur dans destroy: ' . $e->getMessage(), [
            'document_id' => $documentsOfficiel->id ?? null,
            'user_id' => Auth::id(),
            'stack_trace' => $e->getTraceAsString()
        ]);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => false,
                'error' => 'Une erreur est survenue lors de la suppression: ' . $e->getMessage()
            ], 500);
        }

        return redirect()->back()
                       ->with('error', 'Une erreur est survenue lors de la suppression: ' . $e->getMessage());
    }
}

    /**
     * Dupliquer un document
     */
    public function duplicate(DocumentOfficiel $documentsOfficiel)
    {
        try {
            $newDocument = $documentsOfficiel->replicate([
                'numero_document',
                'fichier',
                'created_at',
                'updated_at'
            ]);
            
            $newDocument->statut = 'brouillon';
            $newDocument->created_by = Auth::id();
            $newDocument->date_emission = now();
            $newDocument->save();

            return redirect()->route('documents-officiels.edit', $newDocument)
                            ->with('success', 'Document dupliqué avec succès!');
        } catch (\Exception $e) {
            Log::error('Erreur dans DocumentsOfficielsController@duplicate: ' . $e->getMessage());
            return redirect()->back()
                           ->with('error', 'Une erreur est survenue lors de la duplication.');
        }
    }

    /**
     * Finaliser un document
     */
    public function finalize(DocumentOfficiel $document)
    {
        try {
            if (!$document->estModifiable()) {
                return response()->json(['error' => 'Ce document ne peut plus être modifié.'], 400);
            }

            $document->update(['statut' => 'finalise']);

            // Générer le PDF
            try {
                $this->generatePDF($document);
            } catch (\Exception $e) {
                Log::warning('Erreur génération PDF: ' . $e->getMessage());
            }

            return response()->json(['success' => true, 'message' => 'Document finalisé avec succès!']);
        } catch (\Exception $e) {
            Log::error('Erreur finalize: ' . $e->getMessage());
            return response()->json(['error' => 'Une erreur est survenue.'], 500);
        }
    }

    /**
     * Marquer comme envoyé
     */
    public function markAsSent(DocumentOfficiel $document)
    {
        try {
            if (!$document->estFinalise()) {
                return response()->json(['error' => 'Le document doit être finalisé avant d\'être envoyé.'], 400);
            }

            $document->update(['statut' => 'envoye']);

            return response()->json(['success' => true, 'message' => 'Document marqué comme envoyé!']);
        } catch (\Exception $e) {
            Log::error('Erreur markAsSent: ' . $e->getMessage());
            return response()->json(['error' => 'Une erreur est survenue.'], 500);
        }
    }

  public function download(DocumentOfficiel $documentsOfficiel)
    {
        try {
            Log::info('Tentative de téléchargement', [
                'document_id' => $documentsOfficiel->id,
                'statut' => $documentsOfficiel->statut,
                'user_id' => Auth::id()
            ]);

            // Vérifier que le document est finalisé
            if (!$documentsOfficiel->estFinalise()) {
                Log::warning('Tentative de téléchargement document non finalisé', [
                    'document_id' => $documentsOfficiel->id,
                    'statut' => $documentsOfficiel->statut
                ]);
                
                return redirect()->route('documents-officiels.show', $documentsOfficiel)
                               ->with('error', 'Le document doit être finalisé pour être téléchargé.');
            }

            // Générer le PDF directement
            $pdf = $this->generatePDFContent($documentsOfficiel);
            
            // Nom du fichier sécurisé
            $fileName = sprintf(
                '%s_%s_%s.pdf',
                ucfirst($documentsOfficiel->type),
                $documentsOfficiel->numero_document,
                preg_replace('/[^A-Za-z0-9]/', '_', $documentsOfficiel->nom_beneficiaire)
            );

            Log::info('PDF généré avec succès pour téléchargement', [
                'document_id' => $documentsOfficiel->id,
                'filename' => $fileName
            ]);
            
            // Télécharger directement le PDF
            return $pdf->download($fileName);

        } catch (\Exception $e) {
            Log::error('Erreur download: ' . $e->getMessage(), [
                'document_id' => $documentsOfficiel->id ?? null,
                'user_id' => Auth::id(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->route('documents-officiels.show', $documentsOfficiel)
                           ->with('error', 'Erreur lors du téléchargement: ' . $e->getMessage());
        }
    }

    /**
     * CORRECTION 3: Prévisualiser le document PDF - Version corrigée
     */
    public function preview(DocumentOfficiel $documentsOfficiel)
    {
        try {
            Log::info('Tentative de prévisualisation', [
                'document_id' => $documentsOfficiel->id,
                'statut' => $documentsOfficiel->statut
            ]);

            // Vérifier que le document existe et peut être prévisualisé
            if (!$documentsOfficiel) {
                throw new \Exception('Document non trouvé');
            }

            // Générer le PDF
            $pdf = $this->generatePDFContent($documentsOfficiel);
            
            // Nom du fichier pour l'aperçu
            $fileName = sprintf(
                'Apercu_%s_%s.pdf',
                ucfirst($documentsOfficiel->type),
                $documentsOfficiel->numero_document
            );

            Log::info('PDF généré avec succès pour prévisualisation', [
                'document_id' => $documentsOfficiel->id,
                'filename' => $fileName
            ]);

            // Afficher le PDF dans le navigateur (stream au lieu de download)
            return $pdf->stream($fileName);

        } catch (\Exception $e) {
            Log::error('Erreur preview: ' . $e->getMessage(), [
                'document_id' => $documentsOfficiel->id ?? null,
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->route('documents-officiels.show', $documentsOfficiel)
                           ->with('error', 'Erreur lors de la génération de l\'aperçu: ' . $e->getMessage());
        }
    }

   private function generatePDFContent(DocumentOfficiel $document)
{
    try {
        // CORRECTION: Changez le nom du template ici
        $templatePath = resource_path('views/documents-officiels/pdf-template.blade.php');
        if (!file_exists($templatePath)) {
            throw new \Exception("Template PDF non trouvé: {$templatePath}");
        }

        // Préparer les données pour le PDF
        $entreprise = [
            'nom' => config('app.company_name', 'Mon Entreprise Maritime'),
            'adresse' => config('app.company_address', '123 Rue du Port, Dakar'),
            'telephone' => config('app.company_phone', '+221 XX XXX XX XX'),
            'email' => config('app.company_email', 'contact@maritime.sn'),
        ];

        $dateEmission = $document->date_emission 
            ? $document->date_emission->format('d/m/Y') 
            : now()->format('d/m/Y');

        // CORRECTION: Changez le nom de la vue ici
        $pdf = PDF::loadView('documents-officiels.pdf-template', [
            'documentsOfficiel' => $document,
            'document' => $document,
            'entreprise' => $entreprise,
            'dateEmission' => $dateEmission
        ]);
        
        // Configuration du PDF
        $pdf->setPaper('A4', 'portrait');
        $pdf->setOptions([
            'defaultFont' => 'DejaVu Sans',
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => false,
            'isPhpEnabled' => false,
        ]);

        return $pdf;

    } catch (\Exception $e) {
        Log::error('Erreur génération PDF content: ' . $e->getMessage());
        throw $e;
    }
}

// CORRECTION: Aussi dans la méthode bulkDownload
public function bulkDownload(Request $request)
{
    // ... code existant ...

    foreach ($documents as $document) {
        try {
            $dateEmission = $document->date_emission 
                ? $document->date_emission->format('d/m/Y') 
                : now()->format('d/m/Y');

            // CORRECTION: Changez aussi ici
            $pdf = PDF::loadView('documents-officiels.pdf-template', [
                'document' => $document,
                'documentsOfficiel' => $document,
                'entreprise' => $entreprise,
                'dateEmission' => $dateEmission
            ]);

            $pdf->setPaper('A4', 'portrait');
            
            // ... reste du code
        } catch (\Exception $e) {
            // ... gestion erreur
        }
    }
}

// CORRECTION: Et dans la méthode de test aussi
public function testPdf(DocumentOfficiel $documentsOfficiel)
{
    try {
        $entreprise = [
            'nom' => 'TEST Entreprise Maritime',
            'adresse' => 'TEST Adresse',
            'telephone' => 'TEST Tel',
            'email' => 'test@email.com',
        ];

        // CORRECTION: Changez le nom de la vue ici aussi
        $html = view('documents-officiels.pdf-template', [
            'document' => $documentsOfficiel,
            'documentsOfficiel' => $documentsOfficiel,
            'entreprise' => $entreprise,
            'dateEmission' => now()->format('d/m/Y')
        ])->render();

        return response($html)->header('Content-Type', 'text/html');

    } catch (\Exception $e) {
        return response('Erreur template: ' . $e->getMessage() . '<br>Trace: ' . nl2br($e->getTraceAsString()));
    }
}

/**
 * Suppression en lot de documents
 */
public function bulkDestroy(Request $request)
{
    try {
        $ids = $request->input('ids', []);
        
        if (empty($ids)) {
            return response()->json(['error' => 'Aucun document sélectionné'], 400);
        }

        // Récupérer les documents autorisés à la suppression
        $documents = DocumentOfficiel::whereIn('id', $ids)
                                   ->where('statut', '!=', 'envoye')
                                   ->get();

        $deletedCount = 0;
        $errors = [];

        foreach ($documents as $document) {
            try {
                // Supprimer le fichier PDF s'il existe
                if ($document->fichier && Storage::disk('public')->exists($document->fichier)) {
                    Storage::disk('public')->delete($document->fichier);
                }

                $document->delete();
                $deletedCount++;

            } catch (\Exception $e) {
                $errors[] = "Erreur pour le document {$document->numero_document}: {$e->getMessage()}";
                Log::error('Erreur suppression document en lot', [
                    'document_id' => $document->id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        Log::info('Suppression en lot effectuée', [
            'user_id' => Auth::id(),
            'deleted_count' => $deletedCount,
            'errors_count' => count($errors)
        ]);

        $message = "{$deletedCount} document(s) supprimé(s) avec succès";
        if (!empty($errors)) {
            $message .= ". Erreurs: " . implode(', ', $errors);
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'deleted_count' => $deletedCount,
            'errors' => $errors
        ]);

    } catch (\Exception $e) {
        Log::error('Erreur suppression en lot: ' . $e->getMessage());
        return response()->json(['error' => 'Erreur lors de la suppression'], 500);
    }
}

/**
 * Afficher le statut d'un téléchargement
 */
public function downloadStatus(DocumentOfficiel $documentsOfficiel)
{
    try {
        $status = [
            'can_download' => $documentsOfficiel->estFinalise(),
            'file_exists' => false,
            'file_size' => null,
            'last_generated' => null
        ];

        if ($documentsOfficiel->fichier) {
            $filePath = storage_path('app/public/' . $documentsOfficiel->fichier);
            if (file_exists($filePath)) {
                $status['file_exists'] = true;
                $status['file_size'] = filesize($filePath);
                $status['last_generated'] = filemtime($filePath);
            }
        }

        return response()->json($status);

    } catch (\Exception $e) {
        Log::error('Erreur statut téléchargement: ' . $e->getMessage());
        return response()->json(['error' => 'Erreur lors de la vérification'], 500);
    }
}

private function generatePDF(DocumentOfficiel $document)
{
    try {
        // Utiliser la méthode commune pour générer le PDF
        $pdf = $this->generatePDFContent($document);
        
        // Nom du fichier
        $fileName = $document->type . '_' . $document->numero_document . '.pdf';
        
        // Créer le dossier s'il n'existe pas
        if (!Storage::disk('public')->exists('documents')) {
            Storage::disk('public')->makeDirectory('documents');
        }
        
        // Sauvegarder dans storage/app/public/documents
        $filePath = 'documents/' . $fileName;
        Storage::disk('public')->put($filePath, $pdf->output());
        
        // Mettre à jour le document avec le chemin du fichier
        $document->update(['fichier' => $filePath]);
        
        Log::info("PDF généré avec succès pour le document {$document->numero_document}");
        return true;
    } catch (\Exception $e) {
        Log::error('Erreur génération PDF: ' . $e->getMessage());
        throw $e;
    }
}
}