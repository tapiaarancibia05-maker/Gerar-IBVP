#!/bin/bash
# Crea symlinks slug.pdf -> archivo real para descargas en artículos distintivos.
set -euo pipefail

DIR="/var/www/html/wp-content/uploads/2021/01"
cd "$DIR"

link_if_missing() {
  local slug="$1"
  local target="$2"
  if [[ -f "$target" && ! -e "${slug}.pdf" ]]; then
    ln -sf "$target" "${slug}.pdf"
    echo "linked ${slug}.pdf -> $target"
  fi
}

link_if_missing "como-evangelizar-a-los-hijos" "Co"*"mo-Evangelizar-a-los-Hijos.pdf"
link_if_missing "divorcio-y-nuevo-matrimonio" "Divorcio-y-Nuevo-Matrimonio.pdf"
link_if_missing "el-catolicismo-romano" "El-Catolicismo-Romano.pdf"
link_if_missing "el-don-de-lenguas" "El-Don-de-Lenguas.pdf"
link_if_missing "el-liderazgo-de-ancianos-biblico" "El-Liderazgo-de-Ancianos-Bi"*"blico.pdf"
link_if_missing "el-lugar-del-senorio-de-cristo-en-la-salvacion" "El-Sen"*"o-de-Cristo.pdf"
link_if_missing "el-rol-de-las-mujeres" "El-Rol-de-las-Mujeres.pdf"
link_if_missing "la-disciplina-de-la-iglesia" "La-Disciplina-de-la-Iglesia.pdf"
link_if_missing "la-soberania-de-dios-en-la-salvacion" "La-Soberan"*"n.pdf"
link_if_missing "matrimonio-y-sexualidad" "Matrimonio-y-Sexualidad.pdf"
link_if_missing "membresia-en-la-iglesia" "Membres"*"a-en-la-Iglesia.pdf"

ls -la *.pdf | head -25
