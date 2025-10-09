<?php

namespace App\Http\Controllers;

use App\Models\CourrierSortant;
use App\Mail\CourrierSent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;

class CourrierNormalController extends Controller
{
    /**
     * Afficher la liste des courriers normaux
     */
    public function index(Request $request)
    {
        $query = CourrierSortant::query()->latest();

        // Filtres
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        if ($request->has('template_type') && $request->template_type !== '') {
            $query->where('template_type', $request->template_type);
        }

if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('reference_number', 'like', "%{$search}%")
                  ->orWhere('to_name', 'like', "%{$search}%")
                  ->orWhere('to_vessel', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('from', 'like', "%{$search}%");
            });
        }

if ($request->has('date_debut') && $request->date_debut !== '') {
            $query->whereDate('letter_date', '>=', $request->date_debut);
        }

        if ($request->has('date_fin') && $request->date_fin !== '') {
            $query->whereDate('letter_date', '<=', $request->date_fin);
        }

        $courriers = $query->paginate(15);

        // Statistiques
        $stats = [
    'total' => CourrierSortant::count(),
            'brouillons' => CourrierSortant::where('status', 'draft')->count(),
            'envoyes' => CourrierSortant::where('status', 'sent')->count(),
            'protestations' => CourrierSortant::where('template_type', 'letter_of_protest')->count(),
        ];

        return view('courriers-normaux.index', compact('courriers', 'stats'));
    }

    /**
     * Afficher le formulaire de création
     */
    public function create(Request $request)
    {
        $template = $request->get('template', 'letter_of_protest');

        // Valeurs par défaut selon le template
        $defaults = $this->getTemplateDefaults($template);

        // Générer le numéro de référence
        $referenceNumber = CourrierSortant::generateReferenceNumber();

        // Options pour les champs
        $salutations = [
            'Dear Captain,' => 'Dear Captain,',
            'Dear Sir,' => 'Dear Sir,',
            'Dear Madam,' => 'Dear Madam,',
            'Dear Sir/Madam,' => 'Dear Sir/Madam,',
            'To Whom It May Concern,' => 'To Whom It May Concern,',
        ];

        $titles = [
            'Master' => 'Master',
            'Chief Engineer' => 'Chief Engineer',
            'Chief Officer' => 'Chief Officer',
            'Owner' => 'Owner',
            'Operator' => 'Operator',
            'Manager' => 'Manager',
        ];

        return view('courriers-normaux.create', compact('template', 'defaults', 'salutations', 'titles', 'referenceNumber'));
    }

    /**
     * Enregistrer un nouveau courrier
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'from' => 'required|string|max:255',
            'on_behalf_of_receivers' => 'required|string|max:255',
            'to_name' => 'required|string|max:255',
            'to_vessel' => 'nullable|string|max:255',
            'to_title' => 'required|string|max:255',
            'recipient_email' => 'nullable|email|max:255',
            'subject' => 'required|string|max:500',
            'body' => 'required|string',
            'place' => 'required|string|max:255',
            'letter_date' => 'required|date',
            'salutation' => 'required|string|max:100',
            'signed_by' => 'required|string|max:255',
            'signed_title' => 'required|string|max:255',
            'signed_on_behalf_of' => 'nullable|string|max:255',
            'status' => 'required|in:draft,sent',
            'template_type' => 'required|string',
            'template_data' => 'nullable|array',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240', // 10MB max
        ]);

        // Générer le numéro de référence
        $validated['reference_number'] = CourrierSortant::generateReferenceNumber();

        // Gérer les pièces jointes
        if ($request->hasFile('attachments')) {
            $attachments = [];
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('courriers/attachments', 'public');
                $attachments[] = [
                    'name' => $file->getClientOriginalName(),
            'path' => $path,
                    'size' => $file->getSize(),
                    'type' => $file->getMimeType(),
                ];
            }
            $validated['attachments'] = $attachments;
        }

        $courrier = CourrierSortant::create($validated);

        // Si le statut est "sent", marquer comme envoyé
        if ($validated['status'] === 'sent') {
            $this->markAsSent($courrier);
        }


       return redirect()
            ->route('courriers-normaux.show', $courrier)
            ->with('success', 'Courrier créé avec succès. Référence: ' . $courrier->reference_number);
    }

    /**
     * Afficher un courrier
     */
    public function show(CourrierSortant $courriersNormaux)
    {
        return view('courriers-normaux.show', compact('courriersNormaux'));
    }

    /**
     * Afficher le formulaire d'édition
     */
    public function edit(CourrierSortant $courriersNormaux)
    {
        $salutations = [
            'Dear Captain,' => 'Dear Captain,',
            'Dear Sir,' => 'Dear Sir,',
            'Dear Madam,' => 'Dear Madam,',
            'Dear Sir/Madam,' => 'Dear Sir/Madam,',
            'To Whom It May Concern,' => 'To Whom It May Concern,',
        ];

        $titles = [
            'Master' => 'Master',
            'Chief Engineer' => 'Chief Engineer',
            'Chief Officer' => 'Chief Officer',
            'Owner' => 'Owner',
            'Operator' => 'Operator',
            'Manager' => 'Manager',
        ];

        return view('courriers-normaux.edit', compact('courriersNormaux', 'salutations', 'titles'));
    }

    /**
     * Mettre à jour un courrier
     */
    public function update(Request $request, CourrierSortant $courriersNormaux)
    {
        $validated = $request->validate([
            'from' => 'required|string|max:255',
            'on_behalf_of_receivers' => 'required|string|max:255',
            'to_name' => 'required|string|max:255',
            'to_vessel' => 'nullable|string|max:255',
            'to_title' => 'required|string|max:255',
            'recipient_email' => 'nullable|email|max:255',
            'subject' => 'required|string|max:500',
            'body' => 'required|string',
            'place' => 'required|string|max:255',
            'letter_date' => 'required|date',
            'salutation' => 'required|string|max:100',
            'signed_by' => 'required|string|max:255',
            'signed_title' => 'required|string|max:255',
            'signed_on_behalf_of' => 'nullable|string|max:255',
            'status' => 'required|in:draft,sent',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        // Gérer les nouvelles pièces jointes
        if ($request->hasFile('attachments')) {
            $existingAttachments = $courriersNormaux->attachments ?? [];
            $newAttachments = [];

            foreach ($request->file('attachments') as $file) {
                $path = $file->store('courriers/attachments', 'public');
                $newAttachments[] = [
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'size' => $file->getSize(),
                    'type' => $file->getMimeType(),
                ];
            }

            $validated['attachments'] = array_merge($existingAttachments, $newAttachments);
        }

        $courriersNormaux->update($validated);

        // Si le statut est "sent", marquer comme envoyé
        if ($validated['status'] === 'sent' && $courriersNormaux->status !== 'sent') {
            $this->markAsSent($courriersNormaux);
        }

        return redirect()
            ->route('courriers-normaux.show', $courriersNormaux)
            ->with('success', 'Courrier mis à jour avec succès.');
    }

    /**
     * Supprimer un courrier
     */
    public function destroy(CourrierSortant $courriersNormaux)
    {
        // Supprimer les pièces jointes du stockage
        if ($courriersNormaux->attachments) {
            foreach ($courriersNormaux->attachments as $attachment) {
                Storage::disk('public')->delete($attachment['path']);
            }
        }

        $courriersNormaux->delete();

        return redirect()
            ->route('courriers-normaux.index')
            ->with('success', 'Courrier supprimé avec succès.');
    }

    /**
     * Envoyer un courrier (changer le statut de brouillon à envoyé)
     */
    public function send(CourrierSortant $courriersNormaux)
    {
        if ($courriersNormaux->status === 'draft') {
            $this->markAsSent($courriersNormaux);

            return redirect()
                ->route('courriers-normaux.index')
                ->with('success', 'Courrier envoyé avec succès.');
        }

        return redirect()
            ->route('courriers-normaux.index')
            ->with('error', 'Ce courrier a déjà été envoyé.');
    }

    /**
     * Générer le PDF du courrier
     */
    public function generatePdf(CourrierSortant $courriersNormaux)
    {
        $safeName = str_replace(['/', '\\', ':', '*', '?', '"', '<', '>', '|', ' '], '-', $courriersNormaux->reference_number);

        $pdf = Pdf::loadView('courriers-normaux.pdf', compact('courriersNormaux'))
                  ->setPaper('a4', 'portrait');

        return $pdf->download('courrier-' . $safeName . '.pdf');
    }

    /**
     * Prévisualiser le courrier
     */
    public function preview(CourrierSortant $courriersNormaux)
    {
        return view('courriers-normaux.preview', compact('courriersNormaux'));
    }

    /**
     * Obtenir les valeurs par défaut selon le template
     */
    private function getTemplateDefaults($template)
    {
        $commonDefaults = [
            'from' => 'Marine Intelligency & Trade S.A.S.',
            'place' => 'Lomé Port',
            'signed_by' => 'Capt. Tchaa PADASSE, Ph.D.',
            'signed_title' => 'Marine Intelligency & Trade S.A.S.',
        ];

        switch ($template) {
            case 'letter_of_protest':
                return array_merge($commonDefaults, [
                    'on_behalf_of_receivers' => 'CIMFASO S.A.',
                    'salutation' => 'Dear Captain,',
                    'signed_on_behalf_of' => 'CIMCO S.A. & CIMFASO S.A.',
                    'subject' => 'Crane breakdowns causing operational delays and financial loss',
                    'body' => "We, Marine Intelligency & Trade S.A.S., acting on behalf of our principals CIMFASSO, hereby lodge this Letter of Protest against your vessel regarding the unjustified delays suffered during the discharging operations at Lomé Port.\n\nStatement of Facts:\n• Since [DATE] at [TIME] LT, Crane No. 2 has been out of service due to mechanical failure.\n• Additional stoppages have also occurred with Cranes No. 1, 3 and 4, but the prolonged breakdown of Crane No. 2 has had a major impact on the cargo operations.\n\nAs a direct result, the cargo operations have been significantly delayed, causing prejudice to our receivers CIMFASSO and disturbing the logistics chain ashore. The estimated financial loss resulting from these delays amounts to 1,750 USD per hour.\n\nWe therefore hold the Owners and Operators fully responsible for all time lost and all consequences arising from these delays. All rights are reserved to claim for damages, expenses and demurrage incurred due to the vessel's failure to maintain her cargo gear in proper working condition.\n\nKindly acknowledge receipt of this Letter of Protest by countersigning and returning one copy to us.\n\nYours faithfully,",
                ]);

            case 'inspection_request':
                return array_merge($commonDefaults, [
                    'on_behalf_of_receivers' => '',
                    'salutation' => 'Dear Sir/Madam,',
                    'signed_on_behalf_of' => '',
                    'signed_title' => 'Chief Inspector',
                    'subject' => 'REQUEST FOR CARGO INSPECTION',
                    'body' => "We hereby request your authorization to conduct a cargo inspection on board M/V [VESSEL_NAME].\n\nThe inspection will cover the following:\n- Cargo condition assessment\n- Quantity verification\n- Documentation review\n- Sampling if necessary\n\nDetails of the inspection:\n- Proposed date: [DATE]\n- Estimated duration: [DURATION]\n- Inspector(s): [NAMES]\n\nWe kindly request your cooperation to facilitate this inspection.\n\nPlease confirm your availability and any specific requirements.\n\nThank you for your assistance.",
                ]);

            case 'incident_report':
                return array_merge($commonDefaults, [
                    'on_behalf_of_receivers' => '',
                    'salutation' => 'To Whom It May Concern,',
                    'signed_on_behalf_of' => '',
                    'signed_title' => 'Safety Officer',
                    'subject' => 'INCIDENT REPORT - [INCIDENT TYPE]',
                    'body' => "We hereby report an incident that occurred on [DATE] at [TIME] during [OPERATION].\n\nINCIDENT DETAILS:\n- Vessel: M/V [VESSEL_NAME]\n- Location: [LOCATION]\n- Date/Time: [DATE/TIME]\n- Type of incident: [TYPE]\n\nDESCRIPTION:\n[Detailed description of what happened]\n\nIMMEDIATE ACTIONS TAKEN:\n1. [Action 1]\n2. [Action 2]\n3. [Action 3]\n\nCONSEQUENCES:\n- Material damage: [YES/NO - Details]\n- Personal injury: [YES/NO - Details]\n- Cargo affected: [YES/NO - Details]\n\nWITNESSES:\n- [Name 1, Function]\n- [Name 2, Function]\n\nRECOMMENDATIONS:\n[Recommendations to prevent future incidents]\n\nThis report is made in accordance with maritime regulations and safety protocols.\n\nFor any additional information, please contact us.",
                ]);

            case 'compliance_certificate':
                return array_merge($commonDefaults, [
                    'on_behalf_of_receivers' => '',
                    'salutation' => 'To Whom It May Concern,',
                    'signed_on_behalf_of' => '',
                    'signed_title' => 'Chief Certifying Officer',
                    'subject' => 'CERTIFICATE OF COMPLIANCE',
                    'body' => "This is to certify that the following has been inspected and found to be in compliance with the applicable standards and regulations:\n\nVESSEL INFORMATION:\n- Vessel Name: M/V [VESSEL_NAME]\n- IMO Number: [IMO]\n- Flag: [FLAG]\n- Classification: [CLASS]\n\nINSPECTION DETAILS:\n- Inspection Date: [DATE]\n- Inspection Type: [TYPE]\n- Inspector: [NAME]\n- Certification Standard: [STANDARD]\n\nSCOPE OF INSPECTION:\n1. [Item 1]\n2. [Item 2]\n3. [Item 3]\n\nFINDINGS:\nAll inspected items are found to be in compliance with the requirements of [STANDARD/REGULATION].\n\nVALIDITY:\nThis certificate is valid until [DATE] or until further notice.\n\nCERTIFICATE NUMBER: MIT/COC/[NUMBER]/[YEAR]\n\nThis certificate is issued in accordance with our recognition as a RECOGNISED SECURITY ORGANISM (RSO).",
                ]);

            case 'non_compliance_notice':
                return array_merge($commonDefaults, [
                    'on_behalf_of_receivers' => '',
                    'salutation' => 'Dear Captain,',
                    'signed_on_behalf_of' => '',
                    'signed_title' => 'Lead Inspector',
                    'subject' => 'NON-COMPLIANCE NOTICE',
                    'body' => "Following our inspection conducted on [DATE] aboard M/V [VESSEL_NAME], we hereby notify you of the following non-conformities:\n\nNON-CONFORMITY #1:\n- Category: [CATEGORY]\n- Description: [DESCRIPTION]\n- Regulation reference: [REFERENCE]\n- Severity: [MAJOR/MINOR]\n\nNON-CONFORMITY #2:\n- Category: [CATEGORY]\n- Description: [DESCRIPTION]\n- Regulation reference: [REFERENCE]\n- Severity: [MAJOR/MINOR]\n\nREQUIRED CORRECTIVE ACTIONS:\n1. [Action 1] - Deadline: [DATE]\n2. [Action 2] - Deadline: [DATE]\n3. [Action 3] - Deadline: [DATE]\n\nCONSEQUENCES:\nFailure to address these non-conformities within the specified timeframe may result in:\n- Suspension of operations\n- Detention of vessel\n- Notification to relevant authorities\n- Additional inspection costs\n\nVERIFICATION:\nA follow-up inspection will be conducted on [DATE] to verify that corrective actions have been implemented.\n\nPlease acknowledge receipt of this notice and confirm your action plan.",
                ]);

            case 'quotation_request':
                return array_merge($commonDefaults, [
                    'on_behalf_of_receivers' => '',
                    'salutation' => 'Dear Sir/Madam,',
                    'signed_on_behalf_of' => '',
                    'signed_title' => 'Procurement Manager',
                    'subject' => 'REQUEST FOR QUOTATION',
                    'body' => "We are pleased to request a quotation for the following services:\n\nPROJECT INFORMATION:\n- Project Name: [PROJECT]\n- Client: [CLIENT]\n- Location: [LOCATION]\n- Expected timeline: [TIMELINE]\n\nSERVICES REQUIRED:\n1. [Service 1] - Quantity: [QTY]\n2. [Service 2] - Quantity: [QTY]\n3. [Service 3] - Quantity: [QTY]\n\nSPECIFICATIONS:\n[Detailed specifications or requirements]\n\nREQUIRED INFORMATION:\nPlease provide the following in your quotation:\n- Unit prices and total cost\n- Delivery/execution timeline\n- Payment terms\n- Validity period of the quotation\n- Terms and conditions\n\nSUBMISSION:\nPlease submit your quotation no later than [DATE] to:\nEmail: [EMAIL]\nReference: RFQ-MIT-[NUMBER]-[YEAR]\n\nWe reserve the right to accept or reject any quotation without obligation to provide reasons.\n\nThank you for your interest in working with us.",
                ]);

            case 'purchase_order':
                return array_merge($commonDefaults, [
                    'on_behalf_of_receivers' => '',
                    'salutation' => 'Dear Supplier,',
                    'signed_on_behalf_of' => '',
                    'signed_title' => 'Procurement Manager',
                    'subject' => 'PURCHASE ORDER N° MIT-PO-[NUMBER]-[YEAR]',
                    'body' => "Please accept this as our official Purchase Order for the following:\n\nPURCHASE ORDER DETAILS:\nPO Number: MIT-PO-[NUMBER]-[YEAR]\nDate: [DATE]\nSupplier Reference: [REF]\n\nDELIVERY ADDRESS:\nMarine Intelligence & Trade S.A.S.\n[ADDRESS]\n[CITY, COUNTRY]\n\nITEMS ORDERED:\n1. [Description] - Qty: [QTY] - Unit Price: [PRICE] - Total: [TOTAL]\n2. [Description] - Qty: [QTY] - Unit Price: [PRICE] - Total: [TOTAL]\n3. [Description] - Qty: [QTY] - Unit Price: [PRICE] - Total: [TOTAL]\n\nSUBTOTAL: [AMOUNT]\nTAX (VAT): [AMOUNT]\nTOTAL: [AMOUNT]\n\nDELIVERY TERMS:\n- Required delivery date: [DATE]\n- Delivery method: [METHOD]\n- Incoterms: [TERMS]\n\nPAYMENT TERMS:\n[Payment terms details]\n\nPlease acknowledge receipt of this purchase order and confirm the delivery schedule.\n\nAll items must comply with the specifications agreed upon in quotation [REF].",
                ]);

            case 'delay_notice':
                return array_merge($commonDefaults, [
                    'on_behalf_of_receivers' => '',
                    'salutation' => 'Dear Sir/Madam,',
                    'signed_on_behalf_of' => '',
                    'signed_title' => 'Operations Manager',
                    'subject' => 'DELAY NOTICE - M/V [VESSEL_NAME]',
                    'body' => "We hereby notify you of a delay in the following operation:\n\nOPERATION DETAILS:\n- Vessel: M/V [VESSEL_NAME]\n- Original Schedule: [ORIGINAL_DATE]\n- Revised Schedule: [NEW_DATE]\n- Delay: [DURATION]\n\nREASON FOR DELAY:\n[Detailed explanation of the cause of delay]\n\nIMPACT:\nThis delay affects:\n- [Impact 1]\n- [Impact 2]\n- [Impact 3]\n\nACTIONS TAKEN:\nTo minimize the impact, we have taken the following measures:\n1. [Action 1]\n2. [Action 2]\n3. [Action 3]\n\nREVISED TIMELINE:\n- [Milestone 1]: [NEW_DATE]\n- [Milestone 2]: [NEW_DATE]\n- [Completion]: [NEW_DATE]\n\nWe apologize for any inconvenience caused and assure you of our commitment to completing the operation as soon as possible.\n\nPlease contact us if you have any questions or require additional information.",
                ]);

            case 'meeting_invitation':
                return array_merge($commonDefaults, [
                    'on_behalf_of_receivers' => '',
                    'salutation' => 'Dear Colleagues,',
                    'signed_on_behalf_of' => '',
                    'signed_title' => 'Project Manager',
                    'subject' => 'MEETING INVITATION - [MEETING_TOPIC]',
                    'body' => "You are cordially invited to attend the following meeting:\n\nMEETING DETAILS:\n- Subject: [MEETING_TOPIC]\n- Date: [DATE]\n- Time: [TIME] (Local time)\n- Duration: [DURATION]\n- Location: [LOCATION/PLATFORM]\n\nAGENDA:\n1. [Agenda item 1]\n2. [Agenda item 2]\n3. [Agenda item 3]\n4. Q&A session\n5. Next steps and action items\n\nATTENDEES:\n- [Name 1, Title]\n- [Name 2, Title]\n- [Name 3, Title]\n\nPREPARATION:\nPlease review the following documents before the meeting:\n- [Document 1]\n- [Document 2]\n\nRSVP:\nPlease confirm your attendance by [DATE] to [EMAIL]\n\nIf you have any items to add to the agenda, please send them no later than [DATE].\n\nLooking forward to your participation.",
                ]);

            case 'service_certificate':
                return array_merge($commonDefaults, [
                    'on_behalf_of_receivers' => '',
                    'salutation' => 'To Whom It May Concern,',
                    'signed_on_behalf_of' => '',
                    'signed_title' => 'General Manager',
                    'subject' => 'CERTIFICATE OF SERVICE',
                    'body' => "This is to certify that Marine Intelligence & Trade S.A.S. has successfully completed the following service:\n\nCLIENT INFORMATION:\n- Client Name: [CLIENT_NAME]\n- Contract Reference: [CONTRACT_REF]\n- Service Period: From [START_DATE] to [END_DATE]\n\nSERVICES PROVIDED:\n1. [Service 1]\n   - Description: [DETAILS]\n   - Completion Date: [DATE]\n\n2. [Service 2]\n   - Description: [DETAILS]\n   - Completion Date: [DATE]\n\nPERFORMANCE:\nAll services were performed in accordance with:\n- Contract terms and conditions\n- Applicable industry standards\n- Safety and quality requirements\n- Regulatory compliance\n\nRESULTS:\n- Deliverables: [LIST]\n- Quality standards met: [YES/NO]\n- Client satisfaction: [RATING]\n\nPERSONNEL INVOLVED:\n- Project Manager: [NAME]\n- Lead Inspector: [NAME]\n- Technical Team: [NAMES]\n\nThis certificate is issued at the request of [CLIENT_NAME] for their official records.\n\nCertificate Number: MIT/COS/[NUMBER]/[YEAR]\nIssue Date: [DATE]",
                ]);

            case 'official_letter':
                return array_merge($commonDefaults, [
                    'on_behalf_of_receivers' => '',
                    'salutation' => 'Dear Sir,',
                    'signed_on_behalf_of' => '',
                    'subject' => '',
                    'body' => "We write to inform you of the following:\n\n[CONTENU DE LA LETTRE]\n\nPlease acknowledge receipt of this letter.\n\nYours faithfully,",
                ]);

            default:
                return [
                    'from' => '',
                    'on_behalf_of_receivers' => '',
                    'place' => '',
                    'salutation' => 'Dear Sir,',
                    'signed_by' => '',
                    'signed_title' => '',
                    'signed_on_behalf_of' => '',
                    'subject' => '',
                    'body' => '',
                ];
        }
    }

    /**
     * Marquer un courrier comme envoyé
     */
    private function markAsSent(CourrierSortant $courrier)
    {
        $courrier->update(['status' => 'sent']);

        // Générer le PDF du courrier
        $pdf = Pdf::loadView('courriers-normaux.pdf', ['courrier' => $courrier]);
        $pdfPath = 'courriers/pdfs/' . $courrier->reference_number . '.pdf';
        Storage::put('public/' . $pdfPath, $pdf->output());

        // Mettre à jour le chemin du PDF
        $courrier->update(['pdf_path' => $pdfPath]);

        // Envoyer l'email si l'adresse email est fournie
        if ($courrier->recipient_email) {
            try {
                Mail::to($courrier->recipient_email)->send(new CourrierSent($courrier, 'public/' . $pdfPath));

                \Log::info('Courrier envoyé par email', [
                    'reference' => $courrier->reference_number,
                    'destinataire' => $courrier->to_name,
                    'email' => $courrier->recipient_email,
                    'sujet' => $courrier->subject,
                ]);
            } catch (\Exception $e) {
                \Log::error('Erreur lors de l\'envoi du courrier par email', [
                    'reference' => $courrier->reference_number,
                    'email' => $courrier->recipient_email,
                    'erreur' => $e->getMessage(),
                ]);

                // Ne pas bloquer le processus si l'email échoue
                // L'utilisateur peut toujours télécharger le PDF
            }
        } else {
            \Log::info('Courrier marqué comme envoyé (sans email)', [
                'reference' => $courrier->reference_number,
                'destinataire' => $courrier->to_name,
                'sujet' => $courrier->subject,
            ]);
        }
    }
}
