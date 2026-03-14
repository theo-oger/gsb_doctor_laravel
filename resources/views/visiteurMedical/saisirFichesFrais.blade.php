<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width">
    <title>Saisie fiche de frais</title>
    <link href="{{ asset('css/style.css') }}" rel="stylesheet" type="text/css" />
</head>
<body>
    <div id="menuGauche">
    <div id="infosUtil">
        <h2></h2>
    </div>   
    <ul id="menuList">
         <th class="smenu">
             <a href="{{ route('saisirFrais') }}" title="Saisie fiche de frais ">Saisie fiche de frais</a>
         </th>
         <th class="smenu">
            <a href="{{ route('consulterFichesFrais') }}" title="Consultation de mes fiches de frais">Mes fiches de frais</a>
         </th>
        <th class="smenu">
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                Déconnexion
            </a>
            <th class="smenu">
                <a href="javascript:history.back()">Retour</a>
            </th>
            
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </th>
        
    </ul>
</div>
<div class="container">
    <h1>Renseigner ma fiche de frais du mois {{ substr($mois, 4, 2) }}/{{ substr($mois, 0, 4) }}</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('validerSaisieFrais') }}" method="POST">
        @csrf
        <fieldset>
            <legend>Eléments forfaitisés</legend>
            @foreach($elementsForfaitises as $element)
                <p>
                    <label for="idFrais_{{ $element->fraisForfait->id }}">{{ $element->fraisForfait->libelle }}</label>
                    <input type="number" id="idFrais_{{ $element->fraisForfait->id }}" 
                           name="lesFrais[{{ $element->fraisForfait->id }}]" 
                           value="{{ $element->quantite }}" 
                           size="10" maxlength="5">
                </p>
            @endforeach
            <div class="piedForm">
                <p>
                    <input id="ok" type="submit" value="Valider" size="20" />
                    <input id="annuler" type="reset" value="Effacer" size="20" />
                </p>
            </div>
        </fieldset>
    </form>

    <br/>

    <table class="listeLegere">
        <caption>Descriptif des éléments hors forfait</caption>
        <tr>
            <th class="date">Date</th>
            <th class="libelle">Libellé</th>
            <th class="montant">Montant</th>
            <th class="action">&nbsp;</th>
        </tr>
        @foreach($elementsNonForfaitises as $element)
            <tr>
                <td>{{ $element->date }}</td>
                <td>{{ $element->libelle }}</td>
                <td>{{ $element->montant }}</td>
                <td>
                    <form action="{{ route('supprimerFraisHorsForfait', $element->id) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer ce frais ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>

    <form action="{{ route('validerCreationFraisHorsForfait') }}" method="POST">
        @csrf
        <fieldset>
            <legend>Nouvel élément hors forfait</legend>
            <p>
                <label for="txtDateHF">Date (YYYY-MM-DD): </label>
                <input type="date" id="txtDateHF" name="dateFrais" required>
            </p>
            <p>
                <label for="txtLibelleHF">Libellé : </label>
                <input type="text" id="txtLibelleHF" name="libelle" size="70" maxlength="100" required>
            </p>
            <p>
                <label for="txtMontantHF">Montant : </label>
                <input type="text" id="txtMontantHF" name="montant" size="12" maxlength="10" required>
            </p>
            <div class="piedForm">
                <p>
                    <input id="ajouter" type="submit" value="Ajouter" size="20" />
                    <input id="effacer" type="reset" value="Effacer" size="20" />
                </p>
            </div>
        </fieldset>
    </form>
</div>
</body>
</html>
