#!/bin/sh
# Crea la base de datos de los tests, con un usuario que no puede tocar la base real.
# MySQL solo ejecuta este script la primera vez, con el volumen vacío.
set -e
mysql -uroot -p"$MYSQL_ROOT_PASSWORD" <<SQL
CREATE DATABASE habit_tracker_test;
CREATE USER 'habit_tracker_test'@'%' IDENTIFIED BY '$MYSQL_PASSWORD';
GRANT ALL PRIVILEGES ON habit_tracker_test.* TO 'habit_tracker_test'@'%';
SQL
