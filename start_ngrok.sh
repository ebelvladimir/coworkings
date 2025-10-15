#!/bin/bash

# Функция для обработки завершения скрипта
cleanup() {
    echo "Остановка всех сервисов и ngrok..."
    kill $(jobs -p) 2>/dev/null
    pkill -f ngrok 2>/dev/null
    exit 0
}

trap cleanup SIGINT SIGTERM

# Проверка зависимостей
for cmd in php node ngrok; do
    if ! command -v $cmd &> /dev/null; then
        echo "Ошибка: $cmd не установлен"
        exit 1
    fi
done

if [ ! -f "./meilisearch" ]; then
    echo "Ошибка: meilisearch не найден"
    exit 1
fi

# Запуск сервисов
echo "Запуск сервисов..."

./meilisearch --master-key="7058fe0ba42ae0475f2f3f7564e5f54c2dea5675" &
sleep 2
php artisan serve --host=0.0.0.0 --port=8000 &
sleep 2  
npm run dev -- --host 0.0.0.0 --port=3000 &

# Ожидание запуска
sleep 5

# Запуск ngrok с конфигурационным файлом
echo "Создание конфигурации ngrok..."
cat > ngrok.yml << EOF
version: "2"
authtoken: 341CNYiXnOFPMV65YUkKOxyjmdc_2G3vq3ooE7PtCxPBhb8Aq
tunnels:
  php:
    addr: 8000
    proto: http
  vite:
    addr: 3000  
    proto: http
  meilisearch:
    addr: 7700
    proto: http
EOF

echo "Запуск ngrok..."
ngrok start --all --config=ngrok.yml --log=stdout > ngrok.log &

echo "Ожидание запуска туннелей..."
sleep 10

# Получение URL через ngrok API
echo ""
echo "=== ПУБЛИЧНЫЕ URL ==="

get_tunnel_url() {
    curl -s http://localhost:4040/api/tunnels | \
    python3 -c "
import json, sys
data = json.load(sys.stdin)
for tunnel in data['tunnels']:
    if 'php' in tunnel['name']:
        print('PHP сервер:   ', tunnel['public_url'])
    elif 'vite' in tunnel['name']:
        print('Vite сервер:  ', tunnel['public_url'])  
    elif 'meilisearch' in tunnel['name']:
        print('Meilisearch:  ', tunnel['public_url'])
" 2>/dev/null || echo "Используйте: http://localhost:4040 для просмотра туннелей"
}

get_tunnel_url

echo ""
echo "Для просмотра туннелей откройте: http://localhost:4040"
echo "Для остановки нажмите Ctrl+C"

wait