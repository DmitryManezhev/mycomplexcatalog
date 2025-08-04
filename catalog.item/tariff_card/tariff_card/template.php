<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;

$arItem = $arResult['ITEM'];
$this->setFrameMode(true);

$editAreaId = $arResult['AREA_ID'];
if ($editAreaId) {
    $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
    $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
}

// Формируем правильный URL для детальной страницы
$detailUrl = "/tariffs/{$arItem['CODE']}/";

// ID блока для корзины
$basketDivId = 'bx_basket_div_' . $arItem['ID'];
?>

<div class="tariff-card js-popup-block" 
     data-id="<?= $arItem['ID'] ?>"
     id="<?= $editAreaId ?>">

    <!-- Скрытые данные для системы корзины -->
    <div style="display: none;" data-item='<?= $arItem['BASKET_DATA_JSON'] ?>'></div>

    <? if ($arItem['PREVIEW_PIC']): ?>
        <div class="tariff-card__image-wrapper">
            <img src="<?= $arItem['PREVIEW_PIC'] ?>" 
                 alt="<?= htmlspecialchars($arItem['NAME']) ?>" 
                 class="tariff-card__img">
        </div>
    <? endif; ?>

    <div class="tariff-card__content">
        <h3 class="tariff-card__title">
            <a href="<?= $detailUrl ?>" 
   class="tariff-card__title-link js-ajax-link" 
   data-history="true" 
   data-target-container="#tariff-detail-ajax-container">
    <?= htmlspecialchars($arItem['NAME']) ?>
</a>
        </h3>

        <div class="tariff-card__price">
            <? if ($arItem['PRICE'] > 0): ?>
                <?= number_format($arItem['PRICE'], 0, '.', ' ') ?> ₽
                <span class="tariff-card__price-unit">за ТС</span>
            <? else: ?>
                <span class="tariff-card__price-contract">Цена по договорённости</span>
            <? endif; ?>
        </div>

        <? if ($arItem['PREVIEW_TEXT']): ?>
            <div class="tariff-card__text"><?= $arItem['PREVIEW_TEXT'] ?></div>
        <? endif; ?>

        <!-- Основные характеристики -->
        <div class="tariff-card__characteristics">
            <? foreach ($arItem['CHARACTERISTICS'] as $char): ?>
                <div class="characteristic-item">
                    <span class="characteristic-icon"><?= $char['ICON'] ?></span>
                    <span class="characteristic-content">
                        <span class="characteristic-label"><?= $char['NAME'] ?>:</span>
                        <span class="characteristic-value <?= $char['CLASS'] ?? '' ?>">
                            <?= $char['VALUE'] ?>
                        </span>
                    </span>
                </div>
            <? endforeach; ?>
        </div>

        <!-- Дополнительная информация о стоимости -->
        <? if ($arItem['EQUIPMENT_COST'] > 0 || $arItem['INSTALLATION_COST'] > 0 || $arItem['SUBSCRIPTION_COST'] > 0): ?>
            <div class="tariff-card__costs">
                <? if ($arItem['EQUIPMENT_COST'] > 0): ?>
                    <div class="cost-item">
                        <span class="cost-label">Оборудование:</span>
                        <span class="cost-value"><?= number_format($arItem['EQUIPMENT_COST'], 0, '.', ' ') ?> ₽</span>
                    </div>
                <? endif; ?>
                <? if ($arItem['INSTALLATION_COST'] > 0): ?>
                    <div class="cost-item">
                        <span class="cost-label">Установка:</span>
                        <span class="cost-value"><?= number_format($arItem['INSTALLATION_COST'], 0, '.', ' ') ?> ₽</span>
                    </div>
                <? endif; ?>
                <? if ($arItem['SUBSCRIPTION_COST'] > 0): ?>
                    <div class="cost-item">
                        <span class="cost-label">Абонентская плата:</span>
                        <span class="cost-value"><?= number_format($arItem['SUBSCRIPTION_COST'], 0, '.', ' ') ?> ₽/год</span>
                    </div>
                <? endif; ?>
            </div>
        <? endif; ?>

        <!-- Блок покупки в стиле Aspro -->
        <div class="catalog-block__info-bottom">
            <div class="line-block line-block--8 line-block--8-vertical flexbox--wrap flexbox--justify-center">
                <div class="line-block__item js-btn-state-wrapper flex-1 catalog-wide-button">
                    <div class="js-replace-btns js-config-btns">
                        <div class="buy_block btn-actions__inner" id="<?= $basketDivId ?>">
                            <div class="buttons">
                                <div class="line-block line-block--12-vertical line-block--align-normal flexbox--direction-column">
                                    <div class="line-block__item">
                                        <? if ($arItem['CATALOG_QUANTITY'] > 0): ?>
                                            <!-- Кнопка "В корзину" -->
                                            <span class="item-action item-action--basket">
                                                <span class="btn btn-default btn-sm btn-wide to_cart animate-load js-item-action has-ripple" 
                                                      data-action="basket" 
                                                      data-id="<?= $arItem['ID'] ?>" 
                                                      data-iblock="<?= $arItem['IBLOCK_ID'] ?>"
                                                      data-ratio="1" 
                                                      data-float_ratio="1" 
                                                      data-quantity="<?= $arItem['VEHICLE_COUNT'] ?>" 
                                                      data-max="<?= $arItem['CATALOG_QUANTITY'] ?>" 
                                                      data-bakset_div="<?= $basketDivId ?>" 
                                                      data-props="" 
                                                      data-add_props="N" 
                                                      data-part_props="N" 
                                                      data-empty_props="Y" 
                                                      data-offers="" 
                                                      title="В корзину" 
                                                      data-title="В корзину" 
                                                      data-title_added="В корзине">
                                                    В корзину
                                                </span>
                                            </span>
                                            
                                            <!-- Счетчик количества (показывается когда товар в корзине) -->
                                            <div class="btn btn-default in_cart btn-sm has-ripple ts-tariff" style="display: none;">
                                                <span>Укажите кол-во ТС</span>
                                                <div class="counter js-ajax">
                                                    <span class="counter__action counter__action--minus" data-min="1">-</span>
                                                    <div class="counter__count-wrapper">
                                                        <input type="text" 
                                                               value="<?= $arItem['VEHICLE_COUNT'] ?>" 
                                                               class="counter__count" 
                                                               maxlength="255"
                                                               data-entity="basket-item-quantity-field">
                                                    </div>
                                                    <span class="counter__action counter__action--plus" data-max="<?= $arItem['CATALOG_QUANTITY'] ?>">+</span>
                                                </div>
                                            </div>
                                        <? else: ?>
                                            <!-- Кнопка "Оставить заявку" -->
                                            <span class="item-action item-action--basket">
                                                <a href="javascript:void(0);" 
                                                   class="btn btn-default btn-sm btn-wide animate-load has-ripple" 
                                                   data-event="jqm" 
                                                   data-param-id="4">
                                                    Оставить заявку
                                                </a>
                                            </span>
                                        <? endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ссылка "Подробнее" -->
            <div class="line-block line-block--8 line-block--8-vertical flexbox--wrap flexbox--justify-center" style="margin-top: 15px;">
                <div class="line-block__item flex-1">
<a href="<?= $detailUrl ?>" 
   class="btn btn-default btn-sm btn-wide btn-transparent-border js-ajax-link" 
   data-history="true"
   data-target-container="#tariff-detail-ajax-container">
    Подробнее
</a>
                </div>
            </div>
        </div>
    </div>
</div>