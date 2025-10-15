<?php

namespace App\Services;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class YMapService
{
    public static function getCoordinates($address)
    {
        // Замените на ваш API ключ
        $apiKey = '90596f80625f4418973d605bdfc1685c';

        // Формируем URL для запроса
        $url = 'https://api.geoapify.com/v1/geocode/search';

        // Выполняем GET-запрос
        $response = Http::get($url, [
            'text' => $address,
            'apiKey' => $apiKey,
        ]);

        // Проверяем, успешен ли запрос
        if ($response->successful()) {
            // Получаем данные из ответа
            $data = $response->json();

            // Проверяем, есть ли результаты
            if (isset($data['features']) && count($data['features']) > 0) {
                // Извлекаем широту и долготу
                $coordinates = $data['features'][0]['geometry']['coordinates'];
                return json_encode([
                    $coordinates[0],
                    $coordinates[1],
                ]);
            } else {
                return json_encode(['error' => 'No results found'], 404);
            }
        } else {
            return json_encode(['error' => 'Request failed'], $response->status());
        }
    }
}
