<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);

// Добавляем маркер для AJAX
$isAjax = isset($_GET['ajax']) && $_GET['ajax'] === 'Y';

// Проверка входных данных
$elementId = $arResult["VARIABLES"]["ELEMENT_ID"] ?? null;
$elementCode = $arResult["VARIABLES"]["ELEMENT_CODE"] ?? null;

if (!$elementId && !$elementCode) {
    ShowError("Не указан идентификатор элемента");
    return;
}
?>
<script>
window.currentPageUrl = '<?= $APPLICATION->GetCurPage(); ?>';
</script>

<div class="tariff-detail-container" id="tariff-detail-ajax-container">
    <?$ElementID = $APPLICATION->IncludeComponent(
        "bitrix:catalog.element",
        "tariffs_detail",
        array(
            "IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
            "IBLOCK_ID" => $arParams["IBLOCK_ID"],
            "PROPERTY_CODE" => $arParams["DETAIL_PROPERTY_CODE"],
            "META_KEYWORDS" => $arParams["DETAIL_META_KEYWORDS"],
            "META_DESCRIPTION" => $arParams["DETAIL_META_DESCRIPTION"],
            "BROWSER_TITLE" => $arParams["DETAIL_BROWSER_TITLE"],
            "SET_CANONICAL_URL" => $arParams["DETAIL_SET_CANONICAL_URL"],
            "BASKET_URL" => $arParams["BASKET_URL"],
            "ACTION_VARIABLE" => $arParams["ACTION_VARIABLE"],
            "PRODUCT_ID_VARIABLE" => $arParams["PRODUCT_ID_VARIABLE"],
            "PRODUCT_QUANTITY_VARIABLE" => $arParams["PRODUCT_QUANTITY_VARIABLE"],
            "PRODUCT_PROPS_VARIABLE" => $arParams["PRODUCT_PROPS_VARIABLE"],
            "CACHE_TYPE" => "N", // Отключаем кеш для отладки
            "CACHE_TIME" => $arParams["CACHE_TIME"],
            "CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
            "SET_TITLE" => $arParams["SET_TITLE"],
            "ADD_ELEMENT_CHAIN" => $arParams["ADD_ELEMENT_CHAIN"],
            "PRICE_CODE" => $arParams["~PRICE_CODE"],
            "USE_PRICE_COUNT" => $arParams["USE_PRICE_COUNT"],
            "SHOW_PRICE_COUNT" => $arParams["SHOW_PRICE_COUNT"],
            "PRICE_VAT_INCLUDE" => $arParams["PRICE_VAT_INCLUDE"],
            "PRICE_VAT_SHOW_VALUE" => $arParams["PRICE_VAT_SHOW_VALUE"],
            "USE_PRODUCT_QUANTITY" => $arParams['USE_PRODUCT_QUANTITY'],
            "PRODUCT_PROPERTIES" => $arParams["PRODUCT_PROPERTIES"],
            "ELEMENT_ID" => $elementId,
            "ELEMENT_CODE" => $elementCode,
            "SECTION_ID" => "", // Пустое значение, т.к. у нас нет разделов
            "SECTION_CODE" => "",
            "SEF_FOLDER" => "/tariffs/",
            "DETAIL_URL" => "/tariffs/#ELEMENT_CODE#/",
            "CONVERT_CURRENCY" => $arParams["CONVERT_CURRENCY"],
            "CURRENCY_ID" => $arParams["CURRENCY_ID"],
            "HIDE_NOT_AVAILABLE" => $arParams["HIDE_NOT_AVAILABLE"],
            "USE_ELEMENT_COUNTER" => $arParams["USE_ELEMENT_COUNTER"],
            "SHOW_SIMILAR_PRODUCTS" => $arParams["SHOW_SIMILAR_PRODUCTS"],
            "REQUEST_FORM_ID" => $arParams["REQUEST_FORM_ID"],
            "AJAX_MODE" => "N", // Временно отключаем AJAX для отладки
        ),
        $component,
        array("HIDE_ICONS" => "Y")
    );?>

    <?if (!$ElementID && $USER->IsAdmin()):?>
        <div style="color: red; padding: 10px; margin: 10px 0; border: 1px solid #ffcccc; background: #ffeeee;">
            <p>Ошибка: Элемент не найден или недоступен.</p>
            <p>ID: <?=$elementId?>, CODE: <?=$elementCode?></p>
            <p>Проверьте правильность символьного кода и настройки инфоблока.</p>
        </div>
    <?endif;?>
</div>