# Diagnostic : Sitemap daté de 2018 dans Google Search Console

## Problème identifié
Yoast SEO indique le sitemap `https://www.benezra.fr/sitemap_index.xml`, mais Google Search Console affiche une date de 2018 pour ce sitemap.

## Comprendre les deux dates de Search Console

Dans le rapport **Sitemaps** (menu de gauche → Sitemaps), il y a deux colonnes qui se ressemblent mais ne veulent pas dire la même chose :

| Colonne | Signification |
|---|---|
| **Envoyé** (Submitted) | Date à laquelle ce sitemap a été soumis à Google **pour la première fois**. Ne change jamais, même si le contenu est mis à jour tous les jours. |
| **Dernière lecture** (Last read) | Date à laquelle Google a **réellement récupéré et lu** le fichier XML. Doit être récente (quelques jours à quelques semaines). |

### ✅ Si c'est la colonne "Envoyé" qui affiche 2018
**C'est normal.** Cela veut simplement dire que ce sitemap (ou une version antérieure sous la même URL) a été déclaré à Google pour la première fois en 2018. Rien d'inquiétant tant que "Dernière lecture" est récente et que le statut est "Réussite".

### ⚠️ Si c'est la colonne "Dernière lecture" qui affiche 2018
**Ce n'est pas normal.** Cela signifie que Google n'a pas relu ce sitemap depuis 2018, ce qui peut expliquer une mauvaise indexation des pages récentes.

## Causes possibles si "Dernière lecture" est bloquée en 2018

### 1. Sitemap orphelin d'un ancien plugin SEO
Avant Yoast, le site utilisait peut-être un autre plugin (All in One SEO, Rank Math, un sitemap généré manuellement, etc.) qui soumettait une URL différente, par exemple `sitemap.xml` au lieu de `sitemap_index.xml`. Cette ancienne entrée peut être restée dans la liste des sitemaps de Search Console, non supprimée, et pointer vers un fichier qui n'existe plus ou n'est plus maintenu.

**Vérification :** dans le rapport Sitemaps, regardez s'il y a **plusieurs lignes** (ex: `sitemap.xml` ET `sitemap_index.xml`). Si l'ancienne ligne de 2018 correspond à une URL différente de celle donnée par Yoast, c'est la source du problème.

### 2. Le sitemap Yoast actuel n'a jamais été soumis
Il est possible que `sitemap_index.xml` (généré par Yoast) n'apparaisse pas du tout dans la liste, et que seule l'ancienne entrée de 2018 soit présente.

### 3. Erreur de lecture empêchant le recrawl
Si le sitemap renvoie une erreur (404, blocage robots.txt, timeout, XML invalide), Google peut échouer silencieusement à le relire et garder l'ancienne date en mémoire.

## Actions à effectuer dans l'ordre

### ✅ Étape 1 : Identifier la bonne date
- Dans Search Console → Sitemaps, vérifiez précisément **quelle colonne** affiche 2018 ("Envoyé" ou "Dernière lecture").

### ✅ Étape 2 : Lister toutes les entrées
- Notez toutes les URLs de sitemaps listées.
- Repérez celles qui ne correspondent pas à `https://www.benezra.fr/sitemap_index.xml`.

### ✅ Étape 3 : Nettoyer les anciennes entrées
- Pour chaque ancienne entrée obsolète (autre que le sitemap Yoast actuel) : cliquez sur les trois points → **Supprimer le sitemap**.

### ✅ Étape 4 : Resoumettre le bon sitemap
- Si `sitemap_index.xml` n'est pas dans la liste (ou après suppression de l'ancien), ajoutez-le manuellement :
  1. Search Console → Sitemaps
  2. Champ "Ajouter un sitemap" → tapez `sitemap_index.xml`
  3. Cliquez sur **Envoyer**

### ✅ Étape 5 : Vérifier l'accessibilité du sitemap
- Ouvrez `https://www.benezra.fr/sitemap_index.xml` dans un navigateur.
- Il doit s'afficher sans erreur et lister des sous-sitemaps (`post-sitemap.xml`, `page-sitemap.xml`, etc.) avec des dates `lastmod` récentes.

### ✅ Étape 6 : Vérifier robots.txt
- Ouvrez `https://www.benezra.fr/robots.txt`
- Vérifiez la présence de la ligne :
  ```
  Sitemap: https://www.benezra.fr/sitemap_index.xml
  ```
- Assurez-vous qu'aucune règle `Disallow` ne bloque l'accès au fichier.

### ✅ Étape 7 : Contrôler le statut après quelques jours
- Revenez sur le rapport Sitemaps 3 à 7 jours après la resoumission.
- Le statut doit passer à "Réussite" avec une "Dernière lecture" récente et un nombre de pages découvertes cohérent avec le site.

## Délais à prévoir

| Étape | Délai |
|---|---|
| Suppression / resoumission du sitemap | Immédiat |
| Première relecture par Google | 24h à quelques jours |
| Mise à jour visible dans le rapport Sitemaps | Quelques jours à 2 semaines |

## Résumé de votre cas
Le lien fourni par Yoast (`sitemap_index.xml`) est le bon format standard pour un site WordPress. La date de 2018 vient très probablement d'une **ancienne entrée non nettoyée** dans Search Console (colonne "Envoyé" d'un sitemap historique, ou un sitemap orphelin d'un ancien plugin). L'action prioritaire est de vérifier le rapport Sitemaps complet, supprimer les entrées obsolètes, et resoumettre `sitemap_index.xml` si nécessaire.
