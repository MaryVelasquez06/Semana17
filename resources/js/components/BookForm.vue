<template>
  <form :action="action" method="post" enctype="multipart/form-data">
    <input type="hidden" name="_token" :value="csrf" />
    <div>
      <label>Título</label>
      <input name="title" required />
    </div>
    <div>
      <label>Autor</label>
      <input name="author" required />
    </div>
    <div>
      <label>Categoría</label>
      <select name="category_id" required>
        <option v-for="c in categories" :value="c.id" :key="c.id">{{ c.name }}</option>
      </select>
    </div>
    <div>
      <label>Portada</label>
      <input type="file" name="cover" accept="image/*" />
    </div>
    <div>
      <button type="submit">Guardar</button>
    </div>
  </form>
</template>

<script>
export default {
  name: 'BookForm',
  props: {
    action: { type: String, required: true },
    categories: { type: Array, required: true },
    csrf: { type: String, required: true }
  }
}
</script>

<style scoped>
form div{margin-bottom:8px}
label{display:block;font-weight:600;margin-bottom:4px}
input,select,button{width:100%;padding:8px}
</style>
