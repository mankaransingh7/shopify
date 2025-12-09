<!DOCTYPE html>
<html lang="en">
<head>
    <title>Shop Dashboard</title>
    @vite(['resources/js/app.js']),''
</head>
<body>
    <script>
        window.shop = {
            id: "{{ auth()->user()->shop_id }}",
            name: "{{ auth()->user()->shop?->name ?? auth()->user()->name }}",
            email: "{{ auth()->user()->shop?->email }}",
            domain: "{{ auth()->user()->shop?->domain }}",
            country: "{{ auth()->user()->shop?->country }}",
            plan: "{{ auth()->user()->shop?->plan }}",
        };
         window.shopId = window.shop.id;
    </script>

    <div id="app"></div>
</body>
</html>
