# Navigation par titre

Dans une catégorie de test, publier les billets suivants dans cet ordre, à des dates distinctes. Installer les deux blocs de navigation décrits dans le [README](../README.md).

| Repère | Titre | Langue |
| --- | --- | --- |
| A | Bravo | fr |
| B | Delta | fr |
| C | Alpha | fr |
| D | Bravo | en |
| E | C'est l’été | fr |

Ajouter aussi un brouillon « Bulle » et un billet « Bateau » dans une autre catégorie. Faire les vérifications sans être connecté.

| Tri de la catégorie | Attribut des deux blocs | Parcours avec le lien suivant |
| --- | --- | --- |
| Titre croissant | aucun | C → A → D → E → B |
| Titre décroissant | aucun | B → E → D → A → C |
| Titre croissant | `restrict_to_lang="1"` | C → A → E → B |

Vérifier le parcours inverse avec le lien précédent. Le premier billet n’a pas de lien précédent, le dernier n’a pas de lien suivant. Les deux « Bravo » ont des URL différentes. Le titre du billet courant affiché après les deux blocs doit rester inchangé.

Rétablir le tri par date et comparer les liens aux blocs natifs avec `restrict_to_category="1"`.
