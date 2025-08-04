<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Loader;

// Подключаем модули
if (!Loader::includeModule("iblock") || !Loader::includeModule("catalog")) {
    return;
}

// Обрабатываем элемент каталога как тариф
if (!empty($arResult['ID'])) {
    
    // Получаем свойства тарифа
    if (isset($arResult['PROPERTIES'])) {
        
        // Тип подключения
        $arResult['CONNECTION_TYPE'] = !empty($arResult['PROPERTIES']['CONNECTION_TYPE']['VALUE']) ? 
            $arResult['PROPERTIES']['CONNECTION_TYPE']['VALUE'] : '';
        
        // Оборудование
        $arResult['HAS_EQUIPMENT'] = !empty($arResult['PROPERTIES']['HAS_EQUIPMENT']['VALUE']) && 
            $arResult['PROPERTIES']['HAS_EQUIPMENT']['VALUE'] == 'Да';
        
        $arResult['EQUIPMENT_TYPE'] = !empty($arResult['PROPERTIES']['EQUIPMENT_TYPE']['VALUE']) ? 
            $arResult['PROPERTIES']['EQUIPMENT_TYPE']['VALUE'] : '';
        
        // CAN-шина
        $arResult['HAS_CAN'] = !empty($arResult['PROPERTIES']['HAS_CAN']['VALUE']) && 
            $arResult['PROPERTIES']['HAS_CAN']['VALUE'] == 'Да';
        
        // Блокировка двигателя
        $arResult['HAS_ENGINE_BLOCK'] = !empty($arResult['PROPERTIES']['HAS_ENGINE_BLOCK']['VALUE']) && 
            $arResult['PROPERTIES']['HAS_ENGINE_BLOCK']['VALUE'] == 'Да';
        
        // Установка и настройка
        $arResult['HAS_INSTALLATION'] = !empty($arResult['PROPERTIES']['HAS_INSTALLATION']['VALUE']) && 
            $arResult['PROPERTIES']['HAS_INSTALLATION']['VALUE'] == 'Да';
        
        // Консультация
        $arResult['HAS_CONSULTATION'] = !empty($arResult['PROPERTIES']['HAS_CONSULTATION']['VALUE']) && 
            $arResult['PROPERTIES']['HAS_CONSULTATION']['VALUE'] == 'Да';
        
        // Стоимости
        $arResult['EQUIPMENT_COST'] = !empty($arResult['PROPERTIES']['EQUIPMENT_COST']['VALUE']) ? 
            (int)$arResult['PROPERTIES']['EQUIPMENT_COST']['VALUE'] : 0;
        
        $arResult['INSTALLATION_COST'] = !empty($arResult['PROPERTIES']['INSTALLATION_COST']['VALUE']) ? 
            (int)$arResult['PROPERTIES']['INSTALLATION_COST']['VALUE'] : 0;
        
        $arResult['SUBSCRIPTION_COST'] = !empty($arResult['PROPERTIES']['SUBSCRIPTION_COST']['VALUE']) ? 
            (int)$arResult['PROPERTIES']['SUBSCRIPTION_COST']['VALUE'] : 0;
        
        // Количество ТС
        $arResult['VEHICLE_COUNT'] = !empty($arResult['PROPERTIES']['VEHICLE_COUNT']['VALUE']) ? 
            (int)$arResult['PROPERTIES']['VEHICLE_COUNT']['VALUE'] : 1;
        
        // Описание пакета
        $arResult['PACKAGE_DESCRIPTION'] = !empty($arResult['PROPERTIES']['PACKAGE_DESCRIPTION']['VALUE']) ? 
            $arResult['PROPERTIES']['PACKAGE_DESCRIPTION']['VALUE'] : '';
    }
    
    // Обрабатываем картинки
    if (!empty($arResult['PREVIEW_PICTURE'])) {
        $arResult['PREVIEW_PIC'] = CFile::GetPath($arResult['PREVIEW_PICTURE']);
    }
    
    if (!empty($arResult['DETAIL_PICTURE'])) {
        $arResult['DETAIL_PIC'] = CFile::GetPath($arResult['DETAIL_PICTURE']);
    }
    
    // Дополнительные изображения из свойства GALLERY, если есть
    $arResult['GALLERY_IMAGES'] = [];
    if (!empty($arResult['PROPERTIES']['GALLERY']['VALUE']) && is_array($arResult['PROPERTIES']['GALLERY']['VALUE'])) {
        foreach ($arResult['PROPERTIES']['GALLERY']['VALUE'] as $imageID) {
            $arResult['GALLERY_IMAGES'][] = CFile::GetPath($imageID);
        }
    }
    
    // Получаем цену товара
    $arResult['PRICE'] = 0;
    $arResult['PRINT_PRICE'] = '';
    
    if (!empty($arResult['PRICES'])) {
        foreach ($arResult['PRICES'] as $priceCode => $arPrice) {
            if ($arPrice['VALUE'] > 0) {
                $arResult['PRICE'] = $arPrice['VALUE'];
                $arResult['PRINT_PRICE'] = $arPrice['PRINT_VALUE'];
                break;
            }
        }
    } elseif (!empty($arResult['ITEM_PRICES'])) {
        foreach ($arResult['ITEM_PRICES'] as $arPrice) {
            if ($arPrice['VALUE'] > 0) {
                $arResult['PRICE'] = $arPrice['VALUE'];
                $arResult['PRINT_PRICE'] = $arPrice['PRINT_VALUE'];
                break;
            }
        }
    }
    
    // Получаем количество товара
    $arResult['CATALOG_QUANTITY'] = isset($arResult['CATALOG_QUANTITY']) ? 
        (int)$arResult['CATALOG_QUANTITY'] : 999;
    
    // Подготавливаем данные для корзины
    $arResult['BASKET_PROPS'] = array();
    if (!empty($arResult['PROPERTIES'])) {
        foreach ($arResult['PROPERTIES'] as $propCode => $propData) {
            if (in_array($propCode, ['CONNECTION_TYPE', 'EQUIPMENT_TYPE', 'VEHICLE_COUNT']) && !empty($propData['VALUE'])) {
                $arResult['BASKET_PROPS'][] = array(
                    'NAME' => $propData['NAME'],
                    'CODE' => $propCode,
                    'VALUE' => $propData['VALUE']
                );
            }
        }
    }
    
    // Формируем JSON для корзины
    $basketData = array(
        'ID' => $arResult['ID'],
        'IBLOCK_ID' => $arResult['IBLOCK_ID'],
        'PRODUCT_ID' => $arResult['ID'],
        'QUANTITY' => $arResult['VEHICLE_COUNT'],
        'PRICE' => $arResult['PRICE'],
        'NAME' => htmlspecialchars($arResult['NAME'], ENT_QUOTES),
        'CURRENCY' => 'RUB',
        'MEASURE_RATIO' => '1',
        'AVAILABLE_QUANTITY' => $arResult['CATALOG_QUANTITY'],
        'CHECK_MAX_QUANTITY' => 'Y'
    );
    
    $arResult['BASKET_DATA_JSON'] = htmlspecialchars(json_encode($basketData, JSON_UNESCAPED_UNICODE), ENT_QUOTES);
    
    // Характеристики для отображения
    $arResult['CHARACTERISTICS'] = array(
        array(
            'NAME' => 'Тип подключения',
            'VALUE' => $arResult['CONNECTION_TYPE'] ?: 'Не указан',
            'ICON' => '🔗'
        ),
        array(
            'NAME' => 'Оборудование',
            'VALUE' => $arResult['HAS_EQUIPMENT'] ? 'Да (' . $arResult['EQUIPMENT_TYPE'] . ')' : 'Нет',
            'ICON' => '📡',
            'CLASS' => $arResult['HAS_EQUIPMENT'] ? 'text-success' : 'text-muted'
        ),
        array(
            'NAME' => 'CAN-шина',
            'VALUE' => $arResult['HAS_CAN'] ? 'Поддерживается' : 'Не поддерживается',
            'ICON' => '🚗',
            'CLASS' => $arResult['HAS_CAN'] ? 'text-success' : 'text-muted'
        ),
        array(
            'NAME' => 'Блокировка двигателя',
            'VALUE' => $arResult['HAS_ENGINE_BLOCK'] ? 'Да' : 'Нет',
            'ICON' => '🔒',
            'CLASS' => $arResult['HAS_ENGINE_BLOCK'] ? 'text-success' : 'text-muted'
        ),
        array(
            'NAME' => 'Установка и настройка',
            'VALUE' => $arResult['HAS_INSTALLATION'] ? 'Включена' : 'Не включена',
            'ICON' => '🔧',
            'CLASS' => $arResult['HAS_INSTALLATION'] ? 'text-success' : 'text-muted'
        ),
        array(
            'NAME' => 'Консультация',
            'VALUE' => $arResult['HAS_CONSULTATION'] ? 'Бесплатная' : 'Не предоставляется',
            'ICON' => '💬',
            'CLASS' => $arResult['HAS_CONSULTATION'] ? 'text-success' : 'text-muted'
        )
    );
    
    // Преимущества тарифа (можно заполнить из свойств или задать статически)
    $arResult['ADVANTAGES'] = array(
        array(
            'ICON' => 'check-circle',
            'TITLE' => 'Высокая точность',
            'TEXT' => 'Точность определения местоположения до 2.5 метров'
        ),
        array(
            'ICON' => 'shield-check',
            'TITLE' => 'Безопасность данных',
            'TEXT' => 'Все данные хранятся в зашифрованном виде на защищенных серверах'
        ),
        array(
            'ICON' => 'clock',
            'TITLE' => 'Техподдержка 24/7',
            'TEXT' => 'Круглосуточная поддержка и консультации по всем вопросам'
        ),
        array(
            'ICON' => 'database',
            'TITLE' => 'История перемещений',
            'TEXT' => 'Полная история перемещений транспорта за весь период обслуживания'
        )
    );
    
    // Получаем контактную информацию из параметров сайта (можно заменить на реальные значения)
    $arResult['CONTACTS'] = array(
        'PHONE' => '+7 (800) 555-55-55',
        'EMAIL' => 'info@example.com',
        'ADDRESS' => 'г. Москва, ул. Примерная, д. 123',
        'WORKING_HOURS' => 'Пн-Пт: 9:00 - 18:00'
    );
    
    // Настраиваем мета-теги
    if (!empty($arResult['NAME'])) {
        $APPLICATION->SetTitle($arResult['NAME']);
    }
    
    if (!empty($arResult['PREVIEW_TEXT'])) {
        $APPLICATION->SetPageProperty("description", strip_tags($arResult['PREVIEW_TEXT']));
    }
    
    // Keywords из характеристик
    $keywords = array($arResult['NAME']);
    if ($arResult['CONNECTION_TYPE']) {
        $keywords[] = $arResult['CONNECTION_TYPE'];
    }
    if ($arResult['EQUIPMENT_TYPE']) {
        $keywords[] = $arResult['EQUIPMENT_TYPE'];
    }
    $APPLICATION->SetPageProperty("keywords", implode(', ', $keywords));
    
    // Open Graph мета-теги
    $APPLICATION->SetPageProperty("og:title", $arResult['NAME']);
    $APPLICATION->SetPageProperty("og:description", strip_tags($arResult['PREVIEW_TEXT']));
    $APPLICATION->SetPageProperty("og:type", "product");
    
    if ($arResult['DETAIL_PIC'] || $arResult['PREVIEW_PIC']) {
        $imagePath = $arResult['DETAIL_PIC'] ?: $arResult['PREVIEW_PIC'];
        $APPLICATION->SetPageProperty("og:image", $APPLICATION->GetCurPage() . $imagePath);
    }
    
    // Фильтр для похожих товаров
    if ($arParams['SHOW_SIMILAR_PRODUCTS'] == 'Y') {
        $GLOBALS['arrSimilarFilter'] = array(
            '!ID' => $arResult['ID'],
            'ACTIVE' => 'Y'
        );
        
        // Добавляем фильтр по типу подключения если есть
        if ($arResult['CONNECTION_TYPE']) {
            $GLOBALS['arrSimilarFilter']['PROPERTY_CONNECTION_TYPE'] = $arResult['CONNECTION_TYPE'];
        }
    }
}

// Добавляем к хлебным крошкам
if ($arParams["ADD_ELEMENT_CHAIN"] == "Y" && !empty($arResult['NAME'])) {
    $APPLICATION->AddChainItem($arResult['NAME']);
}

// Устанавливаем канонический URL
if ($arParams["SET_CANONICAL_URL"] == "Y") {
    $canonicalUrl = $APPLICATION->GetCurPage();
    if ($_SERVER['QUERY_STRING']) {
        $canonicalUrl = preg_replace('/\?.*/', '', $canonicalUrl);
    }
    $APPLICATION->SetPageProperty("canonical", $canonicalUrl);
}

// Добавляем дополнительные отладочные данные для проверки
if ($USER->IsAdmin()) {
    $arResult['DEBUG_INFO'] = array(
        'ELEMENT_ID' => $arResult['ID'],
        'ELEMENT_CODE' => $arResult['CODE'],
        'IBLOCK_ID' => $arResult['IBLOCK_ID'],
        'SECTION_ID' => $arResult['IBLOCK_SECTION_ID'],
        'DETAIL_PAGE_URL' => $arResult['DETAIL_PAGE_URL'],
        'CANONICAL_PAGE_URL' => $canonicalUrl,
        'CURRENT_PAGE' => $APPLICATION->GetCurPage(),
        'BASKET_DATA' => $basketData
    );
}
?>