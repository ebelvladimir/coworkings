#!/bin/bash

# Функция для обработки завершения скрипта
cleanup() {
    echo "Остановка всех сервисов и SSH-туннелей..."
    kill $(jobs -p) 2>/dev/null
    pkill -f "ssh.*-R.*146.103.98.2" 2>/dev/null
    exit 0
}

trap cleanup SIGINT SIGTERM

# Проверка зависимостей
for cmd in php node ssh; do
    if ! command -v $cmd &> /dev/null; then
        echo "Ошибка: $cmd не установлен"
        exit 1
    fi
done

if [ ! -f "./meilisearch" ]; then
    echo "Ошибка: meilisearch не найден"
    exit 1
fi

# Запуск локальных сервисов
echo "Запуск локальных сервисов..."

./meilisearch --master-key="7058fe0ba42ae0475f2f3f7564e5f54c2dea5675" &
sleep 2
php artisan serve --host=127.0.0.1 --port=8000 &
sleep 2  
npm run dev -- --host 127.0.0.1 --port=3000 &

sleep 5

# Настройка SSH reverse tunnel к внешнему серверу
echo "Установка SSH reverse tunnel к 146.103.98.2..."

# Порт на сервере : локальный хост:порт
ssh -N -R 8080:127.0.0.1:8000 \
       -R 3001:127.0.0.1:3000 \
       -R 7701:127.0.0.1:7700 \
       -o StrictHostKeyChecking=no \
       -o ServerAliveInterval=60 \
       -o ExitOnForwardFailure=yes \
       root@146.103.98.2 &

TUNNEL_PID=$!

# Ждём немного, чтобы туннель установился
sleep 5

# Проверяем, жив ли туннель
if ! kill -0 $TUNNEL_PID 2>/dev/null; then
    echo "Ошибка: не удалось установить SSH-туннель"
    cleanup
fi

echo ""
echo "=== ПУБЛИЧНЫЙ ДОСТУП ЧЕРЕЗ ВНЕШНИЙ СЕРВЕР ==="
echo "PHP сервер:   http://146.103.98.2:8080"
echo "Vite сервер:  http://146.103.98.2:3001"
echo "Meilisearch:  http://146.103.98.2:7701"
echo ""
echo "Для остановки нажмите Ctrl+C"

# Ждём завершения (ожидаем туннель и фоновые процессы)
wait