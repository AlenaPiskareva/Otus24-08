'use strict';

// URL нашего AJAX-обработчика
var GARAGE_AJAX_URL = '/local/php_interface/ajax/garage-popup.ajax.php';

// Регулярка для извлечения ID автомобиля из ссылки вида /crm/type/1038/details/1/
var CAR_URL_PATTERN = /\/crm\/type\/1038\/details\/(\d+)/;

// Перехватываем клик по всему документу ДО того как Битрикс его обработает (capture: true)
document.addEventListener('click', function (e) {

    var link = e.target.closest('a[href*="/crm/type/1038/details/"]');

    if (!link) {
        return;
    }

    // Проверяем — если карточка авто уже открыта в side panel, не открываем popup
    var iframes = document.querySelectorAll('.side-panel-iframe');
    for (var i = 0; i < iframes.length; i++) {
        if (iframes[i].src && iframes[i].src.indexOf('/crm/type/1038/details/') !== -1) {
            return; // мы уже внутри карточки авто
        }
    }


    // Извлекаем ID автомобиля из ссылки
    var href  = link.getAttribute('href');
    var match = href.match(CAR_URL_PATTERN);

    // Если не смогли найти ID — ничего не делаем
    if (!match) {
        return;
    }

    // Отменяем стандартный переход по ссылке
    e.preventDefault();
    e.stopImmediatePropagation();

    // Открываем наш popup
    var carId = parseInt(match[1], 10);
    openCarPopup(carId);

}, true);

/**
 * Загружает сделки по автомобилю и открывает popup.
 */
function openCarPopup(carId) {

    // Показываем лоадер пока грузим данные
    BX.showWait();

    BX.ajax({
        url:      GARAGE_AJAX_URL,
        method:   'POST',
        data:     { action: 'getDeals', carId: carId },
        dataType: 'json',

        // Данные загрузились — открываем popup
        onsuccess: function (response) {
            BX.closeWait();
            showPopup(carId, response.title, response.deals);
        },

        // Что-то пошло не так — показываем ошибку
        onfailure: function () {
            BX.closeWait();
            showError('Не удалось загрузить данные');
        },
    });
}

/**
 * Открывает BX.PopupWindow с таблицей сделок.
 */
function showPopup(carId, title, deals) {

    var popup = new BX.PopupWindow('car-popup-' + carId, null, {
        title:     title,
        content:   buildDealsTable(deals),
        width:     900,
        height:    500,
        closeIcon: true,
        overlay:   true,
        buttons: [
            new BX.PopupWindowButton({
                text:      'Закрыть',
                className: 'ui-btn ui-btn-primary',
                events: {
                    click: function () {
                        this.popupWindow.close();
                    },
                },
            }),
        ],
    });

    popup.show();
}

/**
 * Строит HTML-таблицу сделок.
 */
function buildDealsTable(deals) {

    // Если сделок нет — показываем сообщение
    if (!deals || deals.length === 0) {
        return `<div style="padding:30px;text-align:center;color:#888;">
            По данному автомобилю обращений не найдено
        </div>`;
    }

    // Строим строки таблицы
    var rows = '';
    for (var i = 0; i < deals.length; i++) {
        var d = deals[i];
        rows += `
            <tr>
                <td><a href="/crm/deal/details/${d.id}/" target="_blank">${esc(d.title)}</a></td>
                <td>${esc(d.dateCreate)}</td>
                <td>${esc(d.stageName)}</td>
                <td><a href="/company/personal/user/${d.assignedId}/" target="_blank">${esc(d.assignedName)}</a></td>
                <td>${esc(d.opportunity)}</td>
                <td>${esc(d.parts)}</td>
            </tr>
        `;
    }

    return `
        <style>
            .gd-table { width: 100%; border-collapse: collapse; font-size: 13px; }
            .gd-table th { background: #f5f7fa; padding: 10px 12px; text-align: left; font-weight: 600; color: #555; border-bottom: 2px solid #e0e0e0; }
            .gd-table td { padding: 10px 12px; border-bottom: 1px solid #f0f0f0; vertical-align: top; }
            .gd-table tr:last-child td { border-bottom: none; }
            .gd-table tr:hover td { background: #fafbfc; }
            .gd-table a { color: #5c9bd6; text-decoration: none; }
            .gd-table a:hover { text-decoration: underline; }
        </style>
        <table class="gd-table">
            <thead>
                <tr>
                    <th>Название</th>
                    <th>Дата</th>
                    <th>Стадия</th>
                    <th>Ответственный</th>
                    <th>Сумма</th>
                    <th>Запчасти</th>
                </tr>
            </thead>
            <tbody>${rows}</tbody>
        </table>
    `;
}

/**
 * Показывает popup с ошибкой.
 */
function showError(message) {
    var popup = new BX.PopupWindow('car-popup-error', null, {
        title:     'Ошибка',
        content:   `<div style="padding:20px;color:#e53935;">${esc(message)}</div>`,
        width:     400,
        closeIcon: true,
        overlay:   true,
    });
    popup.show();
}

/**
 * Защищает от XSS — заменяет опасные символы HTML на безопасные.
 */
function esc(str) {
    if (!str) {
        return '—';
    }
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}
