<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Certificat de Travail</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            margin: 60px;
            line-height: 1.6;
        }

        .header {
            width: 100%;
        }

        .left {
            float: left;
            width: 60%;
        }

        .right {
            float: right;
            width: 35%;
            text-align: right;
        }

        .clear {
            clear: both;
        }

        h1 {
            text-align: center;
            margin-top: 40px;
            text-decoration: underline;
        }

        .content {
            margin-top: 40px;
            font-size: 16px;
            text-align: justify;
        }

        .signature {
            margin-top: 70px;
            text-align: right;
        }
    </style>
</head>

<body>

<div class="header">

    <div class="left">
        <strong>REPUBLIQUE DU SENEGAL</strong><br>
        Un Peuple – Un But – Une Foi<br><br>

        <strong>{{ $ville ?? 'VILLE DE DAKAR' }}</strong><br>
        Direction des Ressources Humaines<br><br>

        <strong>Dest :</strong> {{ $destinataire ?? 'À qui de droit' }}
    </div>

    <div class="right">
        N° {{ $numero ?? '001' }} /DRH/DAS/mms<br><br>
        Dakar, le {{ $date_certificat ?? now()->format('d/m/Y') }}
    </div>

    <div class="clear"></div>
</div>

<h1>CERTIFICAT DE TRAVAIL</h1>

<div class="content">
    <p>
        La Directrice des Ressources Humaines de la {{ $ville ?? 'Ville de Dakar' }} certifie que
        <strong>{{ $nom }}</strong> <strong>{{ $prenom }}</strong>,
        né(e) le <strong>{{ $date_naissance }}</strong> à <strong>{{ $lieu_naissance ?? 'Non renseigné' }}</strong>,
        matricule de solde n° <strong>{{ $matricule }}</strong>,
        <strong>{{ $fonction }}</strong>,
        a été en service à la {{ $ville ?? 'Ville de Dakar' }}
        du <strong>{{ $date_entree }}</strong> au <strong>{{ $date_sortie }}</strong>.
    </p>

    <p>
        Le présent certificat est établi pour servir et faire valoir ce que de droit.
    </p>
</div>

<div class="signature">
    <strong>{{ $signataire }}</strong><br>
    {{ $titre_signataire }}
</div>

</body>
</html>
