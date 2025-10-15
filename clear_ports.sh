#!/bin/bash
# cleanup_ports.sh

echo "Очистка занятых портов..."

# Порты для очистки
PORTS="8080 8081 3000 5432"

for port in $PORTS; do
    echo "Проверка порта $port..."
    sudo fuser -k $port/tcp 2>/dev/null
done

echo "Готово!"