# Changelog

## 7.1 — 2026-11-07

- Enforces some verification before registering module

## 7.0 — 2026-08-03

- Use App::url()-&gt;isType() where it is relevant
- Avoid using magic methods for user preferences and blog settings (2.39+)
- Forgot these ones
- Use MetaRecord::strField(), MetaRecord::intField() and MetaRecord::boolField() whenever is possible
- Review icon colors (DC 2.39+)

## 6.2 — 2026-04-11

- DA -&gt; DC

## 6.1 — 2025-09-22

- Use backend services rather than static calls

## 6.0.1 — 2025-09-12

- Fix test on counter per categories

## 6.0 — 2025-09-07

- DC 2.36 compliance

## 5.0.3 — 2025-09-12

- Rollback to pre 2.36
- Fix test on counter per categories

## 5.0.1 — 2025-08-31

- Fix Hidden value type

## 5.0 — 2025-05-05

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 4.2 — 2024-09-13

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 4.1 — 2023-10-27

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 4.0 — 2023-10-25

- Use instanced item constants rather than interface ones
- 2.28 compliance

## 3.0 — 2023-08-23

- Dotclear 2.27 compliance, PHP 8.1+

## 2.1.1 — 2023-06-27

- Add local static $init variable

## 2.1 — 2023-06-20

- Use dcCore::app()-&gt;adminurl-&gt;redirect() rather than Http::redirect()

## 2.0.1 — 2023-06-12

- Don't do things in frontend if plugin disabled

## 2.0 — 2023-06-02

- Switch to namespace
- Prepare 2.26

## 1.1 — 2022-12-18

- 2.24 compliance

## 1.0 — 2022-11-28

- Avoid notice on new installation

## 0.9 — 2022-11-19

- 2.24 compliance

## 0.8 — 2022-08-15

- Update default branch in _define.php for alternative repository
- Add alternative repository
- Add support/details URL
- Cleanup from HG repo
- short notation for array (array() → [])

## 0.7 — 2018-08-13

- Publish 0.7 release
- Use specialized input fields (color, email, url, number, …) where is relevant

## 0.6 — 2018-02-02

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 0.5 — 2018-01-29

- Add nb of entries per page parameter, 0.5 release
- Removed tag da

## 0.4 — 2016-02-09

- 2.9 compliance, string → array for orders setting, next release will be 0.4
- Using dcPage::cssLoad, dcPage::jsLoad and dcPage::getPF is a better way to load plugin resources

## 0.3 — 2013-10-04

- new _define.php
- Cope with new favorites system
- New icon
- New notices system
- new icons
- Cope with new breadcrumb
- No more $GLOBALS at top level, and various
- 2.6 compliance
- Autres correctifs et améliorations.

## 0.2 — 2013-03-16

- Version 0.2
- harmonize &lt;label&gt;&lt;/label&gt; in forms
- Now uses core message function (dcPage::message)
- Add missing files
- Revert to original name and desc in define.php of plugins. Localized versions are not required here.
- Silent mode if no settings already registered for the current blog

## 0.1 — 2012-05-14

- First working code
- Mise en place behavior 2.4
