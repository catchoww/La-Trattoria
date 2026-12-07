#!/bin/sh
set -e

# Les visiteurs peuvent tout modifier : la base repart de /srv/demo.db
# au démarrage, puis toutes les heures tant que le service reste éveillé.
reset_demo() {
    cp /srv/demo.db var/next.db
    DATABASE_URL="sqlite:///$PWD/var/next.db" php bin/console app:demo:seed --no-interaction
    chown www-data:www-data var/next.db
    mv var/next.db var/data.db
}

reset_demo

while sleep 3600; do
    reset_demo || echo "remise à zéro de la démo impossible" >&2
done &

exec apache2-foreground
