import { createApp } from 'vue'
import './style.css'
import App from './App.vue'
import 'antdv-next/dist/reset.css'
import Antd from 'antdv-next'


const app = createApp(App)

app.use(Antd)
app.mount('#app')
