# Dokkena

**Dokkena** (« notre boutique » en tunisien) : la cuisine tunisienne de chez nous, livrée chez vous.

Projet Laravel réalisé en suivant le cours en trois parties :

| Partie | Contenu | État |
| --- | --- | --- |
| 1 | Vitrine Blade : routes, contrôleurs, layout, partiels, contact | ✅ terminée |
| 2 | Base de données, migrations, seeders, CRUD catégories et plats | ✅ terminée |
| 3 | Fortify, rôles et permissions, avis, images, panier | ✅ terminée |
| Plus | Commande en ligne : livraison, à emporter ou sur place, suivi client, gestion par le gérant | ✅ terminé |
| Bonus IA | Ansahni, l'assistante qui compose un menu (Laravel AI SDK + Gemini) | ✅ terminé |
| Bonus MCP | Serveur MCP « Dokkena » (laravel/mcp) : la carte consultable par un assistant IA | ✅ terminé |

## Installation (Laragon)

1. Copier le dossier `dokkena` dans `C:\laragon\www\`, créer la base vide `dokkena` dans MySQL (`utf8mb4_unicode_ci`).
2. Dans le terminal de Laragon :

```bash
cd C:\laragon\www\dokkena
composer install
copy .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate:fresh --seed
php artisan serve
```

3. Ouvrir <http://127.0.0.1:8000>.

`migrate:fresh --seed` recrée toutes les tables et insère les rôles, les comptes de démonstration, les 7 catégories, les 12 plats (photos copiées sur le disque public) et quelques avis.

## Comptes de démonstration

Mot de passe commun : **`Dokkena2026!`** (comptes de test, à supprimer avant toute mise en production).

| Rôle | E-mail | Ce qu'il peut faire |
| --- | --- | --- |
| admin | `admin@dokkena.test` | tout (règle `Gate::before`), page « Rôles et droits », rôles des comptes |
| manager | `manager@dokkena.test` | catégories, plats et commandes (`category.manage`, `dish.manage`, `order.manage`) |
| support | `support@dokkena.test` | modérer les avis, lire les messages (`review.moderate`, `contact.view`) |
| customer | `client@dokkena.test` | panier, avis sur les plats, suppression de ses propres avis |

Tout nouveau compte créé par l'inscription reçoit le rôle `customer`.

## Pages de la partie 1

| Page | URI | Nom de route | Contenu |
| --- | --- | --- | --- |
| Accueil | `/` | `page.home` | Bienvenue et les 3 derniers plats |
| À propos | `/about` | `page.about` | Présentation de Dokkena |
| La carte | `/dishes` | `dish.index` | 12 plats avec `@forelse`, liens vers les fiches |
| Fiche plat | `/dishes/{id}` | `dish.show` | Détail ; identifiant numérique ; 404 si inconnu |
| Contact | `/contact` (GET) | `contact.create` | Formulaire avec `@csrf` |
| Remerciement | `/contact` (POST) | `contact.store` | Récapitulatif des données envoyées |

Cas limites à tester : `/dishes/999` (404, plat inconnu), `/dishes/abc` (404, contrainte `whereNumber`), formulaire vide.

## Partie 2 : base de données et CRUD

| Élément | Détail |
| --- | --- |
| Migrations | `categories` (nom unique) puis `dishes` (clé étrangère `category_id`, `cascadeOnDelete`) |
| Modèles | `Category` (`hasMany`) et `Dish` (`belongsTo`), champs autorisés avec `#[Fillable]` |
| Seeders | `CategorySeeder` puis `DishSeeder`, appelés dans cet ordre par `DatabaseSeeder` |
| Back-office | `/admin` (template AdminLTE 4, licence MIT) : tableau de bord, CRUD des catégories et des plats (7 actions chacun) |
| Formulaires | validation `$request->validate()`, `@error`, `old()`, composants `<x-form.input>`, `<x-form.textarea>`, `<x-alert>` |
| Messages | `->with('success', …)` affiché par `<x-alert>` dans le layout d'administration |
| Pagination | 10 lignes par page dans l'admin, 12 plats sur la carte, `Paginator::useBootstrapFive()`, textes en français (`lang/fr`) |
| N + 1 | `with('category')` et `withCount('dishes')` dans les listes |
| Site public | `/dishes` et `/dishes/{dish}` lisent la base (liaison de modèle → 404 automatique), page `/categories/{category}` |

Routes du back-office : `Route::prefix('admin')->name('admin.')` avec `Route::resource('categories', …)->names('category')` et `Route::resource('dishes', …)->names('dish')`.

> Le back-office n'est pas encore protégé : l'authentification et les rôles arrivent en partie 3.

## Partie 3 : sécurité et authentification

| Critère | Où le trouver |
| --- | --- |
| Authentification Fortify | `config/fortify.php` (inscription, mot de passe oublié, `home` = `/`), `FortifyServiceProvider` (4 vues, 5 essais de connexion par minute), vues `resources/views/auth/`, `CreateNewUser` (rôle `customer`) ; e-mails dans `storage/logs/laravel.log` (`MAIL_MAILER=log`) |
| Rôles, permissions, page des droits | `spatie/laravel-permission` v7, `RolePermissionSeeder`, alias `role` / `permission` dans `bootstrap/app.php`, `permission:` sur chaque route `/admin`, menu en `@can`, `Admin\RoleController` (cases à cocher, `syncPermissions`), `Admin\UserController` (`syncRoles`, pas de modification de son propre rôle), `Gate::before` pour admin |
| Policy et `#[Authorize]` | `ReviewPolicy::delete()` (auteur ou `review.moderate`), `ReviewController` avec `#[Middleware('auth')]`, `#[Middleware('throttle:10,1')]` et `#[Authorize('delete', 'review')]`, bouton en `@can` |
| Form Requests et français | `app/Http/Requests/` (une classe par formulaire d'écriture, `messages()`, `attributes()`), `lang/fr/validation.php`, `auth.php`, `passwords.php`, `APP_LOCALE=fr` |
| Images | `store('dishes', 'public')`, ancienne photo supprimée au remplacement et à la suppression (y compris les plats d'une catégorie supprimée), `File::image()->max(2048)`, accesseur `image_url` avec image par défaut |
| Panier en session | `CartController` (index, add, remove, clear), tableau `[id => quantité]`, prix relus en base, compteur dans le menu |

### Paquets ajoutés

```bash
composer require laravel/fortify
php artisan fortify:install
composer require spatie/laravel-permission
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan lang:publish
php artisan storage:link
```

## Commande en ligne

Le panier (en session) se valide par une vraie commande, sans paiement en ligne : le client paie en espèces à la réception.

| Étape | Détail |
| --- | --- |
| Panier → **Commander** | `checkout.create` : `CheckoutController` porte `#[Middleware('auth')]`, un visiteur passe d'abord par la connexion puis revient |
| Formulaire | livraison (adresse obligatoire), à emporter, ou sur place (numéro de table obligatoire), téléphone tunisien, remarque : `StoreOrderRequest`, messages en français |
| Enregistrement | `DB::transaction` + `lockForUpdate` : stock vérifié, commande et lignes créées, stock diminué, panier vidé ; tout ou rien |
| Tables | `orders` (client, mode, adresse, téléphone, statut, total) et `order_items` (nom et prix recopiés au moment de la commande) |
| Mes commandes | `order.index`, `order.show` : `OrderPolicy` (le client ne voit que les siennes, sinon 403) |
| Gestion | `admin.order.*` avec `permission:order.manage` (gérant) : liste filtrable par statut, changement de statut ; annuler remet les plats en stock |
| Tests | `tests/Feature/OrderTest.php` : 8 tests |

## Bonus IA : Ansahni

**Ansahni** (« conseille-moi » en tunisien) compose un menu à partir d'une demande libre, par exemple « 4 personnes, 60 DT, pas de piquant ». Page : `/ansahni` (route `ansahni.index`).

| Élément | Détail |
| --- | --- |
| Paquet | `laravel/ai` (Laravel AI SDK, cours chapitre 8.2), fournisseur **Gemini** |
| Agent | `app/Ai/Agents/AnsahniAgent.php` : `#[Provider(Lab::Gemini)]`, `#[UseCheapestModel]`, `#[Timeout(30)]`, consignes en français et carte du jour (plats en stock uniquement) |
| Sortie structurée | `HasStructuredOutput` + `schema()` : `message` et `items` (`dish_id`, `quantity`) |
| Sécurité | l'application ne fait pas confiance à l'IA : chaque plat est revérifié en base, la quantité est limitée au stock, le total est calculé côté serveur |
| Protection | `AskAnsahniRequest` (Form Request), `#[Middleware('throttle:5,1')]`, erreur affichée proprement si la clé manque ou si le quota est atteint |
| Panier | « Tout ajouter au panier » (`ansahni.cart`, `AddMenuToCartRequest`) remplit le même panier en session |

Installation :

```bash
composer require laravel/ai
```

Puis, dans `.env`, la clé gratuite obtenue sur Google AI Studio (jamais sur GitHub) :

```
GEMINI_API_KEY=votre_clé
```

## Bonus MCP : serveur Dokkena

Le **Model Context Protocol** (MCP) permet à un assistant IA (Claude Desktop, MCP Inspector…) d'utiliser les données d'une application. Dokkena expose sa carte avec le paquet officiel `laravel/mcp`. Le serveur est **en lecture seule** : aucun outil ne modifie la base.

| Élément | Fichier | Rôle |
| --- | --- | --- |
| Serveur | `app/Mcp/Servers/DokkenaServer.php` | nom, version, consignes en français |
| Outil | `app/Mcp/Tools/SearchDishesTool.php` | chercher des plats : mot-clé, catégorie, prix max, sans piquant, sans allergène, en stock |
| Outil | `app/Mcp/Tools/GetDishTool.php` | fiche d'un plat avec note moyenne et derniers avis |
| Ressource | `app/Mcp/Resources/MenuResource.php` | `dokkena://menu` : la carte complète en Markdown |
| Prompt | `app/Mcp/Prompts/PlanMealPrompt.php` | modèle de demande « menu pour N personnes, budget X » |
| Route | `routes/ai.php` | `Mcp::local('dokkena', DokkenaServer::class)` |
| Tests | `tests/Feature/DokkenaMcpTest.php` | 7 tests (`php artisan test`) |

Les entrées sont validées avec `$request->validate()` et des messages en français. Les outils portent l'annotation `#[IsReadOnly]`.

```bash
composer require laravel/mcp
php artisan mcp:inspector dokkena   # tester dans le navigateur (Node.js requis)
php artisan test                    # lancer les tests
```

## Organisation du code (partie 1)

```
app/Http/Controllers/PageController   accueil et à propos
app/Http/Controllers/DishController   liste et fiche des plats (404)
app/Http/Controllers/ContactController formulaire GET / POST
resources/views/layouts/app           layout unique (@yield('title'), @yield('content'))
resources/views/partials/             navbar, footer, page-header, dish-card
resources/views/pages|dishes|contact  une vue par page
resources/views/errors/404            page 404 personnalisée
public/css/dokkena.css                thème clair de Dokkena, chargé après le CSS du template
```

## Sortie de `php artisan route:list --except-vendor`

> À remplacer par la sortie complète après la partie 3. Ci-dessous : la sortie de la partie 1.


```
  GET|HEAD   / ........................... page.home › PageController@home
  GET|HEAD   about ...................... page.about › PageController@about
  GET|HEAD   contact ........... contact.create › ContactController@create
  POST       contact .............. contact.store › ContactController@store
  GET|HEAD   dishes ................... dish.index › DishController@index
  GET|HEAD   dishes/{id} ................ dish.show › DishController@show

                                                         Showing [6] routes
```

## Template et crédits

- Template **Restoran** de [HTML Codex](https://htmlcodex.com), distribué par [ThemeWagon](https://themewagon.com), licence Creative Commons Attribution 4.0 (voir `public/lib/RESTORAN-LICENSE.txt`). Le lien de crédit est conservé dans le pied de page, comme l'exige la licence.
- Thème clair Dokkena (`public/css/dokkena.css`) : fond crème, bleu Sidi Bou Saïd, terracotta pour les prix, polices Inter et Fraunces.
- Les images de `public/img/dishes/` sont provisoires : remplacez-les par de vraies photos **en gardant le même nom de fichier** (format 4:3 conseillé, par exemple 800 × 600), puis relancez `php artisan migrate:fresh --seed` pour les copier sur le disque public.
- Back-office : template [AdminLTE 4](https://adminlte.io) (licence MIT), fichiers dans `public/adminlte/`.
