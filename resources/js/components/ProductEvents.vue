<script setup>
import { ref, onMounted } from 'vue'

const toast = ref(null)

onMounted(() => {
    Echo.channel('products')
        .listen('.product.created', (e) => {
            console.log("Product created event received!", e)

            // Show toast
            toast.value = `New Product Created: ${e.product.title ?? 'Unknown product'}`

            // Auto-hide after 3 seconds
            setTimeout(() => toast.value = null, 3000)
        })
})
</script>

<template>
    <!-- Toast Notification -->
    <div 
        v-if="toast" 
        class="fixed top-4 right-4 bg-green-600 text-white px-4 py-2 rounded shadow-lg animate-bounce"
    >
        {{ toast }}
    </div>

    <h2 class="text-xl font-bold">Listening for Shopify Events...</h2>
</template>
