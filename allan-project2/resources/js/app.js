import { createApp } from 'vue'
import App from './App.vue'
import router from './router'
import vuetify from './plugins/vuetify' // 👈 import vuetify

createApp(App)
  .use(router)
  .use(vuetify) // 👈 tell Vue to use Vuetify
  .mount('#app')
