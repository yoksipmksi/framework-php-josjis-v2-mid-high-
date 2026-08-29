#!/bin/bash
# build.sh
# Build CSS sekali (untuk deploy / sebelum commit), tanpa watch.

cd "$(dirname "$0")"

if [ ! -x "./tailwindcss" ]; then
    echo "Binary ./tailwindcss belum ada. Lihat instruksi di dev.sh / SETUP.md."
    exit 1
fi

./tailwindcss -i ./input.css -o ./public/app.css --minify
