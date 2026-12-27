#!/bin/sh
# db-restore en un MySQL desechable, que se crea y se borra aquí. No toca los contenedores ni los datos
# del proyecto. Se ejecuta en el ordenador, con Docker:
#   sh tests/scripts/db-restore.sh
set -eu
cd "$(dirname "$0")/../.."

# En Git Bash, pwd -W da la ruta de Windows que entiende Docker, y las rutas de dentro no se convierten.
root=$(pwd -W 2>/dev/null || pwd)
export MSYS_NO_PATHCONV=1
container="db-restore-test-$$"
backups="storage/framework/testing/$container"
mkdir -p "$backups"
trap 'docker rm -f -v "$container" > /dev/null; rm -r "$backups"' EXIT

docker run -d --name "$container" \
    -e MYSQL_DATABASE=habit_tracker -e MYSQL_USER=habit_tracker -e MYSQL_PASSWORD=desechable \
    -e MYSQL_RANDOM_ROOT_PASSWORD=yes \
    -v "$root/docker/mysql:/docker-entrypoint-initdb.d:ro" \
    -v "$root/docker/mysql-bin/db-backup:/usr/local/bin/db-backup:ro" \
    -v "$root/docker/mysql-bin/db-restore:/usr/local/bin/db-restore:ro" \
    -v "$root/$backups:/backups" \
    mysql:9.7 > /dev/null
until docker exec "$container" mysqladmin ping -h 127.0.0.1 --silent > /dev/null 2>&1; do sleep 2; done

sql() {
    docker exec -e MYSQL_PWD=desechable "$container" mysql -uhabit_tracker -N -e "$1"
}
rows() {
    sql 'select count(*) from habit_tracker.habits' 2>/dev/null || echo 'sin base'
}
# Respuestas a las preguntas, copia y base. Deja la salida en $out y el código en $code.
restore() {
    code=0
    out=$(printf "$1" | docker exec -i "$container" db-restore "$2" "$3" 2>&1) || code=$?
}

failed=0
expect() {
    if [ "$2" = "$3" ]; then
        echo "OK   $1"
    else
        echo "FAIL $1: se esperaba '$3' y salió '$2'"
        echo "$out" | sed 's/^/     /'
        failed=1
    fi
}
says() {
    case $out in *"$2"*) expect "$1" yes yes ;; *) expect "$1" no yes ;; esac
}

sql 'create table habit_tracker.habits (id int); insert into habit_tracker.habits values (1), (2), (3)'
out=$(docker exec "$container" sh -c 'db-backup && db-backup')
expect 'dos copias seguidas no se pisan' "$(echo "$out" | sort -u | wc -l | tr -d ' ')" 2
sleep 1
good=$(docker exec "$container" db-backup | sed 's|.*backups/||')
# El nombre de una copia lleva los segundos: sin esta pausa, la copia previa pisaría a la buena.
sleep 1

sql 'delete from habit_tracker.habits'
restore 'no\n' "$good" habit_tracker
expect 'primera confirmación rechazada: código' "$code" 1
expect 'primera confirmación rechazada: no cambia nada' "$(rows)" 0

restore 'habit_tracker\n' "$good" habit_tracker
expect 'caso normal: código' "$code" 0
expect 'caso normal: filas restauradas' "$(rows)" 3
says 'caso normal: recuerda parar la aplicación' 'docker compose stop app'

sql 'drop database habit_tracker'
restore 'habit_tracker\nno\n' "$good" habit_tracker
expect 'sin base, segunda confirmación rechazada: código' "$code" 1
expect 'sin base, segunda confirmación rechazada: no cambia nada' "$(rows)" 'sin base'
restore 'habit_tracker\nhabit_tracker\n' "$good" habit_tracker
expect 'repetir la primera confirmación no vale como segunda' "$(rows)" 'sin base'
restore 'habit_tracker\n' "$good" habit_tracker
expect 'sin respuesta a la segunda confirmación: no cambia nada' "$(rows)" 'sin base'
restore 'habit_tracker\nsin copia\n' "$good" habit_tracker
expect 'sin base, confirmado: código' "$code" 0
expect 'sin base, confirmado: restaurada entera' "$(rows)" 3

printf 'create table half (id int);\nesto no es SQL;\n-- Dump completed\n' > "$backups/broken.sql"
sleep 1
restore 'habit_tracker\n' broken.sql habit_tracker
expect 'copia defectuosa: código' "$code" 1
says 'copia defectuosa: avisa de que la base ha quedado a medias' 'a medias'
back=$(echo "$out" | grep -o 'docker compose exec mysql db-restore [^ ]*\.sql habit_tracker' || true)
expect 'copia defectuosa: muestra la orden para volver' "${back:+yes}" yes
# La orden que muestra, tal cual salvo "docker compose exec mysql".
sleep 1
restore 'habit_tracker\n' "$(echo "$back" | awk '{print $6}')" habit_tracker
expect 'la orden mostrada recupera lo que había' "$(rows)" 3

sql 'drop database habit_tracker'
restore 'habit_tracker\nsin copia\n' broken.sql habit_tracker
expect 'sin copia previa y copia defectuosa: código' "$code" 1
says 'sin copia previa y copia defectuosa: avisa' 'a medias'
case $out in *'exec mysql db-restore'*) offered=yes ;; *) offered=no ;; esac
expect 'sin copia previa: no ofrece volver' "$offered" no

restore '' "$good" habit_tracker_test
expect 'base de tests: sin confirmación' "$code" 0

exit $failed
