<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);

// Проверяем, является ли запрос AJAX
$isAjax = isset($_GET['ajax']) && $_GET['ajax'] === 'Y';

// Подключаем стили и скрипты
$APPLICATION->SetAdditionalCSS($templateFolder.'/style.css');
$APPLICATION->AddHeadScript($templateFolder.'/script.js');

// Подключаем функции Aspro
if (\Bitrix\Main\Loader::includeModule('aspro.lite')) {
    TSolution\Extensions::init(['item_action']);
}
?><?
// Подключаем стили и скрипты
$APPLICATION->SetAdditionalCSS($templateFolder.'/style.css');
$APPLICATION->AddHeadScript($templateFolder.'/script.js');

// Подключаем функции Aspro
if (\Bitrix\Main\Loader::includeModule('aspro.lite')) {
    TSolution\Extensions::init(['item_action']);
}

$arItem = $arResult;
if (!$arItem || !$arItem['ID']) {
    echo '<p>Тариф не найден</p>';
    return;
}

// Устанавливаем мета-теги
$APPLICATION->SetTitle($arItem['NAME']);
if ($arItem['PREVIEW_TEXT']) {
    $APPLICATION->SetPageProperty('description', strip_tags($arItem['PREVIEW_TEXT']));
}

$editAreaId = $this->GetEditAreaId($arItem['ID']);
$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BCE_CATALOG_DELETE_CONFIRM')));

// ID блока для корзины - используем такой же формат, как в списке
$basketDivId = 'bx_basket_div_' . $arItem['ID'];
?>

<div class="tariff-landing" id="<?=$editAreaId?>">
    <!-- Скрытые данные для корзины -->
    <div style="display: none;" data-item='<?= $arItem['BASKET_DATA_JSON'] ?>'></div>
    
    <!-- Шапка лендинга с героем -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-wrapper">
                <div class="hero-content">
                    <div class="hero-nav">
                        <a href="/tariffs/" 
   class="back-link js-ajax-link" 
   data-history="true" 
   data-target-container="#tariffs-list-container">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M19 12H5M5 12L12 19M5 12L12 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    Назад к списку тарифов
</a>
                    </div>
                    
                    <h1 class="hero-title"><?= htmlspecialchars($arItem['NAME']) ?></h1>
                    
                    <? if ($arItem['PREVIEW_TEXT']): ?>
                        <div class="hero-description"><?= $arItem['PREVIEW_TEXT'] ?></div>
                    <? endif; ?>
                    
                    <div class="hero-price-block">
                       <div class="hero-price">
                            <? if ($arItem['PRICE'] > 0): ?>
                                <span class="price-value"><?= number_format($arItem['PRICE'], 0, '.', ' ') ?> ₽</span>
                                <span class="price-unit">за 1 транспортное средство</span>
                            <? else: ?>
                                <span class="price-value">По договорённости</span>
                            <? endif; ?>
                        </div>
                        
                        <div class="hero-cta">
                            <div class="buy-block" data-entity="basket-item" data-id="<?= $arItem['ID'] ?>">
                                <div class="quantity-selection">
                                    <label class="quantity-label">Количество ТС:</label>
                                    <div class="quantity-controls">
                                        <button type="button" class="quantity-btn" data-action="minus">−</button>
                                        <input type="number" 
                                               class="quantity-field" 
                                               value="<?= $arItem['VEHICLE_COUNT'] ?: 1 ?>" 
                                               min="1" 
                                               max="<?= $arItem['CATALOG_QUANTITY'] ?>"
                                               data-entity="basket-item-quantity-field">
                                        <button type="button" class="quantity-btn" data-action="plus">+</button>
                                    </div>
                                </div>
                                
                                <div class="buy-action">
                                    <? if ($arItem['CATALOG_QUANTITY'] > 0): ?>
                                        <!-- Используем стандартный механизм корзины Aspro -->
                                        <div class="buttons" id="<?= $basketDivId ?>">
                                            <span class="item-action item-action--basket">
                                                <button class="btn btn-primary js-item-action" 
                                                        data-action="basket" 
                                                        data-id="<?= $arItem['ID'] ?>" 
                                                        data-iblock="<?= $arItem['IBLOCK_ID'] ?>"
                                                        data-ratio="1" 
                                                        data-float_ratio="1" 
                                                        data-quantity="<?= $arItem['VEHICLE_COUNT'] ?: 1 ?>" 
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
                                                    <span class="btn-text">Добавить в корзину</span>
                                                </button>
                                            </span>
                                        </div>
                                    <? else: ?>
                                        <a href="javascript:void(0);" 
                                           class="btn btn-secondary" 
                                           data-event="jqm" 
                                           data-param-id="<?= $arParams['REQUEST_FORM_ID'] ?: 4 ?>">
                                            Оставить заявку
                                        </a>
                                    <? endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="hero-image">
                    <? if ($arItem['DETAIL_PIC']): ?>
                        <img src="<?= $arItem['DETAIL_PIC'] ?>" 
                             alt="<?= htmlspecialchars($arItem['NAME']) ?>" 
                             class="main-image">
                    <? elseif ($arItem['PREVIEW_PIC']): ?>
                        <img src="<?= $arItem['PREVIEW_PIC'] ?>" 
                             alt="<?= htmlspecialchars($arItem['NAME']) ?>" 
                             class="main-image">
                    <? endif; ?>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Характеристики -->
    <section class="features-section" id="features">
        <div class="container">
            <h2 class="section-title">Характеристики тарифа</h2>
            
            <div class="features-grid">
                <? foreach ($arItem['CHARACTERISTICS'] as $char): ?>
                    <div class="feature-card">
                        <div class="feature-icon"><?= $char['ICON'] ?></div>
                        <div class="feature-content">
                            <div class="feature-title"><?= $char['NAME'] ?></div>
                            <div class="feature-value <?= $char['CLASS'] ?? '' ?>">
                                <?= $char['VALUE'] ?>
                            </div>
                        </div>
                    </div>
                <? endforeach; ?>
            </div>
        </div>
    </section>
    
    <!-- Описание тарифа -->
    <? if ($arItem['DETAIL_TEXT']): ?>
    <section class="description-section" id="description">
        <div class="container">
            <h2 class="section-title">Описание тарифа</h2>
            
            <div class="description-content">
                <?= $arItem['DETAIL_TEXT'] ?>
            </div>
        </div>
    </section>
    <? endif; ?>
    
    <!-- Стоимость услуг -->
    <? if ($arItem['EQUIPMENT_COST'] > 0 || $arItem['INSTALLATION_COST'] > 0 || $arItem['SUBSCRIPTION_COST'] > 0): ?>
    <section class="pricing-section" id="pricing">
        <div class="container">
            <h2 class="section-title">Стоимость услуг</h2>
            
            <div class="pricing-table">
                <? if ($arItem['EQUIPMENT_COST'] > 0): ?>
                    <div class="pricing-row">
                        <div class="pricing-item">
                            <div class="pricing-item-name">Оборудование</div>
                            <div class="pricing-item-description">
                                <?= $arItem['EQUIPMENT_TYPE'] ? 'Устройство ' . $arItem['EQUIPMENT_TYPE'] : 'Стоимость оборудования' ?>
                            </div>
                        </div>
                        <div class="pricing-item-price">
                            <?= number_format($arItem['EQUIPMENT_COST'], 0, '.', ' ') ?> ₽
                        </div>
                    </div>
                <? endif; ?>
                
                <? if ($arItem['INSTALLATION_COST'] > 0): ?>
                    <div class="pricing-row">
                        <div class="pricing-item">
                            <div class="pricing-item-name">Установка и настройка</div>
                            <div class="pricing-item-description">
                                Профессиональная установка оборудования и его первичная настройка
                            </div>
                        </div>
                        <div class="pricing-item-price">
                            <?= number_format($arItem['INSTALLATION_COST'], 0, '.', ' ') ?> ₽
                        </div>
                    </div>
                <? endif; ?>
                
                <? if ($arItem['SUBSCRIPTION_COST'] > 0): ?>
                    <div class="pricing-row">
                        <div class="pricing-item">
                            <div class="pricing-item-name">Абонентская плата</div>
                            <div class="pricing-item-description">
                                Ежегодное обслуживание и доступ к сервисам
                            </div>
                        </div>
                        <div class="pricing-item-price">
                            <?= number_format($arItem['SUBSCRIPTION_COST'], 0, '.', ' ') ?> ₽/год
                        </div>
                    </div>
                <? endif; ?>
                
                <div class="pricing-row pricing-total">
                    <div class="pricing-item">
                        <div class="pricing-item-name">Итого</div>
                        <div class="pricing-item-description">
                            Полная стоимость за первый год
                        </div>
                    </div>
                    <div class="pricing-item-price">
                        <?= number_format(
                            ($arItem['EQUIPMENT_COST'] ?: 0) + 
                            ($arItem['INSTALLATION_COST'] ?: 0) + 
                            ($arItem['SUBSCRIPTION_COST'] ?: 0), 
                            0, '.', ' ') ?> ₽
                    </div>
                </div>
            </div>
        </div>
    </section>
    <? endif; ?>
    
    <!-- Что входит в тариф -->
    <? if ($arItem['PACKAGE_DESCRIPTION']): ?>
    <section class="package-section" id="package">
        <div class="container">
            <h2 class="section-title">Что входит в тариф</h2>
            
            <div class="package-content">
                <?= $arItem['PACKAGE_DESCRIPTION'] ?>
            </div>
        </div>
    </section>
    <? endif; ?>
    
    <!-- Преимущества -->
    <section class="advantages-section" id="advantages">
        <div class="container">
            <h2 class="section-title">Наши преимущества</h2>
            
            <div class="advantages-grid">
                <? foreach ($arItem['ADVANTAGES'] as $adv): ?>
                    <div class="advantage-card">
                        <div class="advantage-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <? if ($adv['ICON'] == 'check-circle'): ?>
                                    <path d="M22 11.08V12C21.9988 14.1564 21.3005 16.2547 20.0093 17.9818C18.7182 19.709 16.9033 20.9725 14.8354 21.5839C12.7674 22.1953 10.5573 22.1219 8.53447 21.3746C6.51168 20.6273 4.78465 19.2461 3.61096 17.4371C2.43727 15.628 1.87979 13.4881 2.02168 11.3363C2.16356 9.18455 2.99721 7.13631 4.39828 5.49706C5.79935 3.85781 7.69279 2.71537 9.79619 2.24013C11.8996 1.7649 14.1003 1.98232 16.07 2.85999" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M22 4L12 14.01L9 11.01" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <? elseif ($adv['ICON'] == 'shield-check'): ?>
                                    <path d="M12 22C12 22 20 18 20 12V5L12 2L4 5V12C4 18 12 22 12 22Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M9 12L11 14L15 10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <? elseif ($adv['ICON'] == 'clock'): ?>
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M12 6V12L16 14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <? elseif ($adv['ICON'] == 'database'): ?>
                                    <ellipse cx="12" cy="5" rx="9" ry="3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M21 12C21 13.66 16.97 15 12 15C7.03 15 3 13.66 3 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M3 5V19C3 20.66 7.03 22 12 22C16.97 22 21 20.66 21 19V5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <? else: ?>
                                    <path d="M18 10L12 16L6 10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <? endif; ?>
                            </svg>
                        </div>
                        <h3 class="advantage-title"><?= $adv['TITLE'] ?></h3>
                        <p class="advantage-text"><?= $adv['TEXT'] ?></p>
                    </div>
                <? endforeach; ?>
            </div>
        </div>
    </section>
    
    <!-- CTA секция -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-wrapper">
                <div class="cta-content">
                    <h2 class="cta-title">Готовы начать?</h2>
                    <p class="cta-text">Оставьте заявку прямо сейчас и получите консультацию специалиста</p>
                </div>
                
                <div class="cta-action">
                    <a href="javascript:void(0);" 
                       class="btn btn-cta" 
                       data-event="jqm" 
                       data-param-id="<?= $arParams['REQUEST_FORM_ID'] ?: 4 ?>">
                        Получить консультацию
                    </a>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Похожие тарифы -->
    <? if ($arParams['SHOW_SIMILAR_PRODUCTS'] == 'Y'): ?>
        <section class="similar-section" id="similar">
            <div class="container">
                <h2 class="section-title">Похожие тарифы</h2>
                
                <?$APPLICATION->IncludeComponent(
                    "bitrix:catalog.section",
                    "tariffs_list",
                    array(
                        "IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
                        "IBLOCK_ID" => $arParams["IBLOCK_ID"],
                        "SECTION_ID" => $arResult["IBLOCK_SECTION_ID"],
                        "ELEMENT_SORT_FIELD" => "rand",
                        "ELEMENT_SORT_ORDER" => "asc",
                        "FILTER_NAME" => "arrSimilarFilter",
                        "INCLUDE_SUBSECTIONS" => "Y",
                        "PAGE_ELEMENT_COUNT" => "3",
                        "PRICE_CODE" => $arParams["PRICE_CODE"],
                        "CACHE_TYPE" => "N",
                        "CACHE_TIME" => $arParams["CACHE_TIME"],
                        "DISPLAY_BOTTOM_PAGER" => "N",
                        "DISPLAY_TOP_PAGER" => "N",
                        // Передаем параметры для формирования корректных URL
                        "DETAIL_URL" => "/tariffs/#ELEMENT_CODE#/",
                        "SEF_FOLDER" => "/tariffs/",
                        "AJAX_MODE" => "N",
                    ),
                    $component,
                    array("HIDE_ICONS" => "Y")
                );?>
            </div>
        </section>
    <? endif; ?>
    
    <!-- Контактная информация -->
    <section class="contact-section" id="contact">
        <div class="container">
            <div class="contact-wrapper">
                <div class="contact-info">
                    <h2 class="section-title">Свяжитесь с нами</h2>
                    
                    <div class="contact-details">
                        <div class="contact-item">
                            <div class="contact-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M22 16.92V19.92C22.0011 20.1985 21.9441 20.4742 21.8325 20.7294C21.7209 20.9845 21.5573 21.2136 21.3521 21.4019C21.1469 21.5901 20.9046 21.7335 20.6408 21.8227C20.3769 21.9119 20.0974 21.9451 19.82 21.92C16.7428 21.5856 13.787 20.5341 11.19 18.85C8.77383 17.3147 6.72534 15.2662 5.19 12.85C3.49998 10.2412 2.44824 7.27097 2.12 4.18C2.09501 3.90347 2.12788 3.62476 2.2165 3.36163C2.30513 3.09849 2.44757 2.85669 2.63477 2.65162C2.82196 2.44655 3.04981 2.28271 3.30379 2.17052C3.55778 2.05833 3.83234 2.00026 4.11 2H7.11C7.59531 1.99522 8.06579 2.16708 8.43376 2.48353C8.80173 2.79999 9.04207 3.23945 9.11 3.72C9.23662 4.68007 9.47145 5.62273 9.81 6.53C9.94455 6.88792 9.97366 7.27691 9.89391 7.65088C9.81415 8.02485 9.62886 8.36811 9.36 8.64L8.09 9.91C9.51355 12.4135 11.5865 14.4865 14.09 15.91L15.36 14.64C15.6319 14.3711 15.9752 14.1858 16.3491 14.1061C16.7231 14.0263 17.1121 14.0554 17.47 14.19C18.3773 14.5286 19.3199 14.7634 20.28 14.89C20.7658 14.9585 21.2094 15.2032 21.5265 15.5775C21.8437 15.9518 22.0122 16.4296 22 16.92Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div class="contact-text">
                                <span class="contact-label">Телефон</span>
                                <a href="tel:<?= $arItem['CONTACTS']['PHONE'] ?>" class="contact-link"><?= $arItem['CONTACTS']['PHONE'] ?></a>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4 4H20C21.1 4 22 4.9 22 6V18C22 19.1 21.1 20 20 20H4C2.9 20 2 19.1 2 18V6C2 4.9 2.9 4 4 4Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M22 6L12 13L2 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div class="contact-text">
                                <span class="contact-label">Email</span>
                                <a href="mailto:<?= $arItem['CONTACTS']['EMAIL'] ?>" class="contact-link"><?= $arItem['CONTACTS']['EMAIL'] ?></a>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M21 10C21 17 12 23 12 23C12 23 3 17 3 10C3 7.61305 3.94821 5.32387 5.63604 3.63604C7.32387 1.94821 9.61305 1 12 1C14.3869 1 16.6761 1.94821 18.364 3.63604C20.0518 5.32387 21 7.61305 21 10Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M12 13C13.6569 13 15 11.6569 15 10C15 8.34315 13.6569 7 12 7C10.3431 7 9 8.34315 9 10C9 11.6569 10.3431 13 12 13Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div class="contact-text">
                                <span class="contact-label">Адрес</span>
                                <span class="contact-value"><?= $arItem['CONTACTS']['ADDRESS'] ?></span>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M12 6V12L16 14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div class="contact-text">
                                <span class="contact-label">Часы работы</span>
                                <span class="contact-value"><?= $arItem['CONTACTS']['WORKING_HOURS'] ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="contact-action">
                    <a href="javascript:void(0);" 
                       class="btn btn-secondary" 
                       data-event="jqm" 
                       data-param-id="<?= $arParams['REQUEST_FORM_ID'] ?: 4 ?>">
                        Оставить заявку
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Микроразметка Schema.org -->
<script type="application/ld+json">
{
    "@context": "http://schema.org",
    "@type": "Product",
    "name": "<?= htmlspecialchars($arItem['NAME'], ENT_QUOTES) ?>",
    "description": "<?= htmlspecialchars(strip_tags($arItem['PREVIEW_TEXT']), ENT_QUOTES) ?>",
    <? if ($arItem['DETAIL_PIC'] || $arItem['PREVIEW_PIC']): ?>
    "image": "<?= ($arItem['DETAIL_PIC'] ?: $arItem['PREVIEW_PIC']) ?>",
    <? endif; ?>
    "offers": {
        "@type": "Offer",
        "price": "<?= $arItem['PRICE'] ?>",
        "priceCurrency": "RUB",
        "availability": "<?= $arItem['CATALOG_QUANTITY'] > 0 ? 'http://schema.org/InStock' : 'http://schema.org/OutOfStock' ?>"
    }
}
</script>

<!-- JavaScript для обработки количества товара и корзины -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Инициализация счетчика количества и корзины
    initQuantityControls();
    
    // Пересчет количества для кнопки корзины
    function initQuantityControls() {
        const quantityField = document.querySelector('.quantity-field');
        const minusBtn = document.querySelector('.quantity-btn[data-action="minus"]');
        const plusBtn = document.querySelector('.quantity-btn[data-action="plus"]');
        const basketBtn = document.querySelector('.js-item-action[data-action="basket"]');
        
        if (quantityField && basketBtn) {
            // Обновление количества в кнопке корзины
            const updateBasketQuantity = function() {
                const quantity = parseInt(quantityField.value) || 1;
                basketBtn.setAttribute('data-quantity', quantity);
                console.log('Updated basket quantity to', quantity);
            };
            
            // Событие изменения поля количества
            quantityField.addEventListener('change', function() {
                let value = parseInt(this.value) || 1;
                const min = parseInt(this.getAttribute('min')) || 1;
                const max = parseInt(this.getAttribute('max')) || 999;
                
                if (value < min) value = min;
                if (value > max) value = max;
                
                this.value = value;
                updateBasketQuantity();
            });
            
            // Кнопка минус
            if (minusBtn) {
                minusBtn.addEventListener('click', function() {
                    let value = parseInt(quantityField.value) || 1;
                    const min = parseInt(quantityField.getAttribute('min')) || 1;
                    
                    if (value > min) {
                        quantityField.value = --value;
                        updateBasketQuantity();
                    }
                });
            }
            
            // Кнопка плюс
            if (plusBtn) {
                plusBtn.addEventListener('click', function() {
                    let value = parseInt(quantityField.value) || 1;
                    const max = parseInt(quantityField.getAttribute('max')) || 999;
                    
                    if (value < max) {
                        quantityField.value = ++value;
                        updateBasketQuantity();
                    }
                });
            }
            
            // Инициализация при загрузке
            updateBasketQuantity();
        }
    }
    
    // Инициализация функций Aspro
    if (typeof JItemAction !== 'undefined') {
        JItemAction.factory(document.querySelectorAll('.js-item-action'));
        JItemAction.markItems();
        JItemAction.markBadges();
    }
    
    // Обработка событий корзины
    BX.addCustomEvent("onBasketChange", function() {
        if (typeof JItemAction !== 'undefined') {
            JItemAction.markItems();
            JItemAction.markBadges();
        }
    });
});
</script>