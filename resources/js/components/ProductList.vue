<template>
  <div class="product-container">

 
    <div v-if="products.length === 0" class="empty-text">
      No products received yet...
    </div>

    <div
      v-for="(product, index) in products"
      :key="index"
      class="product-card"
    >
      <h3>🛍️ Product Received</h3>

      <div class="row"><strong>Title:</strong> {{ product.title }}</div>
      <div class="row"><strong>Product ID:</strong> {{ product.id }}</div>
      <div class="row"><strong>Vendor:</strong> {{ product.vendor }}</div>
      <div class="row"><strong>Status:</strong> {{ product.status }}</div>

      <div class="row"><strong>Created At:</strong> {{ product.created_at }}</div>

      <div class="variant-box" v-if="product.variants?.length">
        <h4>Variants:</h4>

        <div
          v-for="(variant, vIndex) in product.variants"
          :key="vIndex"
          class="variant-item"
        >
          <div><strong>Variant ID:</strong> {{ variant.id }}</div>
          <div><strong>Price:</strong> ₹{{ variant.price }}</div>
          <div><strong>Inventory Policy:</strong> {{ variant.inventory_policy }}</div>
        </div>
      </div>

      <details class="debug-json">
        <summary>Show Full JSON</summary>
        <pre>{{ JSON.stringify(product, null, 2) }}</pre>
      </details>

    </div>

  </div>
</template>

<script>
export default {
  name: "ProductEventListener",

  data() {
    return {
      products: [],   // store parsed product objects
    };
  },

  mounted() {
    console.log("Listener mounted. shopId:", window.shopId);

    const channelName = `shop.${window.shopId}`;
    console.log("Subscribing to:", channelName);

    window.Echo.private(channelName)
      .listen('.product.created', (event) => {
        console.log("🔥 EVENT RECEIVED:", event);

        // event.product contains FULL webhook product JSON
        const product = event.product;

        this.products.unshift(product); // prepend newest product
      });

    console.log("Listener attached.");
  }
}
</script>

<style scoped>
.product-container {
  margin-top: 30px;
  font-family: Arial, sans-serif;
}

.product-card {
  background: #ffffff;
  padding: 18px;
  margin-bottom: 20px;
  border-radius: 10px;
  border: 1px solid #dcdcdc;
  box-shadow: 0 3px 8px rgba(0,0,0,0.05);
}

.product-card h3 {
  margin-bottom: 12px;
  color: #333;
}

.row {
  margin-bottom: 6px;
  font-size: 15px;
}

.variant-box {
  background: #f9f9f9;
  padding: 10px;
  margin-top: 10px;
  border-radius: 6px;
}

.variant-item {
  padding: 8px 0;
  border-bottom: 1px solid #ddd;
}

.variant-item:last-child {
  border-bottom: none;
}

.empty-text {
  margin-top: 20px;
  color: #666;
  font-style: italic;
}

.debug-json {
  margin-top: 10px;
  font-size: 13px;
}
</style>
