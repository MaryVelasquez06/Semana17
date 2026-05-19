import { createApp } from 'vue'
import BookList from './components/BookList.vue'
import BookForm from './components/BookForm.vue'

const app = createApp({})
app.component('BookList', BookList)
app.component('BookForm', BookForm)
app.mount('#app')
