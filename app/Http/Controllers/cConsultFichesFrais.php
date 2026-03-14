<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FicheFrais; 
use App\Models\LigneFraisForfait; 
use App\Models\LigneFraisHorsForfait; 
use App\Models\Visiteur;

class cConsultFichesFrais extends Controller
{
    /**
     * Affiche la vue de consultation des fiches de frais.
     */
    public function mesFichesFrais()
    {
        return view('visiteurMedical.consulterFichesFrais');
    }
    
    /**
     * Valide la consultation pour le mois sélectionné.
     */
    public function validerConsultation(Request $request)
    {
        // Récupère le mois sélectionné dans le formulaire
        $moisSaisi = $request->input("lstMois", "");
        
        // Comme les données en base sont au format YYYYMM (ex: 202301), on ajoute 2023
        $moisRecherche = "2023" . $moisSaisi;

        // Récupère la fiche de frais associée au visiteur connecté et au mois saisi
        $ficheFrais = Visiteur::find(auth()->id())->fiche_frais()
            ->whereRaw('TRIM(mois) = ?', [$moisRecherche])
            ->first();

        // Vérifie si la fiche de frais existe
        if ($ficheFrais) {
            // Récupère les éléments forfaitisés pour cette fiche de frais
            $elementsForfaitises = LigneFraisForfait::where('idVisiteur', auth()->id())
                                        ->whereRaw('TRIM(mois) = ?', [$moisRecherche])
                                        ->get();

            // Récupère les éléments non forfaitisés pour cette fiche de frais
            $elementsNonForfaitises = LigneFraisHorsForfait::where('idVisiteur', auth()->id())
                                            ->whereRaw('TRIM(mois) = ?', [$moisRecherche])
                                            ->get();

            // Retourne la vue avec les détails de la fiche de frais
            return view(
                'visiteurMedical.consulterFichesFrais', 
                compact('ficheFrais', 'elementsForfaitises', 'elementsNonForfaitises', 'moisSaisi')
            );
        } else {
            // Si aucune fiche pour le mois, retourne avec une erreur
            return back()->withErrors([
                'error' => "La fiche de frais pour le mois sélectionné n'existe pas."
            ]);
        }
    }
}
