<?php

namespace App\Services;

class WebhookService
{
    protected $shopifyService;

    protected $topics = [
        'products/create',
        
    ];

    public function __construct(ShopifyService $shopifyService)
    {
        $this->shopifyService = $shopifyService;
    }

    public function registerAll($shop)
    {
        $client = $this->shopifyService->clientFor($shop);
        $existing = $client->Webhook->get();

        foreach ($this->topics as $topic) {
            $url = secure_url("/webhooks/{$this->pathFromTopic($topic)}");

            if (!$this->exists($existing, $topic, $url)) {
                $client->Webhook->post([
                    'topic' => $topic,
                    'address' => $url,
                    'format' => 'json'
                ]);
            }
        }
    }

    protected function exists($existing, $topic, $address)
    {
        foreach ($existing as $hook) {
            if ($hook['topic'] === $topic && $hook['address'] === $address) {
                return true;
            }
        }
        return false;
    }

    protected function pathFromTopic($topic)
    {
        return str_replace('/', '/', $topic);
    }
}
