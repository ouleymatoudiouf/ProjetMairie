<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Décision retraite</title>
    <style>
        body{
            font-family: "Times New Roman", serif;
            font-size:12px;
            line-height:1.3;
            margin: 20px;
        }
        .header{ width:100%; }
        .left{ float:left; width:40%; font-size:12px; }
        .right{ float:right; width:40%; text-align:right; font-size:12px; }
        .center{ text-align:center; }
        .clear{ clear:both; }
        .titre{ font-weight:bold; text-decoration: underline; margin-top:10px; font-size:13px; }
        .section{ margin-top:10px; }
        .article{ margin-top:5px; }
        .signature{ margin-top:40px; text-align:right; font-size:12px; }
        .ampliations{ margin-top:20px; font-size:11px; }
    </style>
</head>

<body>

<div class="header">
    <div class="left">
        REPUBLIQUE DU SENEGAL<br>
        Un Peuple – Un But – Une Foi<br><br>
        <strong>VILLE DE DAKAR</strong>
    </div>

    <div class="right">
        N° _______/MVD/SG/DRH/DGP/and
    </div>

    <div class="clear"></div>

    <div class="center titre">
        ANALYSE : Décision portant admission à la retraite d’un agent non fonctionnaire
    </div>
</div>

<div class="section">
    <strong>LE MAIRE DE LA VILLE DE DAKAR,</strong><br><br>

    VU la Constitution ;<br>
    VU la loi n°2013-10 du 28 décembre 2013 portant code général des collectivités territoriales, modifiée ;<br>
    VU le décret n°2012-284 du 17 février 2012 fixant le régime applicable aux agents non fonctionnaires des collectivités territoriales ;<br>
    VU l’arrêté municipal n°01791/VD du 21 avril 2011 portant réorganisation des services de la Ville de Dakar ;<br>
    VU l’arrêté n°0054/P/D/DK/AP du 06 février 2025 portant approbation du budget de la Ville de Dakar au titre de la gestion financière 2025 ;<br>
    VU la décision n°00354/VD/SM/DRH/DGP du 11 juin 2003 portant engagement d’agents non fonctionnaires ;<br>
    VU la décision n°00103/MVD/SM/DRH/DGP du 24 mars 2016 accordant à
    <strong>{{ $decision->agent->nom }} {{ $decision->agent->prenom }}</strong>
    un congé de quatre-vingt-dix (90) jours ;<br>
    VU l’attestation de prise de service du 17 juin 2003 ;<br>
    VU le procès-verbal n°00003/VD/CAB/SP du 25 août 2025 portant session extraordinaire relative à l’élection du Maire de la Ville de Dakar ;<br>
    VU la lettre n°0042/MVD/SG/DRH/DGP/and du 23 janvier 2026 portant préavis de retraite ;<br>
    VU les nécessités de service.<br>
</div>

<div class="center titre">
    DECIDE
</div>

<div class="article">
    <strong>ARTICLE PREMIER :</strong><br>

    @php
        $civilite = $decision->agent->sexe === 'F' ? 'Madame' : 'Monsieur';
    @endphp

    {{ $civilite }} <strong>{{ $decision->agent->nom }} {{ $decision->agent->prenom }}</strong>,
    né(e) le {{ \Carbon\Carbon::parse($decision->agent->date_naissance)->format('d/m/Y') }},
    matricule de solde n° {{ $decision->agent->matricule }},
    agent en service au {{ $decision->agent->service->nom ?? 'Non renseigné' }},
    est admis(e) à faire valoir ses droits à la retraite
    à compter du {{ \Carbon\Carbon::parse($decision->date_effet)->format('d/m/Y') }}.
</div>

<div class="article">
    <strong>ARTICLE 2 :</strong><br>
    {{ $civilite }} {{ $decision->agent->nom }} est radié(e) du contrôle des effectifs de la Ville de Dakar à compter de cette date.
</div>

<div class="article">
    <strong>ARTICLE 3 :</strong><br>
    {{ $civilite }} {{ $decision->agent->nom }} aura droit pour ses services effectués du {{ \Carbon\Carbon::parse($decision->agent->date_embauche)->format('d/m/Y') }} au
    {{ \Carbon\Carbon::parse($decision->date_effet)->format('d/m/Y') }}
    à l’allocation spéciale dite indemnité de départ à la retraite
    prévue à l’article 40 du décret n°2012-284 du 17 février 2012.
</div>

<div class="article">
    <strong>ARTICLE 4 :</strong><br>
    Les droits à congés auxquels l’intéressé(e) pourrait prétendre
    seront liquidés sous forme d’indemnités compensatrices de congé,
    conformément aux dispositions de l’article L151 du Code du travail.
</div>

<div class="article">
    <strong>ARTICLE 5 :</strong><br>
    La présente décision sera enregistrée et communiquée partout où besoin sera.
</div>

<div class="signature">
    Dakar, le {{ now()->format('d/m/Y') }}<br><br>
    <strong>Le Maire</strong><br><br><br>
    <strong>Abass FALL</strong>
</div>

<div class="ampliations">
    <strong>AMPLIATIONS</strong><br>
    1. MVD/CAB<br>
    2. SG/VD<br>
    3. DRH<br>
    4. DAF<br>
    5. DCT<br>
    6. CSC<br>
    7. IPM<br>
    8. Intéressé(e)<br>
    9. Archives
</div>

</body>
</html>
