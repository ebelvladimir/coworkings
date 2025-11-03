import {Menu} from "@/Scripts/Menu.js";
import axios from "axios";

axios.get(route('lk.admin.is_admin'))

let menu = new Menu()
    .addItem({label: 'Дашборд', route:'lk.admin.dashboard', icon:'pi-chart-line'})
    .addItem({label: 'Партнёры', route: 'lk.admin.partners.index', icon: 'pi-at'})
    // .addItem({label: 'Настройки системы', route: 'lk.admin.settings', icon: 'pi-wrench'})
    // .addItem({label: 'Ресурсы', route: 'lk.admin.resource.index', icon: 'pi-book'})
    // .addItem({label: 'Истории', route: 'lk.admin.story.index', icon: 'pi-mobile'})

// Check admin status and conditionally add menu items
axios.get(route('lk.admin.is_admin'))
    .then(response => {
        if (response.data == 1) {
            menu.addItem({label: 'Настройки системы', route: 'lk.admin.settings', icon: 'pi-wrench'});
            menu.addItem({label: 'Ресурсы', route: 'lk.admin.resource.index', icon: 'pi-book'});
            // menu.addItem({ label: 'Истории', route: 'lk.admin.story.index', icon: 'pi-mobile' });
        }
    })
    .catch(error => {
        console.error('Error checking admin status:', error);
    });
export default menu;
