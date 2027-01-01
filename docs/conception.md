# Conception

## Acteurs
| Acteur | Droits |
| --- | --- |
| Client | Catalogue, commande, ordonnance, suivi de livraison, facture |
| Admin | Stocks, lots, ventes, ordonnances, livraisons, fournisseurs, tableau de bord |
| SuperAdmin | Droits de l'admin, gestion des admins, journal d'activité |

## Classes

```mermaid
classDiagram
  class User { +name +email +password +role }
  class Categorie { +nom }
  class Medicament { +nom +principe_actif +dosage +forme +prix +seuil_alerte +ordonnance_requise }
  class Lot { +numero +date_peremption +quantite }
  class MouvementStock { +type +quantite +date }
  class Vente { +type +statut +total +code_verification }
  class LigneVente { +quantite +prix_unitaire +lot_id }
  class AllocationLot { +quantite }
  class Ordonnance { +fichier +statut +motif_refus }
  class Livraison { +adresse +statut +date_livraison }
  class JournalActivite { +action +sujet_type +sujet_id +description +ip }
  class Fournisseur { +nom +telephone +email +adresse }
  class BonCommande { +statut +date_reception }
  class LigneBonCommande { +quantite +numero_lot +date_peremption }
  Categorie "1" --> "*" Medicament
  Medicament "1" *-- "*" Lot
  Lot "1" --> "*" MouvementStock
  User "0..1" --> "*" Vente
  Vente "1" *-- "1..*" LigneVente
  LigneVente "*" --> "1" Medicament
  LigneVente "1" *-- "*" AllocationLot
  AllocationLot "*" --> "1" Lot
  Vente "1" --> "0..1" Ordonnance
  Vente "1" --> "0..1" Livraison
  User "0..1" --> "*" JournalActivite
  Fournisseur "1" --> "*" BonCommande
  BonCommande "1" *-- "1..*" LigneBonCommande
  LigneBonCommande "*" --> "1" Medicament
```

Valeurs possibles :
- `User.role` : client, admin, superadmin
- `Vente.type` : comptoir, en_ligne ; `Vente.statut` : en_attente, validee, annulee
- `Livraison.statut` : en_attente, preparee, en_route, livree

## Séquence : commande en ligne

```mermaid
sequenceDiagram
  actor C as Client
  actor A as Admin
  participant S as Application
  participant VS as VenteService
  participant DB as Base de données
  C->>S: commande (panier, adresse, ordonnance si requise)
  S->>DB: vente en_attente, lignes, livraison, ordonnance
  A->>S: accepte ou refuse l'ordonnance
  A->>S: valide la commande
  S->>VS: valider la vente
  VS->>DB: débiter les lots (FEFO, transaction)
  A->>S: préparée, en route, livrée
  C->>S: suivi et facture PDF
```

## Séquence : vente au comptoir

```mermaid
sequenceDiagram
  actor A as Admin
  participant S as ComptoirController
  participant VS as VenteService
  participant DB as Base de données
  A->>S: saisit les produits
  S->>VS: enregistrer la vente
  VS->>DB: débiter les lots (FEFO, transaction)
  alt stock insuffisant
    VS->>DB: annuler la transaction
    S-->>A: message d'erreur
  else stock suffisant
    S-->>A: vente enregistrée
  end
```

## Règles de gestion
- Un lot périmé n'est jamais vendu ; le plus proche de la péremption sort en premier.
- Le stock est débité à la validation de la vente.
- L'annulation remet les quantités dans les lots d'origine.
- Une alerte apparaît quand le stock atteint le seuil ou passe en dessous.
- Chaque ligne de vente garde le prix au moment de l'achat.
- La facture n'existe que pour une vente validée ; son QR code mène à une page de vérification.
