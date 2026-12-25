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
  direction TB
  class User {
    +nom
    +email
    +password
    +role
  }
  class Categorie {
    +nom
  }
  class Medicament {
    +nom
    +principe_actif
    +dosage
    +forme
    +prix
    +seuil_alerte
    +ordonnance_requise
    +stockDisponible()
    +equivalents()
  }
  class Lot {
    +numero
    +date_peremption
    +quantite
    +estPerime()
  }
  class MouvementStock {
    +type
    +quantite
    +date
  }
  class Fournisseur {
    +nom
    +telephone
    +email
  }
  class BonCommande {
    +date
    +statut
    +receptionner()
  }
  class LigneBonCommande {
    +quantite
    +prix_achat
  }
  class Vente {
    +canal
    +statut
    +total
    +code_verification
    +valider()
    +annuler()
  }
  class LigneVente {
    +quantite
    +prix_unitaire
  }
  class Ordonnance {
    +fichier
    +statut
    +motif_refus
  }
  class Livraison {
    +adresse
    +frais
    +statut
  }
  class JournalActivite {
    +action
    +cible
    +date
  }
  Categorie "1" --> "*" Medicament
  Medicament "1" *-- "*" Lot
  Lot "1" --> "*" MouvementStock
  Fournisseur "1" --> "*" BonCommande
  BonCommande "1" *-- "1..*" LigneBonCommande
  LigneBonCommande "*" --> "1" Medicament
  User "0..1" --> "*" Vente : client
  User "0..1" --> "*" Vente : vendeur
  Vente "1" *-- "1..*" LigneVente
  LigneVente "*" --> "1" Lot
  Vente "1" --> "0..1" Ordonnance
  Vente "1" --> "0..1" Livraison
  User "1" --> "*" JournalActivite
```

Valeurs possibles :
- `User.role` : client, admin, superadmin
- `Vente.canal` : comptoir, en_ligne ; `Vente.statut` : en_attente, validee, annulee
- `Livraison.statut` : en_attente, preparee, en_route, livree
- `Ordonnance.statut` : en_attente, acceptee, refusee
- `BonCommande.statut` : brouillon, envoye, recu
- `MouvementStock.type` : entree, sortie, retour

## Séquence : commande en ligne avec ordonnance

```mermaid
sequenceDiagram
  actor C as Client
  participant CC as CommandeController
  participant VS as VenteService
  participant DB as Base de données
  actor A as Admin
  C->>CC: POST /commandes (panier, adresse, ordonnance)
  CC->>CC: valider les données
  CC->>VS: creerCommande()
  VS->>DB: INSERT vente (en_attente), lignes, ordonnance, livraison
  CC-->>C: commande enregistrée
  A->>CC: examiner l'ordonnance
  alt acceptée ou non requise
    CC->>VS: valider(vente)
    VS->>DB: débiter les lots (FEFO, transaction)
    alt stock suffisant
      VS->>DB: vente validee, livraison en_attente
      CC-->>C: statut visible dans le suivi
    else stock insuffisant
      VS->>DB: rollback
      CC-->>A: proposer un équivalent ou annuler
    end
  else refusée
    CC->>DB: ordonnance refusee, vente annulee
    CC-->>C: motif du refus
  end
  A->>CC: preparee, en_route, livree
  CC->>DB: UPDATE livraison
```

## Séquence : vente au comptoir (FEFO)

```mermaid
sequenceDiagram
  actor A as Admin
  participant VC as VenteController
  participant VS as VenteService
  participant DB as Base de données
  participant F as FactureService
  A->>VC: POST /ventes (lignes)
  VC->>VS: enregistrerVente()
  VS->>DB: BEGIN, lire les lots non périmés (lockForUpdate)
  DB-->>VS: lots triés par date de péremption
  alt stock suffisant
    loop chaque lot nécessaire
      VS->>DB: décrémenter, créer ligne et mouvement
    end
    VS->>DB: COMMIT
    VC->>F: generer(vente)
    F-->>A: facture PDF avec QR code
  else stock insuffisant
    VS->>DB: ROLLBACK
    VC-->>A: erreur et équivalents disponibles
  end
```

## Séquence : réapprovisionnement

```mermaid
sequenceDiagram
  actor A as Admin
  participant BC as BonCommandeController
  participant SS as StockService
  participant DB as Base de données
  actor F as Fournisseur
  A->>BC: créer un bon (médicaments en stock bas)
  BC->>DB: INSERT bon et lignes (brouillon)
  A->>BC: marquer envoyé
  A-->>F: transmet le bon (hors application)
  F-->>A: livre les médicaments
  A->>BC: réceptionner (lots, péremption, quantités)
  BC->>SS: receptionner(bon)
  SS->>DB: créer lots et mouvements d'entrée
  SS->>DB: bon recu
  BC-->>A: stock mis à jour
```

## Règles de gestion
- Un lot périmé n'est jamais vendu ; le plus proche de la péremption sort en premier.
- Le stock est débité à la validation de la vente.
- L'annulation d'une vente validée remet les quantités dans les lots d'origine.
- Une alerte apparaît quand le stock atteint le seuil ou passe en dessous.
- Chaque ligne de vente garde le prix au moment de l'achat.
- Le QR code mène à une page de vérification avec un code unique non devinable.
