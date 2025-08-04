BX.ready(function() {
    // Обработчик AJAX-ссылок
    BX.bindDelegate(document.body, 'click', {className: 'js-ajax-link'}, function(e) {
        e.preventDefault();
        
        var url = this.getAttribute('href');
        var useHistory = this.getAttribute('data-history') === 'true';
        
        // Показываем индикатор загрузки
        var loader = BX.create('div', {
            props: {className: 'tariff-ajax-loader'},
            html: '<div class="spinner"></div>'
        });
        document.body.appendChild(loader);
        
        // Определяем, какой контейнер нужно обновить
        var containerSelector = this.getAttribute('data-target-container') || 
                              (url.indexOf('/tariffs/') === 0 && url.length > 9 ? 
                               '#tariff-detail-ajax-container' : '#tariffs-list-container');
        
        var container = document.querySelector(containerSelector);
        if (!container) {
            container = document.querySelector('.center_block') || 
                       document.querySelector('#content') || 
                       document.querySelector('main');
        }
        
        // Выполняем AJAX-запрос с использованием BX.ajax.get
        BX.ajax.get(
            url + '?ajax=Y&r=' + Math.random(), // Добавляем случайный параметр для предотвращения кеширования
            function(data) {
                try {
                    // Обновляем содержимое контейнера
                    container.innerHTML = data;
                    
                    // Обновляем заголовок страницы
                    var titleMatch = data.match(/<title>(.*?)<\/title>/i);
                    if (titleMatch && titleMatch[1]) {
                        document.title = titleMatch[1];
                    }
                    
                    // Выполняем скрипты из загруженного HTML
                    var scriptRegex = /<script[^>]*>([\s\S]*?)<\/script>/gi;
                    var match;
                    var scripts = [];
                    
                    while (match = scriptRegex.exec(data)) {
                        if (match[1] && match[1].trim() !== '') {
                            try {
                                eval(match[1]);
                            } catch (e) {
                                console.error('Error executing script:', e);
                            }
                        }
                    }
                    
                    // Прокручиваем страницу вверх
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                    
                    // Обновляем историю браузера
                    if (useHistory && window.history) {
                        window.history.pushState({url: url}, document.title, url);
                    }
                    
                    // Повторно инициализируем все скрипты
                    initQuantityControls();
                    initSmoothScroll();
                    
                    // Инициализируем функционал Aspro
                    if (typeof JItemAction !== 'undefined') {
                        JItemAction.factory(document.querySelectorAll('.js-item-action'));
                        JItemAction.markItems();
                        JItemAction.markBadges();
                    }
                } catch (e) {
                    console.error('Error processing AJAX response:', e);
                    // В случае ошибки просто перенаправляем
                    window.location.href = url;
                }
                
                // Удаляем индикатор загрузки
                if (loader) {
                    BX.remove(loader);
                }
            }
        );
    });
    
    // Обработка нажатия кнопки "Назад" в браузере
    if (window.history && window.history.pushState) {
        window.addEventListener('popstate', function(e) {
            if (e.state && e.state.url) {
                console.log('Popstate event: ', e.state.url);
                // Перезагружаем страницу с новым URL
                window.location.href = e.state.url;
            }
        });
    }
    
    // Инициализация при загрузке страницы
    initQuantityControls();
    initSmoothScroll();
    
    // Инициализация Aspro функций
    if (typeof JItemAction !== 'undefined') {
        JItemAction.factory(document.querySelectorAll('.js-item-action'));
        JItemAction.markItems();
        JItemAction.markBadges();
        
        // Перехват событий добавления в корзину
        BX.addCustomEvent("onBasketChange", function() {
            console.log('Basket changed event triggered');
            JItemAction.markItems();
            JItemAction.markBadges();
        });
    }
});

// Функция для инициализации количества товара
function initQuantityControls() {
    const quantityControls = document.querySelectorAll('.quantity-controls');
    
    quantityControls.forEach(control => {
        const minusBtn = control.querySelector('[data-action="minus"]');
        const plusBtn = control.querySelector('[data-action="plus"]');
        const input = control.querySelector('.quantity-field');
        
        if (minusBtn && plusBtn && input) {
            // Находим кнопку корзины
            const basketBtn = control.closest('.buy-block')?.querySelector('.js-item-action[data-action="basket"]') || 
                            document.querySelector('.js-item-action[data-action="basket"]');
            
            // Обновление количества в кнопке корзины
            const updateBasketQuantity = function() {
                if (basketBtn) {
                    const quantity = parseInt(input.value) || 1;
                    basketBtn.setAttribute('data-quantity', quantity);
                    console.log('Updated basket quantity to', quantity);
                    
                    // Обновляем итоговую стоимость, если есть
                    const totalAmount = document.querySelector('.total-amount');
                    if (totalAmount) {
                        const pricePerItem = parseFloat(totalAmount.getAttribute('data-price')) || 0;
                        if (pricePerItem) {
                            totalAmount.textContent = new Intl.NumberFormat('ru-RU').format(pricePerItem * quantity) + ' ₽';
                        }
                    }
                }
            };
            
            // Уменьшение количества
            minusBtn.addEventListener('click', function() {
                const min = parseInt(input.getAttribute('min')) || 1;
                const currentValue = parseInt(input.value) || 1;
                
                if (currentValue > min) {
                    input.value = currentValue - 1;
                    updateBasketQuantity();
                }
            });
            
            // Увеличение количества
            plusBtn.addEventListener('click', function() {
                const max = parseInt(input.getAttribute('max')) || 999;
                const currentValue = parseInt(input.value) || 1;
                
                if (currentValue < max) {
                    input.value = currentValue + 1;
                    updateBasketQuantity();
                }
            });
            
            // Изменение значения вручную
            input.addEventListener('change', function() {
                const min = parseInt(input.getAttribute('min')) || 1;
                const max = parseInt(input.getAttribute('max')) || 999;
                let currentValue = parseInt(input.value) || 1;
                
                if (currentValue < min) {
                    currentValue = min;
                } else if (currentValue > max) {
                    currentValue = max;
                }
                
                input.value = currentValue;
                updateBasketQuantity();
            });
            
            // Инициализация при загрузке
            updateBasketQuantity();
        }
    });
}

// Плавная прокрутка к секциям
function initSmoothScroll() {
    const navLinks = document.querySelectorAll('a[href^="#"]');
    
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            
            if (targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                e.preventDefault();
                
                window.scrollTo({
                    top: targetElement.offsetTop - 80, // Отступ для фиксированного хедера
                    behavior: 'smooth'
                });
            }
        });
    });
}