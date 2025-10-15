#!/bin/bash

# Функция для обработки завершения скрипта
cleanup() {
    echo "Остановка всех сервисов..."
    kill $(jobs -p) 2>/dev/null
    exit 0
}

trap cleanup SIGINT SIGTERM

# Проверка зависимостей
for cmd in php node; do
    if ! command -v $cmd &> /dev/null; then
        echo "Ошибка: $cmd не установлен"
        exit 1
    fi
done

if [ ! -f "./meilisearch" ]; then
    echo "Ошибка: meilisearch не найден"
    exit 1
fi

# Запуск сервисов на всех интерфейсах
echo "Запуск сервисов на внешнем сервере..."

./meilisearch --master-key="7058fe0ba42ae0475f2f3f7564e5f54c2dea5675" --http-addr="0.0.0.0:7700" &
sleep 2
php artisan serve --host=0.0.0.0 --port=8000 &
sleep 2  
npm run dev -- --host 0.0.0.0 --port=3000 &

echo ""
echo "=== СЕРВИСЫ ЗАПУЩЕНЫ ==="
echo "PHP сервер:    http://146.103.98.2:8000"
echo "Vite сервер:   http://146.103.98.2:3000"
echo "Meilisearch:   http://146.103.98.2:7700"
echo ""
echo "Для остановки нажмите Ctrl+C"

wait