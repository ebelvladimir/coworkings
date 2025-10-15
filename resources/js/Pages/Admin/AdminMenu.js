import {Menu} from "@/Scripts/Menu.js";

let menu = new Menu()
    .addItem({label: 'Дашборд', route:'lk.admin.dashboard', icon:'pi-chart-line'})
    .addItem({label: 'Партнёры', route: 'lk.admin.partners.index', icon: 'pi-at'})
    .addItem({label: 'Настройки системы', route: 'lk.admin.settings', icon: 'pi-wrench'})
    // .addItem({label: 'Ресурсы', route: 'lk.admin.resource.index', icon: 'pi-book'})
    // .addItem({label: 'Истории', route: 'lk.admin.story.index', icon: 'pi-mobile'})
export default menu;
