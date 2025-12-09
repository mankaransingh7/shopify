<script setup>
import { ref, onMounted } from 'vue'

const productCount = ref(0)

onMounted(async () => {
    const res = await fetch('/api/products/count')
    const data = await res.json()

    productCount.value = data.count

    Echo.channel('products')
        .listen('.product.created', (e) => {
            console.log("NEW PRODUCT IN SHOPIFY:", e)
            productCount.value++
        })
})
</script>

<template>
    <div class="p-4 bg-blue-100 text-blue-900 rounded shadow">
        <h2 class="text-xl font-bold">Products Created:</h2>
        <p class="text-3xl">{{ productCount }}</p>
    </div>
</template>
