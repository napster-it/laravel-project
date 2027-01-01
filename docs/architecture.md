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

## Arborescence

```text
app/
  Http/
    Controllers/
      Admin/        catalogue, commandes, comptoir, livraisons, stock,
                    tableau de bord, journal, administrateurs
      Auth/         connexion, inscription
      Shop/         boutique, panier, commandes du client
    Middleware/     CheckRole
    Requests/       validation des formulaires
  Models/           une classe par entité
  Services/         StockService, VenteService, PanierService,
                    FactureService, Journal
database/           migrations, factories, seeders
resources/views/    vues Blade
routes/             un fichier par module, chargé par web.php
public/css/         epharma.css (charte commune)
tests/Feature/      tests fonctionnels
docs/               conception et architecture
```
