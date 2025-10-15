#!/bin/bash

# Функция для обработки завершения скрипта
cleanup() {
    echo "Остановка всех сервисов..."
    kill $(jobs -p) 2>/dev/null
    exit 0
}

# Устанавливаем обработчик сигналов
trap cleanup SIGINT SIGTERM

# Проверяем зависимости
echo "Проверка зависимостей..."

# Проверяем PHP
if ! command -v php &> /dev/null; then
    echo "Ошибка: PHP не установлен"
    exit 1
fi

# Проверяем Node.js
if ! command -v node &> /dev/null; then
    echo "Ошибка: Node.js не установлен"
    exit 1
fi

# Проверяем Meilisearch
if [ ! -f "./meilisearch" ]; then
    echo "Ошибка: meilisearch не найден в текущей директории"
    exit 1
fi

# Запускаем сервисы
echo "Запуск сервисов..."

# 1. Meilisearch (запускаем первым, так как он может быть нужен другим сервисам)
echo "Запуск Meilisearch..."
./meilisearch --master-key="7058fe0ba42ae0475f2f3f7564e5f54c2dea5675" &
MEILISEARCH_PID=$!

# 2. PHP сервер
sleep 2
echo "Запуск PHP сервера..."
php artisan serve --host=192.168.0.50 --port=8000 &
PHP_PID=$!

# 3. Vite сервер
sleep 2
echo "Запуск Vite dev сервера..."
npm run dev -- --host 192.168.0.50 --port 3000 &
VITE_PID=$!

echo ""
echo "=== Все сервисы запущены ==="
echo "PHP сервер:    http://192.168.0.50:8000"
echo "Vite сервер:   http://192.168.0.50:3000" 
echo "Meilisearch:   http://192.168.0.50:7700"
echo ""
echo "Для остановки нажмите Ctrl+C"
echo ""

# Ждем завершения
wait
