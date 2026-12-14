<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <title>Rapport NovaCRM</title>

    <style>

        body{
            font-family: DejaVu Sans, sans-serif;
            font-size:12px;
            color:#333;
            margin:25px;
        }

        h1{
            text-align:center;
            color:#304FFE;
            margin-bottom:25px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:15px;
        }

        th{
            background:#304FFE;
            color:white;
            padding:8px;
            border:1px solid #DDD;
            font-size:11px;
        }

        td{
            padding:8px;
            border:1px solid #DDD;
            font-size:11px;
        }

        tr:nth-child(even){
            background:#F5F5F5;
        }

    </style>

</head>

<body>

<h1>Rapport {{ ucfirst(str_replace('-', ' ', $type)) }}</h1>

@if($type == 'benefices')

<table>

    <thead>

        <tr>

            <th>Indicateur</th>

            <th>Valeur</th>

        </tr>

    </thead>

    <tbody>

        <tr>

            <td>Revenus</td>

            <td>{{ number_format($rapport['revenus'],2,',',' ') }} DH</td>

        </tr>

        <tr>

            <td>Coûts</td>

            <td>{{ number_format($rapport['couts'],2,',',' ') }} DH</td>

        </tr>

        <tr>

            <td>Bénéfices</td>

            <td>{{ number_format($rapport['benefices'],2,',',' ') }} DH</td>

        </tr>

    </tbody>

</table>

@elseif($type == 'ventes')

<table>

    <thead>

        <tr>

            <th>Client</th>

            <th>Revendeur</th>

            <th>Fournisseur</th>

            <th>Montant</th>

            <th>Mode</th>

            <th>Référence</th>

            <th>Date</th>

            <th>Statut</th>

        </tr>

    </thead>

    <tbody>

    @foreach($rapport as $paiement)

        <tr>

            <td>

               {{ trim(
                        optional($paiement->abonnement->client)->nom . ' ' .
                        optional($paiement->abonnement->client)->prenom
                ) }}

            </td>

            <td>

                {{ optional($paiement->abonnement->revendeur)->nom }}

            </td>

            <td>

                {{ optional($paiement->abonnement->fournisseur)->nom }}

            </td>

            <td>

                {{ number_format($paiement->montant,2,',',' ') }} DH

            </td>

            <td>

                {{ $paiement->mode_paiement }}

            </td>

            <td>

                {{ $paiement->reference }}

            </td>

            <td>

                {{ date('d/m/Y', strtotime($paiement->date_paiement)) }}

            </td>

            <td>

                {{ $paiement->statut }}

            </td>

        </tr>

    @endforeach

    </tbody>

</table>

@elseif($type == 'clients-actifs')

<table>

    <thead>

        <tr>

            <th>Nom</th>

            <th>Prénom</th>

            <th>Téléphone</th>

            <th>Email</th>

            <th>Ville</th>

            <th>Statut</th>

        </tr>

    </thead>

    <tbody>

    @foreach($rapport as $client)

        <tr>

            <td>{{ $client->nom }}</td>

            <td>{{ $client->prenom }}</td>

            <td>{{ $client->telephone }}</td>

            <td>{{ $client->email }}</td>

            <td>{{ $client->ville }}</td>

            <td>{{ $client->statut }}</td>

        </tr>

    @endforeach

    </tbody>

</table>

@elseif($type == 'renouvellements')

<table>

    <thead>

        <tr>

            <th>Client</th>

            <th>Ancienne date fin</th>

            <th>Nouvelle date fin</th>

            <th>Montant</th>

            <th>Date renouvellement</th>

        </tr>

    </thead>

    <tbody>

    @foreach($rapport as $historique)

        <tr>

            <td>

                {{ trim(
                        optional($paiement->abonnement->client)->nom . ' ' .
                        optional($paiement->abonnement->client)->prenom
                ) }}

            </td>

            <td>

                {{ date('d/m/Y', strtotime($historique->ancienne_date_fin)) }}

            </td>

            <td>

                {{ date('d/m/Y', strtotime($historique->nouvelle_date_fin)) }}

            </td>

            <td>

                {{ number_format($historique->montant,2,',',' ') }} DH

            </td>

            <td>

                {{ date('d/m/Y', strtotime($historique->date_renouvellement)) }}

            </td>

        </tr>

    @endforeach

    </tbody>

</table>

@elseif($type == 'abonnements-expires')

<table>

    <thead>

        <tr>

            <th>Client</th>

            <th>Revendeur</th>

            <th>Fournisseur</th>

            <th>Prix</th>

            <th>Coût</th>

            <th>Date début</th>

            <th>Date fin</th>

            <th>Statut</th>

        </tr>

    </thead>

    <tbody>

    @foreach($rapport as $abonnement)

        <tr>

            <td>

                {{ optional($abonnement->client)->nom }}
                {{ optional($abonnement->client)->prenom }}

            </td>

            <td>

                {{ optional($abonnement->revendeur)->nom }}

            </td>

            <td>

                {{ optional($abonnement->fournisseur)->nom }}

            </td>

            <td>

                {{ number_format($abonnement->prix,2,',',' ') }} DH

            </td>

            <td>

                {{ number_format($abonnement->cout,2,',',' ') }} DH

            </td>

            <td>

                {{ date('d/m/Y', strtotime($abonnement->date_debut)) }}

            </td>

            <td>

                {{ date('d/m/Y', strtotime($abonnement->date_fin)) }}

            </td>

            <td>

                {{ $abonnement->statut }}

            </td>

        </tr>

    @endforeach

    </tbody>

</table>
@elseif($type == 'paiements-revendeurs')

<table>

    <thead>

        <tr>

            <th>Revendeur</th>

            <th>Client</th>

            <th>Montant</th>

            <th>Mode de paiement</th>

            <th>Référence</th>

            <th>Date paiement</th>

            <th>Statut</th>

        </tr>

    </thead>

    <tbody>

    @foreach($rapport as $paiement)

        <tr>

            <td>

                {{ optional($paiement->abonnement->revendeur)->nom }}

            </td>

            <td>

                {{ trim(
                   optional($paiement->abonnement->client)->nom . ' ' .
                   optional($paiement->abonnement->client)->prenom
                ) }}

            </td>

            <td>

                {{ number_format($paiement->montant,2,',',' ') }} DH

            </td>

            <td>

                {{ $paiement->mode_paiement }}

            </td>

            <td>

                {{ $paiement->reference }}

            </td>

            <td>

                {{ date('d/m/Y', strtotime($paiement->date_paiement)) }}

            </td>

            <td>

                {{ $paiement->statut }}

            </td>

        </tr>

    @endforeach

    </tbody>

</table>

@elseif($type == 'paiements-fournisseurs')

<table>

    <thead>

        <tr>

            <th>Fournisseur</th>

            <th>Client</th>

            <th>Montant</th>

            <th>Mode de paiement</th>

            <th>Référence</th>

            <th>Date paiement</th>

            <th>Statut</th>

        </tr>

    </thead>

    <tbody>

    @foreach($rapport as $paiement)

        <tr>

            <td>

                {{ optional($paiement->abonnement->fournisseur)->nom }}

            </td>

            <td>

               {{ trim(
                        optional($paiement->abonnement->client)->nom . ' ' .
                        optional($paiement->abonnement->client)->prenom
                ) }}
            </td>

            <td>

                {{ number_format($paiement->montant,2,',',' ') }} DH

            </td>

            <td>

                {{ $paiement->mode_paiement }}

            </td>

            <td>

                {{ $paiement->reference }}

            </td>

            <td>

                {{ date('d/m/Y', strtotime($paiement->date_paiement)) }}

            </td>

            <td>

                {{ $paiement->statut }}

            </td>

        </tr>

    @endforeach

    </tbody>

</table>

@else

<p>Aucune donnée disponible.</p>

@endif

</body>

</html>