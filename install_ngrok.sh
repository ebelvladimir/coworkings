#!/bin/bash

# install_ngrok.sh - Скрипт установки ngrok

echo "Установка ngrok..."

# Определяем ОС
OS=$(uname -s)
ARCH=$(uname -m)

case $OS in
    "Linux")
        if [ "$ARCH" = "x86_64" ]; then
            echo "Установка ngrok для Linux x86_64..."
            wget -q https://bin.equinox.io/c/bNyj1mQVY4c/ngrok-v3-stable-linux-amd64.tgz
            tar xzf ngrok-v3-stable-linux-amd64.tgz
            sudo mv ngrok /usr/local/bin/
            rm ngrok-v3-stable-linux-amd64.tgz
        elif [ "$ARCH" = "aarch64" ]; then
            echo "Установка ngrok для Linux ARM64..."
            wget -q https://bin.equinox.io/c/bNyj1mQVY4c/ngrok-v3-stable-linux-arm64.tgz
            tar xzf ngrok-v3-stable-linux-arm64.tgz
            sudo mv ngrok /usr/local/bin/
            rm ngrok-v3-stable-linux-arm64.tgz
        else
            echo "Неподдерживаемая архитектура: $ARCH"
            exit 1
        fi
        ;;
    "Darwin")
        # macOS
        if [ "$ARCH" = "x86_64" ]; then
            echo "Установка ngrok для macOS Intel..."
            brew install ngrok/ngrok/ngrok
        elif [ "$ARCH" = "arm64" ]; then
            echo "Установка ngrok для macOS Apple Silicon..."
            brew install ngrok/ngrok/ngrok
        else
            echo "Неизвестная архитектура macOS: $ARCH"
            exit 1
        fi
        ;;
    *)
        echo "Неподдерживаемая ОС: $OS"
        echo "Скачайте ngrok вручную: https://ngrok.com/download"
        exit 1
        ;;
esac

# Проверяем установку
if command -v ngrok &> /dev/null; then
    echo "ngrok успешно установлен!"
    echo "Версия: $(ngrok --version)"
    echo ""
    echo "Для настройки выполните:"
    echo "  ngrok config add-authtoken YOUR_AUTH_TOKEN"
    echo ""
    echo "Получите токен на: https://dashboard.ngrok.com/get-started/your-authtoken"
else
    echo "Ошибка установки ngrok"
    exit 1
fi