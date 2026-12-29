# MSTUDiO Contao Personen

Personen-Verwaltung für **Contao 5.7 LTS & Contao 6.x** (`^5.6 || ^6.0`) auf Basis von `tl_member` und `tl_member_group` mit modernen Twig-Frontend-Modulen (Liste & Detail-Reader).

## Funktionen

- **tl_member-Erweiterung:** Akademischer Titel, Qualifikation, Position, Profilbild, Hero-Bild, Intro und Vita.
- **Personenliste (`person_list`):** Gruppenfilter (`tl_member_group`), Sortierung, Pagination, Bildgröße (`imgSize`) und optionale Weiterleitungsseite (`jumpTo`).
- **Personen-Reader (`person_reader`):** Detailansicht per `?show=<ID>` mit **expliziter Spaltenauswahl** (keine Passwort-Hashes/Privatdaten) und optionalem Gruppenfilter gegen unbefugte ID-Abfragen.
- **Contao 5.7 & 6.x ready:** Symfony `AbstractBundle`, `FragmentTemplate`, Doctrine DBAL und reine Twig-Templates (`frontend_module/person_list.html.twig`, `frontend_module/person_reader.html.twig`).

## Installation

```bash
composer require mstudio/contao-personen
php vendor/bin/contao-console contao:migrate
php vendor/bin/contao-console cache:clear
```

## Module im Backend einrichten

1. **Personenliste** (`Layout → Module → Personenliste`):
   - Mitgliedergruppen wählen, Sortierung und Elemente pro Seite einstellen.
   - Optional unter **Weiterleitung (`jumpTo`)** die Seite mit dem Personen-Reader auswählen (sonst wird dieselbe Seite genutzt).
   - Optional Bildgröße (`imgSize`) und eigenes Twig-Template (`customTpl`) wählen.
2. **Personen-Reader** (`Layout → Module → Personen-Reader`):
   - Empfohlen: Dieselben **Mitgliedergruppen** wie in der Liste freigeben, damit nur öffentliche Team-Mitglieder über `?show=<ID>` angezeigt werden.

## Lizenz

MIT – © Markus Schnagl, [mstudio.de](https://mstudio.de)
