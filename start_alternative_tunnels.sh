#!/bin/bash

# start_fixed.sh

cleanup() {
    echo "Остановка всех сервисов..."
    kill $(jobs -p) 2>/dev/null
    pkill -f serveo 2>/dev/null
    pkill -f ssh.*serveo 2>/dev/null
    exit 0
}

trap cleanup SIGINT SIGTERM

echo "=== ЗАПУСК СЕРВИСОВ С ПРАВИЛЬНЫМИ НАСТРОЙКАМИ ==="

# 1. Meilisearch
echo "1. Запуск Meilisearch на 127.0.0.1:7700..."
./meilisearch --master-key="7058fe0ba42ae0475f2f3f7564e5f54c2dea5675" --http-addr="127.0.0.1:7700" > logs/meilisearch.log 2>&1 &
MEILI_PID=$!
sleep 3

# 2. PHP сервер
echo "2. Запуск PHP сервера на 127.0.0.1:8000..."
php artisan serve --host=127.0.0.1 --port=8000 > logs/php.log 2>&1 &
PHP_PID=$!
sleep 3

# 3. Vite сервер - ЗАПУСКАЕМ С ПРАВИЛЬНЫМИ ПАРАМЕТРАМИ
echo "3. Запуск Vite сервера..."
# Останавливаем предыдущие процессы Vite
pkill -f "vite" 2>/dev/null
sleep 2

# Запускаем Vite с правильными параметрами
npm run dev -- --host 127.0.0.1 --port 3000 > logs/vite.log 2>&1 &
VITE_PID=$!

echo "Ожидание запуска сервисов..."
sleep 8

# Проверяем запуск
echo ""
echo "=== ПРОВЕРКА ЗАПУСКА ==="
echo "Meilisearch (PID $MEILI_PID): $(ps -p $MEILI_PID > /dev/null && echo '✅' || echo '❌')"
echo "PHP сервер (PID $PHP_PID): $(ps -p $PHP_PID > /dev/null && echo '✅' || echo '❌')"
echo "Vite сервер (PID $VITE_PID): $(ps -p $VITE_PID > /dev/null && echo '✅' || echo '❌')"

echo ""
echo "Порты:"
echo "7700: $(netstat -tln 2>/dev/null | grep ':7700' | wc -l)"
echo "8000: $(netstat -tln 2>/dev/null | grep ':8000' | wc -l)"
echo "3000: $(netstat -tln 2>/dev/null | grep ':3000' | wc -l)"

# Ждем еще немного для полного запуска Vite
sleep 5

# Проверяем логи Vite на ошибки
if grep -q "error" logs/vite.log; then
    echo ""
    echo "⚠️  В логах Vite есть ошибки:"
    grep -i error logs/vite.log | head -5
fi

echo ""
echo "=== ЗАПУСК ТУННЕЛЕЙ ==="

# Создаем туннели через Serveo
echo "Создание туннелей Serveo..."

# Для PHP
echo "🔗 Туннель для PHP (8000)..."
ssh -o StrictHostKeyChecking=no -o ServerAliveInterval=60 -R php-coworkings:80:localhost:8000 serveo.net > logs/serveo_php.log 2>&1 &
SSH_PHP_PID=$!

# Для Vite
echo "🔗 Туннель для Vite (3000)..."
ssh -o StrictHostKeyChecking=no -o ServerAliveInterval=60 -R vite-coworkings:80:localhost:3000 serveo.net > logs/serveo_vite.log 2>&1 &
SSH_VITE_PID=$!

# Для Meilisearch
echo "🔗 Туннель для Meilisearch (7700)..."
ssh -o StrictHostKeyChecking=no -o ServerAliveInterval=60 -R meili-coworkings:80:localhost:7700 serveo.net > logs/serveo_meili.log 2>&1 &
SSH_MEILI_PID=$!

echo "Ожидание создания туннелей (15 секунд)..."
sleep 15

# Функция для получения URL
get_serveo_url() {
    local log_file=$1
    local url=$(grep -o "https://[a-zA-Z0-9.-]*\.serveo\.net" "$log_file" | head -1)
    echo "$url"
}

echo ""
echo "=== ПУБЛИЧНЫЕ URL ==="
PHP_URL=$(get_serveo_url logs/serveo_php.log)
VITE_URL=$(get_serveo_url logs/serveo_vite.log)
MEILI_URL=$(get_serveo_url logs/serveo_meili.log)

echo "🌐 PHP сервер:    $PHP_URL"
echo "⚡ Vite сервер:   $VITE_URL"
echo "🔍 Meilisearch:   $MEILI_URL"

echo ""
echo "=== ЛОКАЛЬНЫЕ URL ==="
echo "📍 PHP сервер:    http://127.0.0.1:8000"
echo "📍 Vite сервер:   http://127.0.0.1:3000"
echo "📍 Meilisearch:   http://127.0.0.1:7700"

echo ""
echo "=== ДЛЯ ТЕСТИРОВАНИЯ ==="
echo "Проверьте локальные URL сначала:"
echo "curl http://127.0.0.1:3000"
echo "curl http://127.0.0.1:8000"

echo ""
echo "📋 Логи в папке logs/:"
ls -la logs/

echo ""
echo "Для остановки нажмите Ctrl+C"

# Мониторинг
while true; do
    sleep 10
    echo "."
done