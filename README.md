# MSTUDiO Contao Personen

Personen-Verwaltung für **Contao 5.7 LTS & Contao 6.x** (`^5.6 || ^6.0`) auf Basis von `tl_member` und `tl_member_group` mit modernen Twig-Frontend-Modulen (Liste & Detail-Reader).

## Funktionen

- **tl_member-Erweiterung:** Akademischer Titel, Qualifikation, Position, Reihenfolge, Profilbild, Hero-Bild, Intro und Vita.
- **Personenliste (`person_list`):** Gruppenfilter (`tl_member_group`), Sortierung (auch nach eigener Reihenfolge), Kontaktdaten, Pagination, Bildgröße (`imgSize`) und optionale Weiterleitungsseite (`jumpTo`).
- **Personen-Reader (`person_reader`):** Detailansicht per `?show=<ID>` mit **expliziter Spaltenauswahl** (keine Passwort-Hashes/Privatdaten) und verpflichtendem Gruppenfilter gegen unbefugte ID-Abfragen.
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
   - Für eine eigene Reihenfolge die Sortierung **Eigene Reihenfolge** wählen und beim Mitglied im Feld **Reihenfolge** Zahlen eintragen (z. B. 10, 20, 30). Personen mit 0 stehen am Ende.
   - Unter **Kontaktdaten anzeigen** festlegen, welche Angaben öffentlich erscheinen (Telefon, Mobil, Fax, E-Mail, Website). Ohne Auswahl werden keine ausgegeben.
   - Optional unter **Weiterleitung (`jumpTo`)** die Seite mit dem Personen-Reader auswählen (sonst wird dieselbe Seite genutzt).
   - Optional Bildgröße (`imgSize`) und eigenes Twig-Template (`customTpl`) wählen.
2. **Personen-Reader** (`Layout → Module → Personen-Reader`):
   - Dieselben **Mitgliedergruppen** wie in der Liste auswählen. Ohne Auswahl zeigt der Reader nichts an, damit nicht beliebige Mitglieder über `?show=<ID>` abrufbar sind.
   - **Kontaktdaten anzeigen** wie bei der Liste.

## Update von Version 1 oder 2

- Jeden Personen-Reader im Backend öffnen, Mitgliedergruppen und Kontaktdaten auswählen und speichern. Ohne Gruppe bleibt die Ausgabe leer, und auch die E-Mail-Adresse erscheint erst nach Auswahl.
- Angepasste Templates `mod_person_list` und `mod_person_reader` auf die neuen Twig-Templates unter `frontend_module/` umstellen.

## Lizenz

MIT – © Markus Schnagl, [mstudio.de](https://mstudio.de)
