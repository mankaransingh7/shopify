<template>
  <v-app>
    <v-main>
      <v-container class="mt-10" max-width="600px">
        
        <!-- Shop Details Card -->
        <v-card elevation="4" class="pa-6 mb-10">
          <h2 class="mb-4">Shop Dashboard</h2>

          <v-row>
            <v-col cols="12">
              <v-alert type="success" variant="tonal">
                App installed successfully for <strong>{{ shop.name }}</strong>
              </v-alert>
            </v-col>

            <v-col cols="12">
              <v-list density="comfortable">

                <v-list-item>
                  <v-list-item-title>
                    <strong>Shop Name:</strong> {{ shop.name }}
                  </v-list-item-title>
                </v-list-item>

                <v-list-item>
                  <v-list-item-title>
                    <strong>Email:</strong> {{ shop.email }}
                  </v-list-item-title>
                </v-list-item>

                <v-list-item>
                  <v-list-item-title>
                    <strong>Domain:</strong> {{ shop.domain }}
                  </v-list-item-title>
                </v-list-item>

                <v-list-item>
                  <v-list-item-title>
                    <strong>Country:</strong> {{ shop.country }}
                  </v-list-item-title>
                </v-list-item>

                <v-list-item>
                  <v-list-item-title>
                    <strong>Plan:</strong> {{ shop.plan }}
                  </v-list-item-title>
                </v-list-item>

              </v-list>
            </v-col>
          </v-row>
        </v-card>

        <!-- ⭐ ProductList Component -->
        <ProductList />

      </v-container>
    </v-main>
  </v-app>
</template>

<script>
import ProductList from './components/ProductList.vue'

export default {
  name: "DashboardApp",

  components: {
    ProductList
  },

  data() {
    return {
      shop: window.shop,
      shopId:window.shopId  // provided from Blade
    }
  }
}
</script>

<style>
body {
  background: #f7f7f7;
}
</style>
