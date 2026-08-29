#!/bin/bash
# dev.sh
# Menjalankan PHP built-in server + Tailwind watch bersamaan.
# Tidak butuh Node.js — memakai binary standalone Tailwind CLI (./tailwindcss).

cd "$(dirname "$0")"

if [ ! -x "./tailwindcss" ]; then
    echo "Binary ./tailwindcss belum ada atau belum bisa dieksekusi."
    echo "Download dulu dari: https://github.com/tailwindlabs/tailwindcss/releases/latest"
    echo "  (pilih file sesuai OS kamu, misal tailwindcss-linux-x64 atau tailwindcss-macos-arm64)"
    echo "Lalu: mv <file-hasil-download> ./tailwindcss && chmod +x ./tailwindcss"
    exit 1
fi

# Matikan kedua proses sekaligus saat Ctrl+C
trap 'kill 0' EXIT

./tailwindcss -i ./input.css -o ./public/app.css --watch &
php -S localhost:8000 -t public &

wait
