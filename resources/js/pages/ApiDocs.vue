<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Separator } from '@/components/ui/separator';
import type { BreadcrumbItem } from '@/types';

const breadcrumbs: BreadcrumbItem[] = [
    { label: 'Dashboard', href: '/dashboard' },
    { label: 'API Documentation', href: '/api-docs' },
];

const activeSection = ref('overview');

// Safely get the base URL - works in both SSR and client-side
const baseUrl = computed(() => {
    if (typeof window !== 'undefined') {
        return `${window.location.origin}/api/v1`;
    }
    return '/api/v1';
});

const scrollToSection = (sectionId: string) => {
    activeSection.value = sectionId;
    const element = document.getElementById(sectionId);
    if (element) {
        element.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
};

const copyToClipboard = (text: string) => {
    navigator.clipboard.writeText(text);
};
</script>

<template>
    <Head title="API Documentation" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex gap-6 p-6">
            <!-- Sidebar Navigation -->
            <aside class="hidden lg:block w-64 shrink-0">
                <div class="sticky top-6 space-y-2">
                    <h3 class="font-semibold mb-4">Contents</h3>
                    <nav class="space-y-1">
                        <button
                            @click="scrollToSection('overview')"
                            :class="[
                                'w-full text-left px-3 py-2 rounded-md text-sm transition-colors',
                                activeSection === 'overview' 
                                    ? 'bg-primary text-primary-foreground' 
                                    : 'hover:bg-muted'
                            ]"
                        >
                            Overview
                        </button>
                        <button
                            @click="scrollToSection('authentication')"
                            :class="[
                                'w-full text-left px-3 py-2 rounded-md text-sm transition-colors',
                                activeSection === 'authentication' 
                                    ? 'bg-primary text-primary-foreground' 
                                    : 'hover:bg-muted'
                            ]"
                        >
                            Authentication
                        </button>
                        <button
                            @click="scrollToSection('endpoints')"
                            :class="[
                                'w-full text-left px-3 py-2 rounded-md text-sm transition-colors',
                                activeSection === 'endpoints' 
                                    ? 'bg-primary text-primary-foreground' 
                                    : 'hover:bg-muted'
                            ]"
                        >
                            API Endpoints
                        </button>
                        <button
                            @click="scrollToSection('errors')"
                            :class="[
                                'w-full text-left px-3 py-2 rounded-md text-sm transition-colors',
                                activeSection === 'errors' 
                                    ? 'bg-primary text-primary-foreground' 
                                    : 'hover:bg-muted'
                            ]"
                        >
                            Error Codes
                        </button>
                        <button
                            @click="scrollToSection('payment-handler')"
                            :class="[
                                'w-full text-left px-3 py-2 rounded-md text-sm transition-colors',
                                activeSection === 'payment-handler' 
                                    ? 'bg-primary text-primary-foreground' 
                                    : 'hover:bg-muted'
                            ]"
                        >
                            Payment Handler
                        </button>
                    </nav>
                </div>
            </aside>

            <!-- Main Content -->
            <div class="flex-1 space-y-8 max-w-4xl">
                <!-- Overview -->
                <section id="overview">
                    <Card>
                        <CardHeader>
                            <CardTitle class="text-3xl">API Documentation</CardTitle>
                            <CardDescription>
                                Complete reference for the Payment Handler API
                            </CardDescription>
                        </CardHeader>{{ baseUrl }}
                        <CardContent class="space-y-4">
                            <p class="text-muted-foreground">
                                The Payment Handler API provides a simple and secure way to manage token balances.
                                This API uses a token-based system where <strong>1 token = 1 cent = $0.01</strong>.
                            </p>
                            <div class="rounded-lg bg-muted p-4">
                                <p class="font-mono text-sm">
                                    Base URL: <span class="text-primary">/api/v1</span>
                                </p>
                            </div>
                            <div class="space-y-2">
                                <h4 class="font-semibold">Key Features</h4>
                                <ul class="list-disc list-inside space-y-1 text-muted-foreground">
                                    <li>RESTful API design</li>
                                    <li>Laravel Sanctum authentication</li>
                                    <li>Real-time balance management via Laravel Cashier</li>
                                    <li>Comprehensive transaction history</li>
                                    <li>Payment Request API integration</li>
                                </ul>
                            </div>
                        </CardContent>
                    </Card>
                </section>

                <!-- Authentication -->
                <section id="authentication">
                    <Card>
                        <CardHeader>
                            <CardTitle>Authentication</CardTitle>
                            <CardDescription>How to authenticate API requests</CardDescription>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <p class="text-muted-foreground">
                                All API endpoints require authentication using Laravel Sanctum.
                                Include your authentication token in the request headers.
                            </p>
                            <div class="space-y-2">
                                <h4 class="font-semibold">Header Format</h4>
                                <pre class="rounded-lg bg-muted p-4 overflow-x-auto"><code>Authorization: Bearer YOUR_API_TOKEN
Accept: application/json
Content-Type: application/json</code></pre>
                            </div>
                            <div class="space-y-2">
                                <h4 class="font-semibold">Get API Token</h4>
                                <p class="text-sm text-muted-foreground">
                                    Generate an API token from your account settings or use cookie-based authentication
                                    for same-origin requests.
                                </p>
                            </div>
                        </CardContent>
                    </Card>
                </section>

                <!-- API Endpoints -->
                <section id="endpoints">
                    <Card>
                        <CardHeader>
                            <CardTitle>API Endpoints</CardTitle>
                            <CardDescription>Available API operations</CardDescription>
                        </CardHeader>
                        <CardContent class="space-y-6">
                            <!-- Get Balance -->
                            <div class="space-y-3">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-1 rounded bg-green-100 text-green-800 text-xs font-mono dark:bg-green-900/20 dark:text-green-400">
                                        GET
                                    </span>
                                    <code class="text-sm">/tokens/balance</code>
                                </div>
                                <p class="text-sm text-muted-foreground">Get the authenticated user's current token balance.</p>
                                <div class="space-y-2">
                                    <h5 class="text-sm font-semibold">Response</h5>
                                    <pre class="rounded-lg bg-muted p-4 overflow-x-auto text-xs"><code>{
  "data": {
    "balance": 1000,
    "balance_in_cents": 1000,
    "balance_in_dollars": "10.00"
  }
}</code></pre>
                                </div>
                            </div>

                            <Separator />

                            <!-- Add Tokens -->
                            <div class="space-y-3">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-1 rounded bg-blue-100 text-blue-800 text-xs font-mono dark:bg-blue-900/20 dark:text-blue-400">
                                        POST
                                    </span>
                                    <code class="text-sm">/tokens/add</code>
                                </div>
                                <p class="text-sm text-muted-foreground">Credit tokens to the user's balance.</p>
                                <div class="space-y-2">
                                    <h5 class="text-sm font-semibold">Request Body</h5>
                                    <pre class="rounded-lg bg-muted p-4 overflow-x-auto text-xs"><code>{
  "amount": 500,
  "description": "Token purchase" // optional
}</code></pre>
                                </div>
                                <div class="space-y-2">
                                    <h5 class="text-sm font-semibold">Response</h5>
                                    <pre class="rounded-lg bg-muted p-4 overflow-x-auto text-xs"><code>{
  "data": {
    "balance": 1500,
    "balance_in_cents": 1500,
    "balance_in_dollars": "15.00",
    "added": 500
  },
  "message": "Tokens added successfully"
}</code></pre>
                                </div>
                            </div>

                            <Separator />

                            <!-- Deduct Tokens -->
                            <div class="space-y-3">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-1 rounded bg-blue-100 text-blue-800 text-xs font-mono dark:bg-blue-900/20 dark:text-blue-400">
                                        POST
                                    </span>
                                    <code class="text-sm">/tokens/deduct</code>
                                </div>
                                <p class="text-sm text-muted-foreground">Debit tokens from the user's balance. Optionally transfer tokens to a merchant.</p>
                                <div class="space-y-2">
                                    <h5 class="text-sm font-semibold">Request Body</h5>
                                    <pre class="rounded-lg bg-muted p-4 overflow-x-auto text-xs"><code>{
  "amount": 300,
  "description": "Payment for service", // optional
  "merchant_id": "cus_abc123" // optional - Stripe customer ID of merchant
}</code></pre>
                                </div>
                                <div class="space-y-2">
                                    <h5 class="text-sm font-semibold">Response (without merchant)</h5>
                                    <pre class="rounded-lg bg-muted p-4 overflow-x-auto text-xs"><code>{
  "data": {
    "balance": 1200,
    "balance_in_cents": 1200,
    "balance_in_dollars": "12.00",
    "deducted": 300
  },
  "message": "Tokens deducted successfully"
}</code></pre>
                                </div>
                                <div class="space-y-2">
                                    <h5 class="text-sm font-semibold">Response (with merchant transfer)</h5>
                                    <pre class="rounded-lg bg-muted p-4 overflow-x-auto text-xs"><code>{
  "data": {
    "balance": 1200,
    "balance_in_cents": 1200,
    "balance_in_dollars": "12.00",
    "deducted": 300,
    "merchant_credited": 300
  },
  "message": "Tokens deducted and transferred to merchant successfully"
}</code></pre>
                                </div>
                                <div class="mt-4 p-3 rounded-lg bg-blue-50 dark:bg-blue-950/30 border border-blue-200 dark:border-blue-800">
                                    <p class="text-sm font-semibold text-blue-900 dark:text-blue-100 mb-1">Merchant Transfers</p>
                                    <ul class="text-xs text-blue-800 dark:text-blue-200 space-y-1 list-disc list-inside">
                                        <li>The <code>merchant_id</code> must be a valid Stripe customer ID</li>
                                        <li>You cannot transfer tokens to yourself</li>
                                        <li>Tokens are atomically deducted from your balance and credited to the merchant</li>
                                        <li>Transaction descriptions show both sides of the transfer</li>
                                    </ul>
                                </div>
                            </div>

                            <Separator />

                            <!-- Get Transactions -->
                            <div class="space-y-3">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-1 rounded bg-green-100 text-green-800 text-xs font-mono dark:bg-green-900/20 dark:text-green-400">
                                        GET
                                    </span>
                                    <code class="text-sm">/tokens/transactions</code>
                                </div>
                                <p class="text-sm text-muted-foreground">Retrieve transaction history for the authenticated user.</p>
                                <div class="space-y-2">
                                    <h5 class="text-sm font-semibold">Response</h5>
                                    <pre class="rounded-lg bg-muted p-4 overflow-x-auto text-xs"><code>{
  "data": [
    {
      "id": "txn_abc123",
      "type": "payment",
      "amount": 500,
      "balance_after": 1500,
      "description": "Token credit",
      "created_at": 1706371200
    },
    {
      "id": "txn_def456",
      "type": "payment_refund",
      "amount": 300,
      "balance_after": 1200,
      "description": "Token debit",
      "created_at": 1706371100
    }
  ]
}</code></pre>
                                </div>
                            </div>

                            <Separator />

                            <!-- Payout -->
                            <div class="space-y-3">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-1 rounded bg-blue-100 text-blue-800 text-xs font-mono dark:bg-blue-900/20 dark:text-blue-400">
                                        POST
                                    </span>
                                    <code class="text-sm">/tokens/payout</code>
                                </div>
                                <p class="text-sm text-muted-foreground">Request a payout of your token balance. You receive 80% via Stripe, platform keeps 20%.</p>
                                <div class="space-y-2">
                                    <h5 class="text-sm font-semibold">Requirements</h5>
                                    <ul class="text-sm text-muted-foreground list-disc list-inside space-y-1">
                                        <li>Minimum balance of 1000 tokens required</li>
                                        <li>Must have a Stripe customer account</li>
                                        <li>Balance is cleared after payout</li>
                                    </ul>
                                </div>
                                <div class="space-y-2">
                                    <h5 class="text-sm font-semibold">Response</h5>
                                    <pre class="rounded-lg bg-muted p-4 overflow-x-auto text-xs"><code>{
  "data": {
    "payout_amount": 800,
    "payout_in_cents": 800,
    "payout_in_dollars": "8.00",
    "platform_fee": 200,
    "platform_fee_in_dollars": "2.00",
    "original_balance": 1000,
    "payout_id": "po_abc123",
    "status": "pending"
  },
  "message": "Payout processed successfully"
}</code></pre>
                                </div>
                                <div class="mt-4 p-3 rounded-lg bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800">
                                    <p class="text-sm font-semibold text-amber-900 dark:text-amber-100 mb-1">Payout Details</p>
                                    <ul class="text-xs text-amber-800 dark:text-amber-200 space-y-1 list-disc list-inside">
                                        <li>Payouts are processed through Stripe's Global Payout API</li>
                                        <li>You receive 80% of your balance, platform fee is 20%</li>
                                        <li>Payout status may be: pending, paid, failed, or canceled</li>
                                        <li>Your token balance is cleared immediately upon successful request</li>
                                    </ul>
                                </div>
                            </div>
                        </CardContent>
                    </Card>
                </section>

                <!-- Error Codes -->
                <section id="errors">
                    <Card>
                        <CardHeader>
                            <CardTitle>Error Codes</CardTitle>
                            <CardDescription>Common error responses</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div class="space-y-4">
                                <div class="space-y-2">
                                    <div class="flex items-center gap-2">
                                        <code class="text-sm font-mono">401</code>
                                        <span class="text-sm font-semibold">Unauthorized</span>
                                    </div>
                                    <p class="text-sm text-muted-foreground">
                                        Authentication credentials are missing or invalid.
                                    </p>
                                </div>

                                <Separator />

                                <div class="space-y-2">
                                    <div class="flex items-center gap-2">
                                        <code class="text-sm font-mono">422</code>
                                        <span class="text-sm font-semibold">Unprocessable Entity</span>
                                    </div>
                                    <p class="text-sm text-muted-foreground">
                                        Validation error or insufficient balance. Check the error message for details.
                                    </p>
                                    <pre class="rounded-lg bg-muted p-4 overflow-x-auto text-xs"><code>{
  "message": "Insufficient token balance",
  "errors": {
    "amount": ["The amount exceeds available balance"]
  }
}</code></pre>
                                </div>

                                <Separator />

                                <div class="space-y-2">
                                    <div class="flex items-center gap-2">
                                        <code class="text-sm font-mono">500</code>
                                        <span class="text-sm font-semibold">Internal Server Error</span>
                                    </div>
                                    <p class="text-sm text-muted-foreground">
                                        An unexpected error occurred. Contact support if the issue persists.
                                    </p>
                                </div>
                            </div>
                        </CardContent>
                    </Card>
                </section>

                <!-- Payment Handler Integration -->
                <section id="payment-handler">
                    <Card>
                        <CardHeader>
                            <CardTitle>Payment Handler Integration</CardTitle>
                            <CardDescription>Use this app as a payment method</CardDescription>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <p class="text-muted-foreground">
                                This application implements the Payment Request API, allowing other apps to use it as a payment method.
                            </p>
                            <div class="space-y-2">
                                <h4 class="font-semibold">Payment Flow</h4>
                                <ol class="list-decimal list-inside space-y-2 text-sm text-muted-foreground">
                                    <li>External app requests payment via Payment Request API</li>
                                    <li>User is redirected to authentication (if not logged in)</li>
                                    <li>System checks if user has sufficient token balance</li>
                                    <li>If insufficient, user is prompted to add more tokens</li>
                                    <li>Upon sufficient balance, user confirms payment</li>
                                    <li>Tokens are deducted and payment is completed</li>
                                    <li>Success response is sent back to the requesting app</li>
                                </ol>
                            </div>
                            <div class="space-y-2">
                                <h4 class="font-semibold">Example Integration</h4>
                                <pre class="rounded-lg bg-muted p-4 overflow-x-auto text-xs"><code>// Register payment handler
if ('serviceWorker' in navigator) {
  navigator.serviceWorker.register('/service-worker.js');
}

// Request payment
const request = new PaymentRequest([{
  supportedMethods: '',
  data: {}
}], {
  total: {
    label: 'Total',
    amount: { currency: 'USD', value: '5.00' }
  }
});

const response = await request.show();
await response.complete('success');</code></pre>
                            </div>
                        </CardContent>
                    </Card>
                </section>

                <!-- Quick Links -->
                <Card>
                    <CardHeader>
                        <CardTitle>Quick Links</CardTitle>
                    </CardHeader>
                    <CardContent class="flex gap-3">
                        <Link href="/tokens">
                            <Button variant="outline" size="sm">Try API</Button>
                        </Link>
                        <Link href="/dashboard">
                            <Button variant="outline" size="sm">Dashboard</Button>
                        </Link>
                        <Link href="/settings/profile">
                            <Button variant="outline" size="sm">Settings</Button>
                        </Link>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
