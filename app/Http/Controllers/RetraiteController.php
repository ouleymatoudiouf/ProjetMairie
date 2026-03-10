<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Decision;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RetraiteController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $sixMonthsLater = Carbon::today()->addMonths(6);

        $agents = Agent::where('statut', 'Actif')
            ->get()
            ->filter(function ($agent) use ($today, $sixMonthsLater) {

                $dateRetraite = Carbon::parse($agent->date_naissance)->addYears(60);

                return $dateRetraite->between($today, $sixMonthsLater);
            });

        return view('retraites.index', compact('agents'));
    }

    // Vérifier automatiquement les agents >= 60 ans
    public function verifier()
    {
        $agents = Agent::where('statut','Actif')->get();

        foreach($agents as $agent){
            $age = Carbon::parse($agent->date_naissance)->age;

            if($age >= 60){
                $dateRetraite = Carbon::parse($agent->date_naissance)->addYears(60)->format('Y-m-d');

                $agent->update(['statut' => 'Retraite']);

                Decision::create([
                    'numero_decision' => 'RET-' . time(),
                    'type_decision' => 'Retraite',
                    'date_decision' => now(),
                    'date_effet' => $dateRetraite,
                    'agent_id' => $agent->id
                ]);
            }
        }

        return redirect()->back()->with('success', 'Vérification des retraites effectuée.');
    }

    // Affichage de la décision pour un agent spécifique
    public function decision(Agent $agent)
    {
        $age = Carbon::parse($agent->date_naissance)->age;
        $dateRetraite = Carbon::parse($agent->date_naissance)->addYears(60)->format('Y-m-d');

        return view('retraites.decision', compact('agent', 'age', 'dateRetraite'));
    }

    // Valider la décision et passer l’agent à la retraite
    public function valider(Agent $agent)
    {
        if ($agent->statut == 'Retraite') {
            return redirect()->back()->with('error', 'Cet agent est déjà retraité.');
        }

        $dateRetraite = Carbon::parse($agent->date_naissance)->addYears(60)->format('Y-m-d');

        $agent->update(['statut' => 'Retraite']);

        Decision::create([
            'numero_decision' => 'RET-' . time(),
            'type_decision' => 'Retraite',
            'date_decision' => now(),
            'date_effet' => $dateRetraite,
            'agent_id' => $agent->id
        ]);

        return redirect()->route('retraites.index')->with('success', 'L’agent a été passé à la retraite.');
    }
}
