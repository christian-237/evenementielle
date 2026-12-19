#!/usr/bin/env bash
# ============================================================
# Crée une archive ZIP prête à envoyer sur LWS.
#
# Usage :
#   bash deploy/build-lws.sh [chemin-de-sortie.zip]
#
# Par défaut : ../evenementielle-lws.zip
#
# L'archive contient une base SQLite vierge (storage/database.sqlite)
# avec le schéma et le compte admin par défaut.
# ============================================================
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
DEFAULT_OUT="$(dirname "$ROOT")/evenementielle-lws.zip"
OUT="${1:-$DEFAULT_OUT}"

# Chemin absolu (le script change de dossier pour ajouter la base SQLite)
mkdir -p "$(dirname "$OUT")"
OUT="$(cd "$(dirname "$OUT")" && pwd)/$(basename "$OUT")"

cd "$ROOT"

if ! command -v zip >/dev/null 2>&1; then
    echo "Erreur : la commande 'zip' n'est pas installée." >&2
    exit 1
fi

if ! command -v php >/dev/null 2>&1; then
    echo "Erreur : PHP est nécessaire pour générer la base SQLite." >&2
    exit 1
fi

# Sécurité : ne jamais inclure la config locale de développement
if [ -f "config/config.local.php" ]; then
    echo "→ config/config.local.php exclu de l'archive (à recréer sur le serveur)."
fi

rm -f "$OUT"

# Base SQLite vierge, créée hors du projet puis ajoutée à l'archive.
TMP_DIR="$(mktemp -d)"
trap 'rm -rf "$TMP_DIR"' EXIT

php "$ROOT/deploy/init-sqlite.php" --output="$TMP_DIR/storage/database.sqlite" --force >/dev/null

zip -r "$OUT" . \
    -x "config/config.local.php" \
       "storage/database.sqlite" \
       "storage/database.sqlite-wal" \
       "storage/database.sqlite-shm" \
       ".git/*" \
       ".gitignore" \
       ".playwright-mcp/*" \
       "storage/logs/*.log" \
       "public/uploads/events/*" \
       "public/uploads/gallery/*" \
       "public/uploads/guests/*" \
       "public/uploads/temp/*" \
       "deploy/dist/*" \
       "*.zip" \
       ".DS_Store" \
       "Thumbs.db" \
    >/dev/null

# Ajouter la base SQLite vierge au bon emplacement dans le ZIP.
(cd "$TMP_DIR" && zip -q "$OUT" storage/database.sqlite)

echo "✓ Archive créée : $OUT"
echo
echo "Rappel avant mise en ligne :"
echo "  1. Créer config/config.local.php sur le serveur (voir config.local.example.php)."
echo "  2. Choisir 'driver' => 'sqlite' et vérifier 'sqlite_path'."
echo "  3. Mettre 'debug' => false."
echo "  4. Rendre storage/ inscriptible (775) : storage/database.sqlite doit pouvoir être modifié."
echo "  5. Changer le mot de passe admin@admin.com / admin123."
