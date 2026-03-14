<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\c_connexion;
use App\Http\Controllers\c_connexionComptable;
use App\Http\Controllers\cConsultFichesFrais;
use App\Http\Controllers\cCreationFichesFrais;
use App\Http\Controllers\comptableConsulterFicheFrais;


/*Accueil*/
Route::get('/', function () {
    return view('v_accueil');
});




/*Visiteur médical*/
Route::get('/visiteurMedical/v_connexion', 'App\Http\Controllers\c_connexion@demandeConnexion')->name('demandeConnexionVisiteur');

Route::post('/visiteurMedical/v_connexion', 'App\Http\Controllers\c_connexion@valideConnexion')->name('valideConnexionVisiteur');

Route::get('/visiteurMedical/v_sommaire', function () {
    return view('visiteurMedical.v_sommaire');
});


Route::get('/visiteurMedical/consulterFichesFrais', [cConsultFichesFrais::class, 'mesFichesFrais'])->name('consulterFichesFrais');

Route::post('/validerConsultation', 'App\Http\Controllers\cConsultFichesFrais@validerConsultation')->name('validerConsultation');
Route::get('/validerConsultation', function() {
    return redirect()->route('consulterFichesFrais');
});

// Routes pour la saisie de frais
Route::get('/visiteurMedical/saisirFrais', [cCreationFichesFrais::class, 'saisirFrais'])->name('saisirFrais');
Route::post('/visiteurMedical/validerSaisieFrais', [cCreationFichesFrais::class, 'validerSaisieFrais'])->name('validerSaisieFrais');
Route::post('/visiteurMedical/validerCreationFraisHorsForfait', [cCreationFichesFrais::class, 'validerCreationFraisHorsForfait'])->name('validerCreationFraisHorsForfait');
Route::delete('/visiteurMedical/supprimerFraisHorsForfait/{id}', [cCreationFichesFrais::class, 'supprimerFraisHorsForfait'])->name('supprimerFraisHorsForfait');



/*Comptable*/
Route::get('/comptable/v_connexionComptable', 'App\Http\Controllers\c_connexionComptable@demandeConnexion')->name('demandeConnexionComptable');

Route::post('/comptable/v_connexionComptable', 'App\Http\Controllers\c_connexionComptable@valideConnexion')->name('valideConnexionComptable');

Route::get('/comptable/v_sommaireComptable', function () {
    return view('comptable.v_sommaireComptable');
});

Route::get('/comptable/suivrePaiementFicheFrais', function () {
    return view('comptable.suivrePaiementFicheFrais');
});

Route::post('/validerFicheFrais', 'App\Http\Controllers\comptableConsulterFicheFrais@validerFicheFrais')->name('validerFicheFrais');


/*Deconnexion*/
Route::post('/logout', [c_connexion::class, 'logout'])->name('logout');
