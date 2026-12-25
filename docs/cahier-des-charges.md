# Cahier des charges : E-pharma

Structure suivie : [Rédaction d'un document Cahier des Charges, Pr. Khalid Nafil](https://knafil.blogspot.com/2017/10/redaction-dun-document-cahier-des.html)

## 1. Contexte et définition du problème
Une pharmacie qui suit son stock et ses ventes à la main, ou avec des outils séparés, s'expose à des ruptures, à des médicaments périmés non repérés et à une traçabilité faible. Ses clients doivent se déplacer pour savoir si un produit est disponible.

E-pharma est une application web qui centralise le stock, les ventes (comptoir et en ligne avec livraison) et les utilisateurs.

**Contraintes principales :** Laravel, respect des ordonnances, protection des données des clients, délai du projet universitaire.

## 2. Objectifs
| # | Objectif | Indicateur mesurable |
| --- | --- | --- |
| O1 | Fiabiliser le stock | 100 % des entrées et sorties enregistrées comme mouvements |
| O2 | Ne pas vendre de produit périmé | 0 vente sur un lot périmé |
| O3 | Anticiper les ruptures | Alerte affichée dès que le seuil est atteint |
| O4 | Contrôler les ordonnances | 100 % des commandes concernées validées par un admin |
| O5 | Encaisser vite au comptoir | Vente de 3 produits saisie en moins d'une minute |
| O6 | Informer le client | Statut de livraison consultable à tout moment |

## 3. Périmètre
**Cible :** une seule pharmacie, son personnel et ses clients adultes. **Plateforme :** application web responsive.

| Inclus | Exclu |
| --- | --- |
| Catalogue, lots, stock | Paiement en ligne (paiement à la livraison ou au comptoir) |
| Ventes comptoir et en ligne | Application mobile native |
| Ordonnance, suivi de livraison | Géolocalisation du livreur |
| Fournisseurs et bons de commande | Gestion de plusieurs pharmacies |
| Tableau de bord, journal, facture PDF avec QR | Comptabilité, assurance maladie |

## 4. Parties prenantes
| Partie prenante | Intérêt | Implication |
| --- | --- | --- |
| Client | Direct | Commande et suit sa livraison |
| Admin (pharmacien) | Direct | Gère stock, ventes, ordonnances |
| SuperAdmin (responsable) | Direct | Gère les admins, consulte le journal |
| Livreur | Indirect | Livre ; l'admin met à jour le statut |
| Fournisseur | Indirect | Reçoit les bons hors application |
| Équipe projet | Direct | Conçoit et développe |
| Professeur encadrant | Direct | Supervise et évalue |

## 5. Besoins fonctionnels
Priorités : **P1** indispensable, **P2** importante, **P3** complémentaire.

| ID | Objectif | Description | Contraintes / règles de gestion | Priorité |
| --- | --- | --- | --- | --- |
| BF01 | Sécuriser l'accès | Inscription client, connexion, rôles | Admins créés par le superadmin | P1 |
| BF02 | Gérer le catalogue | Médicaments et catégories | Principe actif, dosage, forme, prix, seuil | P1 |
| BF03 | Suivre le stock | Lots et mouvements | Lot avec date de péremption ; sortie FEFO | P1 |
| BF04 | Vendre au comptoir | Saisie d'une vente | Stock suffisant, débit transactionnel | P1 |
| BF05 | Vendre en ligne | Panier et commande avec adresse | Compte client obligatoire | P1 |
| BF06 | Contrôler l'ordonnance | Envoi d'une photo, validation | Exigée selon le médicament ; fichier privé | P1 |
| BF07 | Suivre la livraison | En attente, préparée, en route, livrée | Seul l'admin change le statut | P1 |
| BF08 | Alerter | Stock bas et péremption proche | Seuil par médicament ; délai de 90 jours | P1 |
| BF09 | Piloter | Tableau de bord | Ventes du jour, meilleurs produits, risques | P2 |
| BF10 | Proposer une alternative | Équivalents génériques | Même principe actif, dosage et forme | P2 |
| BF11 | Réapprovisionner | Fournisseurs, bons, réception | La réception crée les lots | P3 |
| BF12 | Tracer | Journal d'activité | Lecture seule, réservé au superadmin | P3 |
| BF13 | Facturer | PDF avec QR code | Code de vérification unique non devinable | P3 |

## 6. Besoins non fonctionnels
| ID | Qualité | Exigence |
| --- | --- | --- |
| BNF01 | Performance | Page affichée en moins de 5 s |
| BNF02 | Sécurité | Mots de passe hachés, protection CSRF, contrôle du rôle sur chaque route protégée |
| BNF03 | Confidentialité | Ordonnance visible seulement par son propriétaire et les admins |
| BNF04 | Fiabilité | Aucun stock négatif, même avec des ventes simultanées |
| BNF05 | Ergonomie | Utilisable sur ordinateur et téléphone |
| BNF06 | Maintenabilité | Architecture MVC avec services, code versionné sur Git |

## 7. Besoins techniques
PHP, Laravel, Blade, Eloquent, MySQL, Composer, Git et GitHub.

Voir aussi la [conception](conception.md) et l'[architecture](architecture.md).
