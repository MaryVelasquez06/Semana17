<template>
  <div class="book-card">
    <img :src="book.cover_url" alt="Portada" class="cover" />
    <div class="meta">
      <h3>{{ book.title }}</h3>
      <p class="author">{{ book.author }}</p>
      <p class="category"><small>{{ book.category?.name }}</small></p>
    </div>
  </div>
</template>

<script>
export default {
  name: 'BookCard',
  props: {
    book: { type: Object, required: true }
  }
}
</script>

<style scoped>
.book-card{border:1px solid #eee;padding:8px;border-radius:6px;background:#fff}
.book-card .cover{width:100%;height:200px;object-fit:cover;border-radius:4px}
.meta{padding-top:8px}
.meta h3{font-size:1rem;margin:0}
.author{color:#555;margin:4px 0}
</style>
