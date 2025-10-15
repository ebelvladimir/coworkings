export class Menu {
    constructor() {
        this.items = []; // Массив для хранения пунктов меню
    }

    addItem(item) {
        // Проверка обязательных свойств
        if (!item.label || (!item.link && !item.route)) {
            throw new Error("Обязательные свойства: label и link/route");
        }

        // Создаем новый элемент меню и добавляем его в массив
        this.items.push(new MenuItem(item.label, item.route, item.link, item.icon, item.condition, route));
        return this; // Возвращаем текущий объект для цепочки вызовов
    }

    // Переопределяем Symbol.iterator для итерируемости
    [Symbol.iterator]() {
        let index = 0;
        const items = this.items;

        return {
            next: () => {
                if (index < items.length) {
                    return { value: items[index++], done: false };
                } else {
                    return { done: true };
                }
            }
        };
    }
}

class MenuItem {
    constructor(label, route = '', link = '', icon = '', condition = true, routeFunction) {
        this.label = label; // Название пункта меню
        this.link = link;   // Ссылка
        this.route = route; // Имя маршрута
        this.icon = icon;   // Класс иконки (необязательное)
        this.condition = condition; // Условие отображения (необязательное)
        this.active = false;
        this.isExternal = false;

        // Если link пустой, генерируем его из route
        if (this.link === '' && this.route) {
            this.link = routeFunction(this.route); // Используем переданную функцию route
        }

        // Проверяем, является ли текущий маршрут активным
        if (this.route !== '') {
            this.active = routeFunction().current(this.route+'*');
        }

        // Проверяем, является ли ссылка внешней
        if (this.link !== '') {
            this.isExternal = this.isExternalLink(this.link);
        }
    }

    isExternalLink(url) {
        const currentUrl = new URL(window.location.href);
        const linkUrl = new URL(url, currentUrl.origin);
        return linkUrl.protocol !== currentUrl.protocol || linkUrl.host !== currentUrl.host;
    }
}
