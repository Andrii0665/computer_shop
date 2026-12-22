DB="computer_shop"
DIR="$(dirname "$0")/../backups"
mkdir -p "$DIR"
FILE="$DIR/${DB}_$(date +%Y-%m-%d_%H-%M-%S).sql"

/opt/lampp/bin/mysqldump -u root --single-transaction --routines \
    --default-character-set=utf8mb4 "$DB" > "$FILE" \
    && chmod 600 "$FILE" \
    && echo "OK: $FILE ($(du -h "$FILE" | cut -f1))" \
    || { echo "FAILED"; rm -f "$FILE"; exit 1; }