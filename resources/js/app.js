import './bootstrap';
import { createApp, h } from 'vue'
import '../css/app.css'
import { createInertiaApp } from '@inertiajs/vue3'
import '../css/Students/studenthome.css';



import Layout from './Pages/Layout.vue'

createInertiaApp({
  resolve: name => {
    const pages = import.meta.glob('./Pages/**/*.vue', { eager: true })
     console.log('Pages available:', Object.keys(pages))
    let page =  pages[`./Pages/${name}.vue`]
    page.default.layout = page.default.layout || Layout
    return page
  },

  setup({ el, App, props, plugin }) {
    createApp({ render: () => h(App, props) })
      .use(plugin)
      .mount(el)
  },
})