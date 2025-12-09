<template>
  <div>
    <h2>Debug Product Listener</h2>

    <div v-if="messages.length === 0">
      No messages received yet...
    </div>

    <div v-for="(msg, index) in messages" :key="index" class="pa-3 ma-2" style="border:1px solid #ccc;">
      <strong>Message {{ index + 1 }}</strong>
      <pre>{{ msg }}</pre>
    </div>
  </div>
</template>

<script>
export default {
  name: "ProductListDebug",

  data() {
    return {
      messages: [],
      echoAttached: false,
    }
  },

 mounted() {
    console.log("Debug component mounted. shopId:", window.shopId);

    const channelName = `shop.${window.shopId}`;
    console.log("Subscribing to channel:", channelName);

    let channel = window.Echo.private(channelName);

    console.log("Channel object: ", channel);

    channel.listen('.product.created', (event) => {
        console.log("🔥 EVENT RECEIVED:", event);
        this.messages.push(JSON.stringify(event, null, 2));
    });

    console.log("Listener attached for '.product.created'");
}

}
</script>
