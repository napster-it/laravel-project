# Architecture

## Couches

```mermaid
flowchart LR
  N[Navigateur] --> R[Routes]
  R --> M[Middleware auth et rôle]
  M --> C[Contrôleurs]
  C --> FR[Form Requests]
  C --> S[Services]
  C --> V[Vues Blade]
  S --> E[Modèles Eloquent]
  E --> DB[(MySQL)]
```

## Arborescence prévue

```text
app/
  Http/
    Controllers/
      Admin/        Medicament, Lot, Vente, Ordonnance, Livraison,
                    Fournisseur, BonCommande, Dashboard
      SuperAdmin/   Admin, JournalActivite
      Client/       Catalogue, Commande, Suivi
    Middleware/     CheckRole
    Requests/       validation des formulaires
  Models/           une classe par entité du diagramme
  Services/         StockService, VenteService, FactureService
database/
  migrations/
  seeders/          compte superadmin, données de démonstration
resources/views/    layouts/ admin/ superadmin/ client/
routes/web.php      groupes par rôle
docs/               conception et architecture
```
