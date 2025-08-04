<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$this->setFrameMode(true);

// Обработка AJAX-запроса
$isAjax = isset($_GET['ajax']) && $_GET['ajax'] === 'Y';
if ($isAjax) {
    $APPLICATION->RestartBuffer();
    // Отключаем ненужные компоненты и вывод для AJAX
    $APPLICATION->ShowHead();
}

// Подключаем стили и скрипты
if (!$isAjax) {
    $this->addExternalCss($templateFolder.'/style.css');
    $this->addExternalJS($templateFolder.'/script.js');
}

// Передаем параметры в JavaScript
if (!$isAjax) {
?>
<script>
BX.message({
    'SEF_FOLDER': '<?= CUtil::JSEscape($arResult["FOLDER"]) ?>',
    'SEF_URL_TEMPLATES_element': '<?= CUtil::JSEscape($arResult["URL_TEMPLATES"]["element"]) ?>',
    'CURRENT_PAGE': '<?= CUtil::JSEscape($APPLICATION->GetCurPage()) ?>'
});
</script>
<?
}

// Включаем хлебные крошки (даже для AJAX)
$APPLICATION->IncludeComponent(
    "bitrix:breadcrumb",
    "", // Шаблон хлебных крошек
    array(
        "START_FROM" => "0",
        "PATH" => "",
        "SITE_ID" => SITE_ID
    ),
    false,
    array("HIDE_ICONS" => "Y")
);

// Определяем, какую страницу показывать
try {
    if (isset($arResult["VARIABLES"]["ELEMENT_ID"]) || isset($arResult["VARIABLES"]["ELEMENT_CODE"])) {
        // Детальная страница элемента
        $elementPath = $_SERVER["DOCUMENT_ROOT"]."/".$templateFolder."/element.php";
        if (file_exists($elementPath)) {
            include($elementPath);
        } else {
            throw new Exception("Файл шаблона элемента не найден: ".$elementPath);
        }
    } else {
        // Главная страница со списком всех тарифов
        $sectionsPath = $_SERVER["DOCUMENT_ROOT"]."/".$templateFolder."/sections.php";
        if (file_exists($sectionsPath)) {
            include($sectionsPath);
        } else {
            throw new Exception("Файл шаблона разделов не найден: ".$sectionsPath);
        }
    }
} catch (Exception $e) {
    if ($USER->IsAdmin()) {
        echo '<div style="color: red; padding: 10px; margin: 10px 0; border: 1px solid #ffcccc; background: #ffeeee;">';
        echo 'Ошибка: ' . $e->getMessage();
        echo '</div>';
    } else {
        ShowError("Произошла ошибка при отображении страницы. Пожалуйста, свяжитесь с администратором.");
    }
}

// Завершение AJAX-запроса
if ($isAjax) {
    die();
}
?>