<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FicheFrais;
use App\Models\LigneFraisForfait;
use App\Models\LigneFraisHorsForfait;
use App\Models\Visiteur;
use App\Models\FraisForfait;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class cCreationFichesFrais extends Controller
{
    public function saisirFrais()
    {
        $idVisiteur = auth()->id();
        $mois = Carbon::now()->format('Ym');

        // Vérifier si la fiche de frais existe pour ce mois
        $ficheFrais = FicheFrais::where('idVisiteur', $idVisiteur)
            ->where('mois', $mois)
            ->first();

        // Si elle n'existe pas, on la crée
        if (!$ficheFrais) {
            DB::transaction(function () use ($idVisiteur, $mois) {
                // Création de la fiche
                FicheFrais::create([
                    'idVisiteur' => $idVisiteur,
                    'mois' => $mois,
                    'nbJustificatifs' => 0,
                    'montantValide' => 0,
                    'dateModif' => Carbon::now(),
                    'idEtat' => 'CR' // Créée
                ]);

                // Création des lignes forfaitisées à 0
                $lesFraisForfaits = FraisForfait::all();
                foreach ($lesFraisForfaits as $frais) {
                    LigneFraisForfait::create([
                        'idVisiteur' => $idVisiteur,
                        'mois' => $mois,
                        'idFraisForfait' => $frais->id,
                        'quantite' => 0
                    ]);
                }
            });
            
            // Re-fetch après création
            $ficheFrais = FicheFrais::where('idVisiteur', $idVisiteur)
                ->where('mois', $mois)
                ->first();
        }

        // Récupérer les données pour la vue
        $elementsForfaitises = LigneFraisForfait::with('fraisForfait')
            ->where('idVisiteur', $idVisiteur)
            ->where('mois', $mois)
            ->get();

        $elementsNonForfaitises = LigneFraisHorsForfait::where('idVisiteur', $idVisiteur)
            ->where('mois', $mois)
            ->get();

        return view('visiteurMedical.saisirFichesFrais', compact('ficheFrais', 'elementsForfaitises', 'elementsNonForfaitises', 'mois'));
    }

    public function validerSaisieFrais(Request $request)
    {
        $idVisiteur = auth()->id();
        $mois = Carbon::now()->format('Ym');
        $lesFrais = $request->input('lesFrais');

        // Validation basique
        foreach ($lesFrais as $idFrais => $quantite) {
            if (!is_numeric($quantite) || $quantite < 0) {
                 return back()->withErrors(['error' => 'Les quantités doivent être des entiers positifs.']);
            }
        }

        // Mise à jour
        foreach ($lesFrais as $idFrais => $quantite) {
            LigneFraisForfait::where('idVisiteur', $idVisiteur)
                ->where('mois', $mois)
                ->where('idFraisForfait', $idFrais)
                ->update(['quantite' => $quantite]);
        }
        
        // Mettre à jour la date de modif de la fiche
        FicheFrais::where('idVisiteur', $idVisiteur)
            ->where('mois', $mois)
            ->update(['dateModif' => Carbon::now()]);

        return back()->with('success', 'Les éléments forfaitisés ont été mis à jour.');
    }

    public function validerCreationFraisHorsForfait(Request $request)
    {
        $request->validate([
            'dateFrais' => 'required|date',
            'libelle' => 'required|string|max:100',
            'montant' => 'required|numeric|min:0'
        ]);

        $idVisiteur = auth()->id();
        $mois = Carbon::now()->format('Ym');

        LigneFraisHorsForfait::create([
            'idVisiteur' => $idVisiteur,
            'mois' => $mois,
            'libelle' => $request->input('libelle'),
            'date' => $request->input('dateFrais'),
            'montant' => $request->input('montant')
        ]);

        // Mettre à jour la date de modif de la fiche
        FicheFrais::where('idVisiteur', $idVisiteur)
            ->where('mois', $mois)
            ->update(['dateModif' => Carbon::now()]);

        return back()->with('success', 'Le frais hors forfait a été ajouté.');
    }

    public function supprimerFraisHorsForfait($id)
    {
        $ligne = LigneFraisHorsForfait::find($id);
        
        // Sécurité : vérifier que le frais appartient bien au visiteur connecté
        if ($ligne && $ligne->idVisiteur == auth()->id()) {
            $ligne->delete();
            return back()->with('success', 'Le frais a été supprimé.');
        }

        return back()->withErrors(['error' => 'Impossible de supprimer ce frais.']);
    }
}
