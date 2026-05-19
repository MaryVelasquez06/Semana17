<template>
  <div class="book-grid">
    <BookCard v-for="b in books" :key="b.id" :book="b" />
  </div>
</template>

<script>
import BookCard from './BookCard.vue'
export default {
  name: 'BookList',
  components: { BookCard },
  props: { books: { type: Array, required: true } }
}
</script>

<style scoped>
.book-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px}
</style>
