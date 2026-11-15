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
