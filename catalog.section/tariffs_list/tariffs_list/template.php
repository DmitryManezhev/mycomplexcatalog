<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);

// Проверяем, является ли запрос AJAX
$isAjax = isset($_GET['ajax']) && $_GET['ajax'] === 'Y';
?><?

use Bitrix\Main\Localization\Loc;

// Подключаем JS и CSS Aspro
if (\Bitrix\Main\Loader::includeModule('aspro.lite')) {
    $APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH.'/js/jquery.history.js');
    TSolution\Extensions::init(['item_action']);
}

$isAjax = $arParams["AJAX_REQUEST"] == "Y";
$bMobileScrolledItems = $arParams["MOBILE_SCROLLED"] === "Y";

if (!$isAjax) {
    $this->SetViewTarget('more_text_title');
    if (($arParams['HEADING_COUNT_ELEMENTS'] == 'Y') && (int)$arResult['NAV_RESULT']->NavRecordCount > 0) {
        $textCount = TSolution\Functions::declOfNum(
            $arResult['NAV_RESULT']->NavRecordCount, 
            [Loc::getMessage('ONE_ITEM'), Loc::getMessage('TWO_ITEM'), Loc::getMessage('FIVE_ITEM')]
        );
        echo '<span class="element-count-wrapper"><span class="element-count color_999 rounded-4">'.$textCount.'</span></span>';
    }
    $this->EndViewTarget();
}
?>

<? if (!$isAjax): ?>
<div class="catalog-items catalog-block tariffs-catalog">
    <div class="catalog-block items">
<? endif; ?>

<? if ($arResult['ITEMS']): ?>
    <div class="tariffs-list js_append <?= $isAjax ? 'js_ajax' : '' ?>">
        <? foreach ($arResult['ITEMS'] as $key => $arItem): ?>
            <?
            $APPLICATION->IncludeComponent(
                "bitrix:catalog.item",
                "tariff_card",
                array(
                    'RESULT' => array(
                        'ITEM' => $arItem,
                        'AREA_ID' => $this->GetEditAreaId($arItem['ID']),
                        'TYPE' => 'card',
                        'BIG_LABEL' => 'N',
                        'BIG_DISCOUNT_PERCENT' => 'N',
                        'BIG_RATING' => 'N',
                        'CATALOG_SUBSCRIPTION' => 'N',
                        'LABEL_PROP' => $arParams['LABEL_PROP'],
                    ),
                    'PARAMS' => $arParams + array(
                        'SKU_PROPS' => $arResult['SKU_PROPS'][$arItem['IBLOCK_ID']],
                        'OFFERS' => $arResult['OFFERS'][$arItem['ID']],
                        'ELEMENT_ID' => $arItem['ID'],
                        'SECTION_ID' => $arResult['SECTION']['ID'],
                        'CACHE_GROUPS' => $arParams['CACHE_GROUPS'],
                    )
                ),
                $component,
                array(
                    'HIDE_ICONS' => 'Y'
                )
            );
            ?>
        <? endforeach; ?>
    </div>

    <? if (!$isAjax): ?>
        <div class="wrap_nav bottom_nav_wrapper">
    <? endif; ?>

    <div class="bottom_nav_wrapper nav-compact">
        <div class="bottom_nav <?= ($bMobileScrolledItems ? 'hide-600' : ''); ?>" 
             <?= ($arParams['HEADING_COUNT_ELEMENTS'] == 'Y' ? 'data-all_count="'.$textCount.'"' : '') ?> 
             <?= ($arParams['AJAX_REQUEST'] == "Y" ? "style='display: none; '" : ""); ?> 
             data-count="<?= $arResult['NAV_RESULT']->NavRecordCount; ?>" 
             data-parent=".catalog-block" 
             data-append=".tariffs-list">
            <? if ($arParams['DISPLAY_BOTTOM_PAGER']): ?>
                <?= $arResult['NAV_STRING'] ?>
            <? endif; ?>
        </div>
    </div>

    <? if (!$isAjax): ?>
        </div>
    <? endif; ?>

<? elseif ($arParams['IS_CATALOG_PAGE'] == 'Y'): ?>
    <div class="no_goods catalog_block_view">
        <div class="no_products">
            <div class="wrap_text_empty">
                <? if ($_REQUEST["set_filter"]): ?>
                    <? $APPLICATION->IncludeFile(SITE_DIR."include/section_no_products_filter.php", Array(), Array("MODE" => "html", "NAME" => GetMessage('EMPTY_CATALOG_DESCR'))); ?>
                <? else: ?>
                    <? $APPLICATION->IncludeFile(SITE_DIR."include/section_no_products.php", Array(), Array("MODE" => "html", "NAME" => GetMessage('EMPTY_CATALOG_DESCR'))); ?>
                <? endif; ?>
            </div>
        </div>
    </div>
<? endif; ?>

<? if (!$isAjax): ?>
    </div> <!-- .catalog-block -->
</div> <!-- .catalog-items -->
<? endif; ?>

<script>
BX.ready(function() {
    // Инициализация функций корзины
    if (typeof JItemAction !== 'undefined') {
        JItemAction.factory(document.querySelectorAll('.js-item-action'));
        JItemAction.markItems();
        JItemAction.markBadges();
    }
    
    // Инициализация счетчиков
    if (typeof initCountdown === "function") {
        initCountdown();
    }
    
    // AJAX обновление корзины
    BX.addCustomEvent("onBasketChange", function() {
        if (typeof JItemAction !== 'undefined') {
            JItemAction.markItems();
            JItemAction.markBadges();
        }
    });
});
</script>