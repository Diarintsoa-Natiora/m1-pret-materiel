# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | ETU003252 |
| **Nom et prénom** | ANDRIANASOLO Diarintsoa Natiora |
| **Date** | 28/12/2026 |
| **Durée réelle** | 4 heure|
| **Dépôt public** | https://github.com/Diarintsoa-Natiora/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | Auto evaluation et journal-seance-04 completer|
| **Système et version de PHP** | WIndows et php 8.2.12 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☒ | ☐ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☒ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☒ | ☐ |
| Écrire un test automatisé simple | ☐ | ☒ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☒ | ☐ | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.

- > Absence de controller
- > Absence de model
- > Creation de classe 

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 18 :36 | 1 | j'ai rempli les 5 trous de Database.php et Equipement.php , j'ai aussi cree les 4 methodes | je ne savais pas quelle est la difference entre Sthis-> et Self:: | je me suis documenter et en tirer la bonne reponse
|19:04 | 2 | j'ai rempli les 3 trous de autoload.php et index.php | la difficulte etait vraiment de savoir que fait le fichier autoload, je pouvais pas remplir le prefixe et le '/' de str_replace | je me suis documenter connaitre `App` et `/` `Request` sont les bonnes reponses, j'ai ensuite creer un script pour tester |
|19:43 | 3 |j'ai tout refactoriser tous les codes : creer la classe request pour centraliser les methodes (methode,chemin...) , j'ai ensuite modifier Router pour qu'il creer une instance controller, j'ai defini tous les controller et methodes (Pret et equipement)|j'ai eu des difficulter sur l'emplacement des nouvelles code (ex:   $instance = new $controleur($request); $instance->$methode_controleur(...$trouve); ),j'ai aussi eu des diffculte concernant l'utisation de static et $this->; |j'ai du me documenter , comment instancer le controller dynamiquement, Ne pas utiliser $this dans une fonction static, |
| 30/12/2026 09:30 | 4 | j'ai creer un script qui a permis de tester tous les fonctions| je ne savais pas comment supprimer le databasea cause de la connexion nom fermer| on a utilise if (is_file(DB_FILE)) {unlink(DB_FILE);} apres avoir fermer la connexion par une methode dedie Database:fermer()|
| 10:00| 5 | on a rajouter des regles de getsion et tester si les fichiers sont bien propres | la methode grep a ete pour linux | j'ai utiliser findstr|
| 10:30| 6 | j'ai rajouter une page pour afficher les prets en retard| pas grand chose | |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse :
- static signifie creer  une methode appartenant a  une classe mais pas a une instance
- on a conserve la connexion dans une propriete statique pour qu'elle soit partageable par toutes les methodes de la classe
- self:: permet d'accéder aux propriétés et méthodes statiques de la classe, ou aux constantes de classe.
  $this-> permet d'accéder aux propriétés et méthodes non statiques de l'objet courant. Il nécessite donc une instance de la classe.
**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse :
- Php appelle la fonction chargeur lorsque j'utilise une classe qui n'est pas encore charge en memoire  .
- Si le nom du fichier ne correspond pas, on obtiendra une erreur de not found

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : 
- la methode `erreur()` est public pour que la methode peut etre appelee directement en dehors de l'instance (ici, c'est le router qui l'appelle)
- le regroupement de la validation dans le modele permet de rendre le controller plus leger et permet de le centraliser (pas de duplication et plus de coherent)
**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : 
- les parties qui restent impossibles a tester sont: les routages , les gestions http , les vues, les sessions  car nous sommes dans une ligne de commande sans navigateur,sans server web et sans requete http

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse :
- j'ai juste modifier la fonction valider dans le fichier pret.php (modele)
- par rapport a seance 2, je crois que l'avantage c'est de reconnaitre rapidement  la partie de code a modifier sans pacrourir plusieur fichier et plusieurs ligne,
---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | 9 vervifications, 9 reussies| oui |
| `grep -rn "Database" app/Controllers app/Views` | aucune ligne| oui |
| `grep -rnE echo <html <div app/Models ` | aucune ligne | oui |
| `grep -rnE "\$_GET \$_POST" app/Models app/Views` | aucune ligne| oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) |  les routes sont conserves , mais on appelle la methode controller actuellemt|oui |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : j'ai modifie pret.php , en ajoutant elseif ($date_sortie && $date_retour) {
            $date_sortie_obj = new DateTime($date_sortie);
            $date_retour_obj = new DateTime($date_retour);
            $interval = $date_sortie_obj->diff($date_retour_obj);
            if ($interval->days >14) {
                $erreurs[] = 'La durée du prêt ne peut pas dépasser 14 jours.';
            }
        } dans la fonction valider 
- **Même modification dans la séance 2 : fichiers concernés** : j'ai modifier formulaire.php
- **Conclusion sur la séparation des responsabilités** :la separation permet de suivre et maintenir facilement les codes , ainsi que de garantir une coherenece 

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

**Échange n° 1**

- **Partie / niveau :** partie 1 ,niveau 1PHP — Programmation orientée objet : méthodes statiques et propriétés statiques.
- **Essai seul avant le prompt (durée, résultat) :** J'avais compris que `static` permettait d'appeler une méthode sans initialiser un objet et que la connexion pouvait être conservée dans une propriété statique, mais je ne maîtrisais pas encore la différence entre `self::` et `$this->`.
- **Prompt envoyé :** « Que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ? »
- **Réponse retenue (résumé) :** `static` permet de déclarer une méthode ou une propriété appartenant à la classe plutôt qu'à une instance. Une propriété statique peut être partagée par les différentes instances de la classe. `self::` permet d'accéder aux éléments statiques ou aux constantes de la classe, tandis que `$this->` permet d'accéder aux propriétés et méthodes non statiques de l'objet courant.
- **Réponse rejetée ou modifiée, avec la raison :** Mes deux premières réponses étaient globalement correctes, mais elles ont été précisées pour mieux distinguer les éléments appartenant à la classe et ceux appartenant à une instance.
- **Vérification effectuée (documentation, test dans le navigateur, validateur) :** j'ai directement appler la methode a l'issu du navigateur grace au route deja disponible.
- **Apprentissage (une phrase, avec vos mots) :** `static` permet d'utiliser les éléments d'une classe sans créer d'objet, `self::` fait référence à la classe et `$this->` fait référence à l'objet courant.

**Échange n° 2**

- **Partie / niveau :** partie 2 ,niveau 1 PHP — Autoloading et chargement automatique des classes.
- **Essai seul avant le prompt (durée, résultat) :** Non renseigné.
- **Prompt envoyé :** « À quoi sert cette fonction ? » (accompagné du code utilisant `spl_autoload_register()`).
- **Réponse retenue (résumé) :** `spl_autoload_register()` permet d'enregistrer une fonction qui charge automatiquement les fichiers contenant les classes lorsqu'elles sont utilisées. Le code vérifie le préfixe du namespace, construit le chemin du fichier avec `substr()` et `str_replace()`, vérifie son existence avec `is_file()`, puis le charge avec `require`.
- **Réponse rejetée ou modifiée, avec la raison :** Aucune réponse rejetée. Une précision a été apportée : le remplacement des antislashs par `/` correspond à une convention de nommage personnalisée et non au fonctionnement habituel de PSR-4.
- **Vérification effectuée (documentation, test dans le navigateur, validateur) :** Non renseignée.
- **Apprentissage (une phrase, avec vos mots) :** L'autoloading permet de charger automatiquement les classes PHP lorsqu'elles sont utilisées, sans devoir écrire manuellement un `require` pour chaque fichier.

**Échange n° 3**

- **Partie / niveau :** partie 3, niveau 2 PHP — Architecture MVC et gestion des requêtes HTTP.
- **Essai seul avant le prompt (durée, résultat) :** pas encore d'essaie , mais je voulais savoir a quoi va servir la classe request.
- **Prompt envoyé :** « À quoi sert le Request ? »
- **Réponse retenue (résumé) :** La classe `Request` représente une requête HTTP et centralise les informations envoyées par le navigateur : méthode HTTP, URL, paramètres GET, données POST et éventuellement les en-têtes HTTP. Elle transmet ces informations au routeur pour identifier la route correspondante.
- **Réponse rejetée ou modifiée, avec la raison :** Aucune réponse rejetée. La distinction entre `Request` et `Router` a été précisée : Request récupère les informations, tandis que Router détermine l'action à exécuter.
- **Vérification effectuée (documentation, test dans le navigateur, validateur) :** j'ai directement tester dans le navigateur.
- **Apprentissage (une phrase, avec vos mots) :** La classe Request récupère et centralise les informations d'une requête HTTP pour permettre au routeur de traiter correctement la demande du navigateur.

**Échange n° 4**

- **Partie / niveau :** PHP — Partie 3, niveau 2 : classe Request.
- **Essai seul avant le prompt (durée, résultat) :** J'avais essayé de créer les méthodes `methode()`, `chemin()`, `get()` et `post()`. Les méthodes `methode()` et `chemin()` étaient globalement correctes, mais j'avais des difficultés avec `trim()` et `??`.
- **Prompt envoyé :** « Voici la demande : Request : `methode()`, `chemin()` (sans paramètres ni barre finale), `get($cle)` et `post($cle)` qui renvoient une chaîne nettoyée par `trim`. Veuillez relire mon code. »
- **Réponse retenue (résumé) :** Déclarer les quatre fonctions comme méthodes d'une classe `Request`. Utiliser `methode(): string` pour récupérer la méthode HTTP, `chemin(): string` pour récupérer le chemin sans paramètres ni barre finale, et `get()` / `post()` pour récupérer les données en vérifiant leur existence et leur type avant d'appliquer `trim()`. Les méthodes `get()` et `post()` peuvent retourner `?string`.
- **Réponse rejetée ou modifiée, avec la raison :** Les versions initiales de `get()` et `post()` utilisant `trim($_GET[$cle]) ?? null` et `trim($_POST[$cle]) ?? null` ont été rejetées, car `trim()` était exécuté avant la vérification avec `??`. Il fallait également intégrer les fonctions dans une classe `Request`.
- **Vérification effectuée (documentation, test dans le navigateur, validateur) :** directement dans le navigateur.
- **Apprentissage (une phrase, avec vos mots) :** Avant d'utiliser `trim()`, je dois vérifier que la clé existe et que sa valeur est une chaîne de caractères, puis retourner la valeur nettoyée ou `null`.

**Échange n° 5**

- **Partie / niveau :** PHP — Partie 3, niveau 3 : classe Router.
- **Essai seul avant le prompt (durée, résultat) :** J'avais créé le constructeur, la recherche des routes avec `preg_match()`, la vérification de la méthode HTTP et la gestion des erreurs 404 et 405. Cependant, je n'avais pas correctement intégré la création du contrôleur.
- **Prompt envoyé :** « Voici la demande : Router : reçoit la table des routes, trouve la route qui correspond, crée le contrôleur avec la requête et appelle sa méthode avec les paramètres capturés ; 404 et 405 comme à la séance 3. Veuillez relire mon code. »
- **Réponse retenue (résumé) :** Le constructeur reçoit le tableau des routes et le stocke dans `$this->routes`. La méthode `repartir()` doit être non statique pour accéder à cette propriété. Le routeur récupère la méthode HTTP et le chemin avec Request, recherche la route avec `preg_match()`, vérifie la méthode HTTP, extrait les paramètres capturés, crée le contrôleur avec la requête et appelle sa méthode en lui transmettant les paramètres. Il conserve également la distinction entre les erreurs 404 et 405.
- **Réponse rejetée ou modifiée, avec la raison :** `public static function repartir()` a été remplacé par `public function repartir()`, car `$routes` est une propriété d'instance. `self::$routes` a été remplacé par `$this->routes`. L'appel direct de `$action(...)` a été remplacé par la création d'une instance du contrôleur et l'appel de sa méthode. La conversion systématique des paramètres avec `array_map('intval', ...)` a également été retirée pour conserver les valeurs capturées.
- **Vérification effectuée (documentation, test dans le navigateur, validateur) :** Direct navigateur.
- **Apprentissage (une phrase, avec vos mots) :** Le Router reçoit les routes, identifie celle qui correspond à la requête, crée le contrôleur avec Request et appelle la méthode correspondante avec les paramètres récupérés dans l'URL.

**Échange n° 6**

- **Partie / niveau :** partie 4,niveau 2 PHP — SQLite : suppression d'un fichier et gestion des connexions.
- **Essai seul avant le prompt (durée, résultat) :** Je rencontrais le message `Resource temporarily unavailable` et je cherchais à supprimer le fichier SQLite pour résoudre le problème.
- **Prompt envoyé :** « Comment supprimer un fichier (SQLite), pour éviter Resource temporarily unavailable ? »
- **Réponse retenue (résumé) :** Avant de supprimer un fichier SQLite, il faut s'assurer qu'aucune connexion active ne l'utilise. Avec PDO, `$pdo = null` permet de libérer une connexion lorsqu'il n'existe plus d'autres références. En PHP, `file_exists()` permet de vérifier l'existence du fichier et `unlink()` de le supprimer. 
- **Réponse rejetée ou modifiée, avec la raison :** Aucune réponse rejetée. Une précision a été apportée : supprimer le fichier ne garantit pas à lui seul la résolution du problème si un autre processus ou logiciel conserve une connexion ouverte.
- **Vérification effectuée (documentation, test dans le navigateur, validateur) :** direct dans la ligne de commande.
- **Apprentissage (une phrase, avec vos mots) :** Avant de supprimer une base SQLite, je dois fermer les connexions qui l'utilisent, puis supprimer le fichier avec `unlink()` .
---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `PHP Fatal error: Uncaught Error: Class "App\Models\Equipement" not found` dans `app\essai.php:4` | L'autoloader et la configuration n'étaient pas correctement chargés dans le fichier de test. | Ajouter `require __DIR__ . '/../config/config.php';` et `require __DIR__ . '/autoload.php';` dans `essai.php`. | Charger la configuration et l'autoloader avant d'utiliser les classes de l'application. |
| `Warning: require(.../public/app/autoload.php): Failed to open stream: No such file or directory` dans `public\index.php:3` | Le chemin de chargement était incorrect, car la constante `RACINE` ne correspondait pas au dossier racine attendu. | Corriger la définition de `RACINE` dans `config.php` pour qu'elle pointe vers le dossier principal du projet. | Vérifier les chemins construits avec `__DIR__` et `RACINE` en tenant compte de l'emplacement réel des fichiers. |
| `Fatal error: Uncaught Error: Class "App\Controllers\Controller" not found` dans `app\Controllers\AccueilController.php:4` | La classe `Controller` n'était pas correctement référencée dans le contrôleur. | Ajouter `use App\Core\Controller;` en haut du fichier `AccueilController.php`. | Vérifier le namespace et les instructions `use` lors de l'utilisation d'une classe située dans un autre namespace. |
| Plusieurs pages s'affichaient ou s'écrasaient lors de l'accès à `localhost:8000`. | Le routeur continuait à parcourir les routes après avoir exécuté le contrôleur correspondant. | Ajouter `return;` après l'appel de la méthode du contrôleur pour arrêter le traitement. | Toujours arrêter le parcours des routes après avoir trouvé et exécuté la route correspondante. |
| `Fatal error: Uncaught Error: Using $this when not in object context` dans `app\Models\Equipement.php:63` | La méthode `historique()` était statique, mais utilisait `$this->`, réservé aux méthodes appelées sur une instance. | Ne pas utiliser `$this->` dans une méthode statique. Utiliser `self::` pour accéder aux éléments statiques ou rendre la méthode non statique si elle doit accéder à l'objet courant. | Vérifier si une méthode est déclarée `static` avant d'utiliser `$this`. |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : j'ai choisi B
- **Démarche suivie** : idnetifier la fonction qui valide le formulaire et ajouter la condition
- **Résultat** (captures dans `journal/seance-04/captures/`) :

- **Limites constatées** : il s'agit d'une page qui liste les prets en retard sans notif du emprunder ni action dedie,

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> modele : communication (recupereration et insertion) avec la base de donner, avec les traitements des donnees
> vue: affichage des donnees cotes interface utilisateur
> controller : transmettre les demandes du navigateur vers les modeles appropries

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> 
• Contrôleur -> Modèle (autorisé) | Modèle -> Contrôleur / Vue / $_POST (interdit)

• Contrôleur -> Vue (autorisé) | Vue -> Modèle / Database / $_GET (interdit)

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> il permet de initialiser les classes utilisees , sans utiliser require

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> cela permet de garantir la fiabilite des fonctions , sans encore dependre des requetes du navigateur

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> methode static appartient a la classe elle meme et peut etre appeler sans l'initialiser(exemple: Pret::Retard()) ,une methode d'instance s'execute sur un objet apres avoir initialiser, (exemple: $request->get())

**6. Deux limites de ce MVC fait maison**

> il ne gere pas encore les reponses JSOn et les Validations ne sont pas encore centraliser

---

## 9. Bilan

- **Une notion maintenant claire** : l'initialisation des classes avec les methodes static et mehode d'instance
- **Une notion encore floue** : integrer une fonctinalite dans le Core
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :aucune
- **Part du travail assistée par l'IA** (estimation en %) :30 %
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. Le chargement automatique des classes
  2. Le routeur HTTP
  3. La validation des données ou le rendu des vues
- **Question à poser en début de séance 5** :
-> comment le composer pourra-t-ilnous rendre utile ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☒ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☒ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☒ | ☐ |
| Écrire un test automatisé simple | ☐ | ☐ | ☒ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ ] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-04/` du dépôt public
- [ ] Captures dans `journal/seance-04/captures/`
- [ ] Sources placées dans `seance-04/`, commits poussés
- [ ] Tag `seance-04` créé et poussé
