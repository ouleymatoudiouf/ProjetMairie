<?php

namespace App\Http\Controllers;

use App\Models\Decision;
use App\Models\Agent;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;

class DecisionController extends Controller
{
    // Liste des agents avec décisions (retraite ou bientôt)
    public function index()
    {
        $agents = Agent::where('statut', 'Actif')
            ->orWhere('statut', 'Retraite')
            ->get();

        $decisions = Decision::all();

        return view('decisions.index', compact('agents', 'decisions'));
    }

    // Formulaire général ou pour un agent spécifique
    public function create(Request $request)
    {
        $agents = Agent::all();
        $selectedAgent = null;
        $dateRetraite = null;

        if ($request->has('agent_id')) {
            $selectedAgent = Agent::find($request->agent_id);
            if ($selectedAgent) {
                $dateRetraite = Carbon::parse($selectedAgent->date_naissance)->addYears(60)->format('Y-m-d');
            }
        }

        return view('decisions.create', compact('agents', 'selectedAgent', 'dateRetraite'));
    }

    // Stocker une décision générique
    public function store(Request $request)
    {
        $request->validate([
            'numero_decision' => 'required|string|max:255',
            'type_decision' => 'required|in:Recrutement,Avancement,Retraite',
            'date_decision' => 'required|date',
            'date_effet' => 'required|date',
            'agent_id' => 'required|exists:agents,id',
        ]);

        $agent = Agent::findOrFail($request->agent_id);

        // Mettre nom/prénom dans le bon format
        $agent_nom = mb_strtoupper($agent->nom);
        $agent_prenom = mb_convert_case($agent->prenom, MB_CASE_TITLE, "UTF-8");

        $decision = Decision::create([
            'numero_decision' => $request->numero_decision,
            'type_decision' => $request->type_decision,
            'date_decision' => $request->date_decision,
            'date_effet' => $request->date_effet,
            'agent_id' => $agent->id,
        ]);

        // Mettre à jour l'agent avec le format correct
        $agent->nom = $agent_nom;
        $agent->prenom = $agent_prenom;
        $agent->save();

        return redirect()->route('decisions.index')->with('success', 'Décision créée avec succès.');
    }

    // Affichage d'une décision
    public function show(Decision $decision)
    {
        return view('decisions.show', compact('decision'));
    }

    // Supprimer une décision
    public function destroy(Decision $decision)
    {
        if ($decision->fichier_certificat_pdf) {
            $path = public_path('certificats/' . $decision->fichier_certificat_pdf);
            if (File::exists($path)) {
                File::delete($path);
            }
        }

        $decision->delete();
        return redirect()->route('decisions.index')->with('success', 'Décision supprimée avec succès.');
    }

    // Génération PDF standard
    public function pdf(Decision $decision)
    {
        // Formater nom/prénom
        $decision->agent->nom = mb_strtoupper($decision->agent->nom);
        $decision->agent->prenom = mb_convert_case($decision->agent->prenom, MB_CASE_TITLE, "UTF-8");

        $pdf = Pdf::loadView('decisions.pdf', compact('decision'));
        return $pdf->download('decision_'.$decision->id.'.pdf');
    }

    // Génération certificat retraite
    public function genererCertificat(Decision $decision)
    {
        if ($decision->type_decision !== 'Retraite') {
            return redirect()->back()->with('error', 'Le certificat ne peut être généré que pour les retraites.');
        }

        $agent = $decision->agent;
        $agent->nom = mb_strtoupper($agent->nom);
        $agent->prenom = mb_convert_case($agent->prenom, MB_CASE_TITLE, "UTF-8");

        $data = [
            'numero' => $decision->numero_decision,
            'date_certificat' => now()->format('d M Y'),
            'nom' => $agent->nom,
            'prenom' => $agent->prenom,
            'date_naissance' => Carbon::parse($agent->date_naissance)->format('d M Y'),
            'lieu_naissance' => $agent->lieu_naissance ?? 'Non renseigné',
            'matricule' => $agent->matricule,
            'fonction' => $agent->fonction,
            'date_entree' => Carbon::parse($agent->date_embauche)->format('d M Y'),
            'date_sortie' => Carbon::parse($decision->date_effet)->format('d M Y'),
            'destinataire' => 'IPRES / UNESCO / Dakar',
            'signataire' => 'Dieynaba Diallo GUIRASSY',
            'titre_signataire' => 'Directrice des Ressources Humaines',
            'ville' => 'Ville de Dakar'
        ];

        $pdf = Pdf::loadView('decisions.certificat_pdf', $data);

        if (!File::exists(public_path('certificats'))) {
            File::makeDirectory(public_path('certificats'), 0755, true);
        }

        $filename = 'certificat_' . $agent->matricule . '_' . Str::slug(now()->format('YmdHis')) . '.pdf';
        $path = public_path('certificats/' . $filename);

        $pdf->save($path);

        $decision->fichier_certificat_pdf = $filename;
        $decision->save();

        return response()->download($path);
    }

    // Formulaire pour créer une retraite pour un agent
    public function createRetraite(Agent $agent)
    {
        $agent->nom = mb_strtoupper($agent->nom);
        $agent->prenom = mb_convert_case($agent->prenom, MB_CASE_TITLE, "UTF-8");

        $dateRetraite = Carbon::parse($agent->date_naissance)->addYears(60)->format('Y-m-d');

        return view('decisions.create', [
            'selectedAgent' => $agent,
            'dateRetraite' => $dateRetraite
        ]);
    }

    // Stocker une décision de retraite
    public function storeRetraite(Request $request, Agent $agent)
    {
        $request->validate([
            'date_decision' => 'required|date',
            'date_effet' => 'required|date',
        ]);

        $agent->nom = mb_strtoupper($agent->nom);
        $agent->prenom = mb_convert_case($agent->prenom, MB_CASE_TITLE, "UTF-8");
        $agent->save();

        $decision = Decision::create([
            'numero_decision' => 'DEC-' . $agent->id . '-' . now()->format('Ymd'),
            'type_decision' => 'Retraite',
            'date_decision' => $request->date_decision,
            'date_effet' => $request->date_effet,
            'agent_id' => $agent->id,
        ]);

        $agent->statut = 'Retraite';
        $agent->save();

        return redirect()->route('decisions.index')->with('success', 'Décision de retraite créée avec succès.');
    }
}
