<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>GSB-FRAIS</title>
    <link href="{{ asset('css/style.css') }}" rel="stylesheet" type="text/css" />
</head>
<body>
    <div id="accueil">
        <h1>Gestion des frais</h1>
        <ul>
            <li><a href="{{ url('/visiteurMedical/v_connexion') }}">Se connecter en tant que visiteur médical</a></li>
            <li><a href="{{ url('/comptable/v_connexionComptable') }}">Se connecter en tant que comptable</a></li>
        </ul>
    </div>
</body>
</html>