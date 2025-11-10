<template>
  <div>
    <div v-for="p in products.data" :key="p.id" class="card mb-2">
      <div class="card-body">
        <h5>{{ p.name }}</h5>
        <p>{{ p.description }}</p>
        <p>₹{{ p.price }}</p>
      </div>
    </div>

    <button v-if="products.prev_page_url" @click="fetch(products.prev_page_url)">Prev</button>
    <button v-if="products.next_page_url" @click="fetch(products.next_page_url)">Next</button>
  </div>
</template>

<script>
import axios from 'axios';
export default {
  data(){ return { products: { data: [] } } },
  mounted(){ this.fetch('/api/products') },
  methods:{
    async fetch(url){
      const res = await axios.get(url);
      this.products = res.data;
    }
  }
}
</script>
