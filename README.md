# Fundus

Moodle Plugin für die Fundus Plattform.

Dieses Repository enthält den Code für das Moodle-Plugin `local_fundus`.
In Moodle liegt das Plugin unter `public/local/fundus`.

## Mit VS Code bearbeiten

Installiere VS Code unter Windows und die Erweiterung **WSL**.
Öffne Ubuntu (WSL) und starte VS Code im Plugin-Ordner:

```bash
cd ~/projects/fundus
code .
```

Bearbeite und speichere die Dateien direkt in VS Code. Das Projekt bleibt dabei
in WSL; eine zweite Kopie unter Windows ist nicht nötig.

Die Einrichtung und das lokale Testen mit Moodle findest du in der
[`fundus-deploy`-README](https://github.com/Fundus-Verkaufsplattform/fundus-deploy#lokal-installieren-ubuntu-wsl).

## Änderungen teilen

Erstelle für Änderungen einen eigenen Branch:

```bash
git switch -c feature/meine-aenderung
```

Nach der Bearbeitung kannst du deine Änderungen pushen:

```bash
git add .
git commit -m "Beschreibung der Änderung"
git push -u origin feature/meine-aenderung
```

Öffne anschließend auf GitHub einen Pull Request nach `main`.

## Qualitätssicherung & CI

Pull Requests und Pushes auf `main` werden automatisch über GitHub Actions
(`.github/workflows/ci.yml`) geprüft. Neben PHP-8.4-Syntax, Sprachdatei-Parität
(`lang/en` und `lang/de`) sowie Conventional-Commits-PR-Titeln setzen wir das
offizielle [Moodle Plugin CI (`moodlehq/moodle-plugin-ci`)](https://github.com/moodlehq/moodle-plugin-ci)
gegen Moodle 5.3 ein (`phplint`, `validate`, `phpcs`, `phpdoc`, `savepoints` und
`mustache`).

Die zugehörigen Code-, Commit- und Branch-Konventionen stehen im
[Style Guide](docs/STYLE_GUIDE.md).
