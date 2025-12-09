import { createApp } from 'vue'
import { createPinia } from 'pinia'
import App from './DashboardApp.vue'

import 'vuetify/styles'
import { createVuetify } from 'vuetify'
import * as components from 'vuetify/components'
import * as directives from 'vuetify/directives'

import './bootstrap'

const vuetify = createVuetify({
    components,
    directives,
})

const app = createApp(App)

app.use(createPinia())
app.use(vuetify)

app.mount('#app')
