<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Agent;
use App\Models\Direction;
use App\Models\Service;
use App\Models\Fonction;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    // Liste des agents
    public function index()
    {
        $agents = Agent::with(['direction', 'service', 'fonction'])->get();
        return view('agents.index', compact('agents'));
    }

    // Formulaire de création
    public function create()
    {
        $directions = Direction::all();
        $services = Service::all();
        $fonctions = Fonction::all();
        return view('agents.create', compact('directions', 'services', 'fonctions'));
    }

    // Enregistrement d'un nouvel agent
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => ['required', 'max:255', 'regex:/^[\pL\s-]+$/u'],
            'prenom' => ['required', 'max:255', 'regex:/^[\pL\s-]+$/u'],
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'required|max:255',
            'date_embauche' => 'required|date',
            'telephone' => 'nullable|max:20',
            'email' => 'nullable|email|max:255',
            'fonction_id' => 'nullable|exists:fonctions,id',
            'statut' => 'required|in:Actif,Retraite',
            'direction_id' => 'required|exists:directions,id',
            'service_id' => 'required|exists:services,id',
        ]);

        // Mise en majuscule pour nom, première lettre en majuscule pour prénom
        $validated['nom'] = mb_strtoupper($validated['nom']);
        $validated['prenom'] = mb_convert_case($validated['prenom'], MB_CASE_TITLE, "UTF-8");

        // Génération automatique du matricule
        $year = now()->format('Y');
        $lastAgent = Agent::orderBy('id', 'desc')->first();
        $number = $lastAgent ? str_pad(intval(explode('-', $lastAgent->matricule)[1] ?? 0) + 1, 2, '0', STR_PAD_LEFT) : '01';
        $matricule = "agent-{$number}-{$year}";

        Agent::create(array_merge($validated, ['matricule' => $matricule]));

        return redirect()->route('agents.index')->with('success', 'Agent ajouté avec succès.');
    }

    // Affichage d'un agent
    public function show(Agent $agent)
    {
        $agent->load(['direction', 'service', 'fonction']);
        return view('agents.show', compact('agent'));
    }

    // Formulaire d'édition
    public function edit(Agent $agent)
    {
        $directions = Direction::all();
        $services = Service::all();
        $fonctions = Fonction::all();
        return view('agents.edit', compact('agent', 'directions', 'services', 'fonctions'));
    }

    // Mise à jour de l'agent
    public function update(Request $request, Agent $agent)
    {
        $validated = $request->validate([
            'nom' => ['required', 'max:255', 'regex:/^[\pL\s-]+$/u'],
            'prenom' => ['required', 'max:255', 'regex:/^[\pL\s-]+$/u'],
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'required|max:255',
            'date_embauche' => 'required|date',
            'telephone' => 'nullable|max:20',
            'email' => 'nullable|email|max:255',
            'fonction_id' => 'nullable|exists:fonctions,id',
            'statut' => 'required|in:Actif,Retraite',
            'direction_id' => 'required|exists:directions,id',
            'service_id' => 'required|exists:services,id',
        ]);

        $validated['nom'] = mb_strtoupper($validated['nom']);
        $validated['prenom'] = mb_convert_case($validated['prenom'], MB_CASE_TITLE, "UTF-8");

        $agent->update($validated);

        return redirect()->route('agents.index')->with('success', 'Agent mis à jour avec succès.');
    }

    // Suppression d'un agent
    public function destroy(Agent $agent)
    {
        $agent->delete();
        return redirect()->route('agents.index')->with('success', 'Agent supprimé avec succès.');
    }

    // Formulaire de décision de retraite
    public function decision(Agent $agent)
    {
        $dateRetraite = Carbon::parse($agent->date_naissance)->addYears(60)->format('d/m/Y');
        return view('decisions.create', compact('agent', 'dateRetraite'));
    }

    // Enregistrement de la décision de retraite
    public function storeDecision(Request $request, Agent $agent)
    {
        $request->validate([
            'statut' => 'required|in:Actif,Retraite',
        ]);

        $agent->statut = $request->statut;
        $agent->date_retraite = Carbon::parse($agent->date_naissance)->addYears(60);
        $agent->save();

        return redirect()->route('agents.index')->with('success', 'Décision de retraite enregistrée avec succès.');
    }

    // Générer ou afficher le certificat PDF
    public function certificat(Agent $agent)
    {
        $date_naissance = $agent->date_naissance ? $agent->date_naissance->format('d/m/Y') : '';
        $date_embauche = $agent->date_embauche ? $agent->date_embauche->format('d/m/Y') : '';
        $date_sortie = now()->format('d/m/Y');

        return view('decisions.certificat_pdf', [
            'agent' => $agent,
            'date_entree' => $date_embauche,
            'date_sortie' => $date_sortie,
            'destinataire' => 'À qui de droit',
            'numero' => '001',
            'date_certificat' => now()->format('d/m/Y'),
            'signataire' => 'Mme La Directrice',
            'titre_signataire' => 'Directrice RH'
        ]);
    }
}
