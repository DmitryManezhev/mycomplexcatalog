<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Loader;

// Подключаем модули
if (!Loader::includeModule("iblock") || !Loader::includeModule("catalog")) {
    return;
}

// Обрабатываем элементы каталога как тарифы
foreach ($arResult['ITEMS'] as $key => &$arItem) {
    // Получаем свойства тарифа
    $arItem['TARIFF_PROPS'] = array();

    // Основные свойства тарифа
    if (isset($arItem['PROPERTIES'])) {
        // Тип подключения
        if (!empty($arItem['PROPERTIES']['CONNECTION_TYPE']['VALUE'])) {
            $arItem['CONNECTION_TYPE'] = $arItem['PROPERTIES']['CONNECTION_TYPE']['VALUE'];
        }
        
        // Оборудование
        if (!empty($arItem['PROPERTIES']['HAS_EQUIPMENT']['VALUE'])) {
            $arItem['HAS_EQUIPMENT'] = $arItem['PROPERTIES']['HAS_EQUIPMENT']['VALUE'] == 'Да';
        }
        
        if (!empty($arItem['PROPERTIES']['EQUIPMENT_TYPE']['VALUE'])) {
            $arItem['EQUIPMENT_TYPE'] = $arItem['PROPERTIES']['EQUIPMENT_TYPE']['VALUE'];
        }
        
        // CAN-шина
        if (!empty($arItem['PROPERTIES']['HAS_CAN']['VALUE'])) {
            $arItem['HAS_CAN'] = $arItem['PROPERTIES']['HAS_CAN']['VALUE'] == 'Да';
        }
        
        // Блокировка двигателя
        if (!empty($arItem['PROPERTIES']['HAS_ENGINE_BLOCK']['VALUE'])) {
            $arItem['HAS_ENGINE_BLOCK'] = $arItem['PROPERTIES']['HAS_ENGINE_BLOCK']['VALUE'] == 'Да';
        }
        
        // Установка и настройка
        if (!empty($arItem['PROPERTIES']['HAS_INSTALLATION']['VALUE'])) {
            $arItem['HAS_INSTALLATION'] = $arItem['PROPERTIES']['HAS_INSTALLATION']['VALUE'] == 'Да';
        }
        
        // Консультация
        if (!empty($arItem['PROPERTIES']['HAS_CONSULTATION']['VALUE'])) {
            $arItem['HAS_CONSULTATION'] = $arItem['PROPERTIES']['HAS_CONSULTATION']['VALUE'] == 'Да';
        }
        
        // Стоимости
        if (!empty($arItem['PROPERTIES']['EQUIPMENT_COST']['VALUE'])) {
            $arItem['EQUIPMENT_COST'] = (int)$arItem['PROPERTIES']['EQUIPMENT_COST']['VALUE'];
        }
        
        if (!empty($arItem['PROPERTIES']['INSTALLATION_COST']['VALUE'])) {
            $arItem['INSTALLATION_COST'] = (int)$arItem['PROPERTIES']['INSTALLATION_COST']['VALUE'];
        }
        
        if (!empty($arItem['PROPERTIES']['SUBSCRIPTION_COST']['VALUE'])) {
            $arItem['SUBSCRIPTION_COST'] = (int)$arItem['PROPERTIES']['SUBSCRIPTION_COST']['VALUE'];
        }
        
        // Количество ТС
        if (!empty($arItem['PROPERTIES']['VEHICLE_COUNT']['VALUE'])) {
            $arItem['VEHICLE_COUNT'] = (int)$arItem['PROPERTIES']['VEHICLE_COUNT']['VALUE'];
        } else {
            $arItem['VEHICLE_COUNT'] = 1;
        }
        
        // Описание пакета
        if (!empty($arItem['PROPERTIES']['PACKAGE_DESCRIPTION']['VALUE'])) {
            $arItem['PACKAGE_DESCRIPTION'] = $arItem['PROPERTIES']['PACKAGE_DESCRIPTION']['VALUE'];
        }
    }

    // Обрабатываем картинки
    if (!empty($arItem['PREVIEW_PICTURE'])) {
        $arItem['PREVIEW_PIC'] = CFile::GetPath($arItem['PREVIEW_PICTURE']);
    }
    
    if (!empty($arItem['DETAIL_PICTURE'])) {
        $arItem['DETAIL_PIC'] = CFile::GetPath($arItem['DETAIL_PICTURE']);
    }
    
    // Получаем цену товара
    $arItem['PRICE'] = 0;
    if (!empty($arItem['PRICES'])) {
        foreach ($arItem['PRICES'] as $priceCode => $arPrice) {
            if ($arPrice['VALUE'] > 0) {
                $arItem['PRICE'] = $arPrice['VALUE'];
                $arItem['PRINT_PRICE'] = $arPrice['PRINT_VALUE'];
                break;
            }
        }
    }
    
    // Получаем количество товара
    if (isset($arItem['CATALOG_QUANTITY'])) {
        $arItem['CATALOG_QUANTITY'] = (int)$arItem['CATALOG_QUANTITY'];
    } else {
        $arItem['CATALOG_QUANTITY'] = 999;
    }
    
    // Подготавливаем данные для корзины
    $arItem['BASKET_PROPS'] = array();
    if (!empty($arItem['PROPERTIES'])) {
        foreach ($arItem['PROPERTIES'] as $propCode => $propData) {
            if (in_array($propCode, ['CONNECTION_TYPE', 'EQUIPMENT_TYPE', 'VEHICLE_COUNT']) && !empty($propData['VALUE'])) {
                $arItem['BASKET_PROPS'][] = array(
                    'NAME' => $propData['NAME'],
                    'CODE' => $propCode,
                    'VALUE' => $propData['VALUE']
                );
            }
        }
    }
    
    // Формируем JSON для корзины
    $basketData = array(
        'ID' => $arItem['ID'],
        'IBLOCK_ID' => $arItem['IBLOCK_ID'],
        'PRODUCT_ID' => $arItem['ID'],
        'QUANTITY' => $arItem['VEHICLE_COUNT'],
        'PRICE' => $arItem['PRICE'],
        'NAME' => htmlspecialchars($arItem['NAME'], ENT_QUOTES),
        'CURRENCY' => 'RUB',
        'MEASURE_RATIO' => '1',
        'AVAILABLE_QUANTITY' => $arItem['CATALOG_QUANTITY'],
        'CHECK_MAX_QUANTITY' => 'Y'
    );
    
    $arItem['BASKET_DATA_JSON'] = htmlspecialchars(json_encode($basketData, JSON_UNESCAPED_UNICODE), ENT_QUOTES);
    
    // Характеристики для отображения
    $arItem['CHARACTERISTICS'] = array(
        array(
            'NAME' => 'Тип подключения',
            'VALUE' => $arItem['CONNECTION_TYPE'] ?: 'Не указан',
            'ICON' => '🔗'
        ),
        array(
            'NAME' => 'Оборудование',
            'VALUE' => $arItem['HAS_EQUIPMENT'] ? 'Да (' . $arItem['EQUIPMENT_TYPE'] . ')' : 'Нет',
            'ICON' => '📡',
            'CLASS' => $arItem['HAS_EQUIPMENT'] ? 'text-success' : 'text-muted'
        ),
        array(
            'NAME' => 'CAN-шина',
            'VALUE' => $arItem['HAS_CAN'] ? 'Поддерживается' : 'Не поддерживается',
            'ICON' => '🚗',
            'CLASS' => $arItem['HAS_CAN'] ? 'text-success' : 'text-muted'
        ),
        array(
            'NAME' => 'Блокировка двигателя',
            'VALUE' => $arItem['HAS_ENGINE_BLOCK'] ? 'Да' : 'Нет',
            'ICON' => '🔒',
            'CLASS' => $arItem['HAS_ENGINE_BLOCK'] ? 'text-success' : 'text-muted'
        ),
        array(
            'NAME' => 'Установка и настройка',
            'VALUE' => $arItem['HAS_INSTALLATION'] ? 'Включена' : 'Не включена',
            'ICON' => '🔧',
            'CLASS' => $arItem['HAS_INSTALLATION'] ? 'text-success' : 'text-muted'
        ),
        array(
            'NAME' => 'Консультация',
            'VALUE' => $arItem['HAS_CONSULTATION'] ? 'Бесплатная' : 'Не предоставляется',
            'ICON' => '💬',
            'CLASS' => $arItem['HAS_CONSULTATION'] ? 'text-success' : 'text-muted'
        )
    );
}
unset($arItem);

// Устанавливаем заголовки для SEO
if (isset($arResult['SECTION'])) {
    $section = $arResult['SECTION'];
    if (!empty($section['NAME'])) {
        $APPLICATION->SetTitle($section['NAME']);
    }
    
    if (!empty($section['DESCRIPTION'])) {
        $APPLICATION->SetPageProperty("description", strip_tags($section['DESCRIPTION']));
    }
}