import { createApp } from 'vue'
import { createPinia } from 'pinia'
import App from './DashboardApp.vue'

import './bootstrap'
import 'vuetify/styles'
import { createVuetify } from 'vuetify'

const app = createApp(App)

app.use(createPinia())
app.use(createVuetify())

app.mount('#app')
