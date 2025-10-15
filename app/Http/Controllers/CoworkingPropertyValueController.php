<?php

namespace App\Http\Controllers;

use App\Models\Coworkings\CoworkingPropertyValue;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CoworkingPropertyValueController extends Controller
{
     /**
     * Получить список значений свойств коворкинга
     */
    public function index(): JsonResponse
    {
        $propertyValues = CoworkingPropertyValue::with('property')->get();
        
        return response()->json([
            'success' => true,
            'data' => $propertyValues
        ]);
    }

    /**
     * Показать конкретное значение свойства
     */
    public function show(int $id): JsonResponse
    {
        $propertyValue = CoworkingPropertyValue::with('property')->find($id);
        
        if (!$propertyValue) {
            return response()->json([
                'success' => false,
                'message' => 'Значение свойства не найдено'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => $propertyValue
        ]);
    }

    /**
     * Сохранить новое значение свойства
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'key' => 'required|string|max:255',
            'coworking_property_id' => 'required|exists:coworking_properties,id',
            'coworking_id' => 'required|exists:coworkings,id',
            'value' => 'required|string'
        ]);

        try {
            $propertyValue = CoworkingPropertyValue::create($validated);
            
            return response()->json([
                'success' => true,
                'message' => 'Значение свойства успешно создано',
                'data' => $propertyValue->load('property')
            ], 201);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при создании значения свойства: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Обновить значение свойства
     */
    public function update(Request $request, int $id = null): JsonResponse
    {
        try {
            // Если ID не передан или равен 0, ищем существующую запись или создаем новую
            if (!$id || $id == 0) {
                $validated = $request->validate([
                    'key' => 'required|string|max:255',
                    'coworking_property_id' => 'required|exists:coworking_properties,id',
                    'coworking_id' => 'required|exists:coworkings,id',
                    'value' => 'required|string'
                ]);

                // Ищем существующую запись по coworking_property_id и coworking_id
                $propertyValue = CoworkingPropertyValue::where('coworking_property_id', $validated['coworking_property_id'])
                    ->where('coworking_id', $validated['coworking_id'])
                    ->first();

                if ($propertyValue) {
                    // Обновляем существующую запись
                    $propertyValue->update($validated);
                    
                    return response()->json([
                        'success' => true,
                        'message' => 'Значение свойства успешно обновлено',
                        'data' => $propertyValue->load('property')
                    ]);
                } else {
                    // Создаем новую запись
                    $propertyValue = CoworkingPropertyValue::create($validated);
                    
                    return response()->json([
                        'success' => true,
                        'message' => 'Значение свойства успешно создано',
                        'data' => $propertyValue->load('property')
                    ], 201);
                }
            }

            // Если передан ID, ищем запись по ID
            $propertyValue = CoworkingPropertyValue::find($id);
            
            // Если запись не найдена по ID, ищем по coworking_property_id и coworking_id
            if (!$propertyValue) {
                $validated = $request->validate([
                    'key' => 'required|string|max:255',
                    'coworking_property_id' => 'required|exists:coworking_properties,id',
                    'coworking_id' => 'required|exists:coworkings,id',
                    'value' => 'required|string'
                ]);

                $propertyValue = CoworkingPropertyValue::where('coworking_property_id', $validated['coworking_property_id'])
                    ->where('coworking_id', $validated['coworking_id'])
                    ->first();

                if ($propertyValue) {
                    // Обновляем существующую запись
                    $propertyValue->update($validated);
                    
                    return response()->json([
                        'success' => true,
                        'message' => 'Значение свойства успешно обновлено',
                        'data' => $propertyValue->load('property')
                    ]);
                } else {
                    // Создаем новую запись
                    $propertyValue = CoworkingPropertyValue::create($validated);
                    
                    return response()->json([
                        'success' => true,
                        'message' => 'Значение свойства успешно создано',
                        'data' => $propertyValue->load('property')
                    ], 201);
                }
            }

            // Обновляем существующую запись по ID
            $validated = $request->validate([
                'key' => 'sometimes|string|max:255',
                'coworking_property_id' => 'sometimes|exists:coworking_properties,id',
                'coworking_id' => 'sometimes|exists:coworkings,id',
                'value' => 'sometimes|string'
            ]);

            $propertyValue->update($validated);
            
            return response()->json([
                'success' => true,
                'message' => 'Значение свойства успешно обновлено',
                'data' => $propertyValue->load('property')
            ]);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка валидации',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при обновлении значения свойства: ' . $e->getMessage()
            ], 500);
        }
    }

    // Альтернативный вариант - отдельный метод для создания/обновления
    public function upsert(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'key' => 'required|string|max:255',
                'coworking_property_id' => 'required|exists:coworking_properties,id',
                'coworking_id' => 'required|exists:coworkings,id',
                'value' => 'required|string',
                'id' => 'sometimes|integer|exists:coworking_property_values,id'
            ]);

            // Если передан ID, пытаемся обновить существующую запись
            if (isset($validated['id'])) {
                $propertyValue = CoworkingPropertyValue::find($validated['id']);
                
                if ($propertyValue) {
                    $propertyValue->update($validated);
                    
                    return response()->json([
                        'success' => true,
                        'message' => 'Значение свойства успешно обновлено',
                        'data' => $propertyValue->load('property')
                    ]);
                }
            }

            // Ищем существующую запись по ключу и coworking_id
            $existingProperty = CoworkingPropertyValue::where('key', $validated['key'])
                ->where('coworking_id', $validated['coworking_id'])
                ->first();

            if ($existingProperty) {
                // Обновляем существующую запись
                $existingProperty->update($validated);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Значение свойства успешно обновлено',
                    'data' => $existingProperty->load('property')
                ]);
            }

            // Создаем новую запись
            $propertyValue = CoworkingPropertyValue::create($validated);
            
            return response()->json([
                'success' => true,
                'message' => 'Значение свойства успешно создано',
                'data' => $propertyValue->load('property')
            ], 201);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка валидации',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при сохранении значения свойства: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Удалить значение свойства
     */
    public function destroy(int $id): JsonResponse
    {
        $propertyValue = CoworkingPropertyValue::find($id);
        
        if (!$propertyValue) {
            return response()->json([
                'success' => false,
                'message' => 'Значение свойства не найдено'
            ], 404);
        }

        try {
            $propertyValue->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Значение свойства успешно удалено'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при удалении значения свойства: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Получить значения свойств для конкретного коворкинга
     */
    public function getByCoworking(int $coworkingId): JsonResponse
    {
        $propertyValues = CoworkingPropertyValue::with('property')
            ->where('coworking_id', $coworkingId)
            ->get();
        
        return response()->json([
            'success' => true,
            'data' => $propertyValues
        ]);
    }

    /**
     * Массовое обновление значений свойств для коворкинга
     */
    public function bulkUpdate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'coworking_id' => 'required|exists:coworkings,id',
            'properties' => 'required|array',
            'properties.*.coworking_property_id' => 'required|exists:coworking_properties,id',
            'properties.*.key' => 'required|string|max:255',
            'properties.*.value' => 'required|string'
        ]);

        try {
            \DB::beginTransaction();

            // Удаляем старые значения для этого коворкинга
            CoworkingPropertyValue::where('coworking_id', $validated['coworking_id'])->delete();

            // Создаем новые значения
            foreach ($validated['properties'] as $propertyData) {
                CoworkingPropertyValue::create([
                    'coworking_id' => $validated['coworking_id'],
                    'coworking_property_id' => $propertyData['coworking_property_id'],
                    'key' => $propertyData['key'],
                    'value' => $propertyData['value']
                ]);
            }

            \DB::commit();

            $updatedProperties = CoworkingPropertyValue::with('property')
                ->where('coworking_id', $validated['coworking_id'])
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Свойства коворкинга успешно обновлены',
                'data' => $updatedProperties
            ]);

        } catch (\Exception $e) {
            \DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при массовом обновлении свойств: ' . $e->getMessage()
            ], 500);
        }
    }
}
