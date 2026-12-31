# catOrder

[![Release](https://img.shields.io/github/v/release/franck-paul/catOrder)](https://github.com/franck-paul/catOrder/releases)
[![Date](https://img.shields.io/github/release-date/franck-paul/catOrder)](https://github.com/franck-paul/catOrder/releases)
[![Issues](https://img.shields.io/github/issues/franck-paul/catOrder)](https://github.com/franck-paul/catOrder/issues)
[![License](https://img.shields.io/github/license/franck-paul/catOrder)](https://github.com/franck-paul/catOrder/blob/main/LICENSE)

## Présentation

Permet de définir l’ordre des billets au sein des catégories.

## Navigation entre les billets d’une catégorie

Pour suivre le classement par titre dans le billet, remplacez les blocs de navigation de `post.html` par ceux de catOrder, en conservant leur contenu.

```html
<tpl:CatOrderEntryPrevious>
  <a rel="prev" href="{{tpl:EntryURL}}">{{tpl:EntryTitle encode_html="1"}}</a>
</tpl:CatOrderEntryPrevious>
<tpl:CatOrderEntryNext>
  <a rel="next" href="{{tpl:EntryURL}}">{{tpl:EntryTitle encode_html="1"}}</a>
</tpl:CatOrderEntryNext>
```

Ces deux blocs restent dans la catégorie du billet. Ajoutez `restrict_to_lang="1"` pour ne retenir que les billets de même langue. Si la catégorie n’est pas triée par titre, ils utilisent la navigation chronologique de Dotclear. Les blocs habituels `EntryPrevious` et `EntryNext` restent disponibles.
