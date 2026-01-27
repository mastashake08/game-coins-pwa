<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight, Code2, DollarSign, Gamepad2, KeyIcon, ShieldCheck, Zap } from 'lucide-vue-next';
import { onMounted } from 'vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { useTokens } from '@/composables/useTokens';
import { dashboard, login, register } from '@/routes';

withDefaults(
    defineProps<{
        canRegister: boolean;
    }>(),
    {
        canRegister: true,
    },
);

const { balance, loading, fetchBalance } = useTokens();

onMounted(() => {
    if ((window as any).auth?.user) {
        fetchBalance();
    }
});
</script>

<template>
    <Head title="Welcome">
        <link rel="preconnect" href="https://rsms.me/" />
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
        <link rel="manifest" href="/manifest.json" />
        <meta name="theme-color" content="#00FF00" />
    </Head>
    <div class="min-h-screen bg-black text-green-400 font-mono">
        <!-- Animated grid background -->
        <div class="fixed inset-0 bg-[linear-gradient(rgba(0,255,0,0.05)_1px,transparent_1px),linear-gradient(90deg,rgba(0,255,0,0.05)_1px,transparent_1px)] bg-[size:50px_50px] [mask-image:radial-gradient(ellipse_80%_80%_at_50%_50%,#000_70%,transparent_100%)]" />
        
        <!-- Navigation -->
        <nav class="relative z-10 border-b border-green-500/20 bg-black/80 backdrop-blur-sm">
            <div class="container mx-auto px-4 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-lg bg-gradient-to-br from-green-500 to-green-700 flex items-center justify-center">
                        <Zap class="h-6 w-6 text-black" />
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-green-400">Payment Handler</h1>
                        <p class="text-xs text-green-600">API Platform</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-4">
                    <div v-if="$page.props.auth.user && balance" class="flex items-center gap-2 px-4 py-2 rounded-lg border border-green-500/30 bg-green-500/5">
                        <DollarSign class="h-4 w-4" />
                        <span class="font-semibold">{{ balance.balance }}</span>
                        <span class="text-xs text-green-600">tokens</span>
                    </div>
                    
                    <Link
                        v-if="$page.props.auth.user"
                        :href="dashboard()"
                    >
                        <Button variant="outline" class="border-green-500 text-green-400 hover:bg-green-500 hover:text-black">
                            Dashboard
                        </Button>
                    </Link>
                    <template v-else>
                        <Link :href="login()">
                            <Button variant="ghost" class="text-green-400 hover:bg-green-500/10">
                                Log in
                            </Button>
                        </Link>
                        <Link v-if="canRegister" :href="register()">
                            <Button class="bg-green-500 text-black hover:bg-green-400">
                                Get Started
                            </Button>
                        </Link>
                    </template>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="relative z-10 container mx-auto px-4 py-20 lg:py-32">
            <div class="max-w-4xl mx-auto text-center space-y-8">
                <div class="inline-block">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-green-500/30 bg-green-500/10 text-sm">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                        </span>
                        <span>Live Payment API Platform</span>
                    </div>
                </div>
                
                <h1 class="text-5xl lg:text-7xl font-bold leading-tight">
                    <span class="text-white">Accept Payments</span><br />
                    <span class="text-green-400 bg-gradient-to-r from-green-400 to-green-600 bg-clip-text text-transparent">Anywhere, Anytime</span>
                </h1>
                
                <p class="text-xl text-gray-400 max-w-2xl mx-auto">
                    A modern payment handler API for games, apps, and services. Powered by Laravel Cashier and Stripe. 
                    Perfect for in-game purchases, micropayments, and developer integrations.
                </p>
                
                <div class="flex items-center justify-center gap-4 flex-wrap">
                    <Link :href="$page.props.auth.user ? dashboard() : register()">
                        <Button size="lg" class="bg-green-500 text-black hover:bg-green-400 text-lg px-8 py-6 gap-2">
                            {{ $page.props.auth.user ? 'Open Dashboard' : 'Start Building' }}
                            <ArrowRight class="h-5 w-5" />
                        </Button>
                    </Link>
                    <Link href="/api-docs">
                        <Button size="lg" variant="outline" class="border-green-500 text-green-400 hover:bg-green-500 hover:text-black text-lg px-8 py-6 gap-2">
                            <Code2 class="h-5 w-5" />
                            View API Docs
                        </Button>
                    </Link>
                </div>
            </div>
        </section>

        <!-- Features Grid -->
        <section class="relative z-10 container mx-auto px-4 py-20">
            <div class="text-center mb-12">
                <h2 class="text-3xl lg:text-4xl font-bold text-white mb-4">Built for Developers & Merchants</h2>
                <p class="text-gray-400 text-lg">Everything you need to handle payments in your applications</p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto">
                <!-- Feature 1 -->
                <Card class="bg-green-500/5 border-green-500/30 hover:border-green-500/50 transition-all hover:bg-green-500/10">
                    <CardHeader>
                        <div class="h-12 w-12 rounded-lg bg-green-500/20 flex items-center justify-center mb-4">
                            <Gamepad2 class="h-6 w-6 text-green-400" />
                        </div>
                        <CardTitle class="text-green-400">In-Game Payments</CardTitle>
                        <CardDescription class="text-gray-400">
                            Accept payments directly in your game. Players can purchase tokens and use them for in-game items, upgrades, and premium features.
                        </CardDescription>
                    </CardHeader>
                </Card>

                <!-- Feature 2 -->
                <Card class="bg-green-500/5 border-green-500/30 hover:border-green-500/50 transition-all hover:bg-green-500/10">
                    <CardHeader>
                        <div class="h-12 w-12 rounded-lg bg-green-500/20 flex items-center justify-center mb-4">
                            <Code2 class="h-6 w-6 text-green-400" />
                        </div>
                        <CardTitle class="text-green-400">RESTful API</CardTitle>
                        <CardDescription class="text-gray-400">
                            Simple REST API with balance management, token purchases, and transaction history. Authenticate with Sanctum tokens or web sessions.
                        </CardDescription>
                    </CardHeader>
                </Card>

                <!-- Feature 3 -->
                <Card class="bg-green-500/5 border-green-500/30 hover:border-green-500/50 transition-all hover:bg-green-500/10">
                    <CardHeader>
                        <div class="h-12 w-12 rounded-lg bg-green-500/20 flex items-center justify-center mb-4">
                            <DollarSign class="h-6 w-6 text-green-400" />
                        </div>
                        <CardTitle class="text-green-400">Token System</CardTitle>
                        <CardDescription class="text-gray-400">
                            1 token = 1 cent = $0.01. Simple pricing model makes it easy to calculate costs and manage user balances with Laravel Cashier.
                        </CardDescription>
                    </CardHeader>
                </Card>

                <!-- Feature 4 -->
                <Card class="bg-green-500/5 border-green-500/30 hover:border-green-500/50 transition-all hover:bg-green-500/10">
                    <CardHeader>
                        <div class="h-12 w-12 rounded-lg bg-green-500/20 flex items-center justify-center mb-4">
                            <ShieldCheck class="h-6 w-6 text-green-400" />
                        </div>
                        <CardTitle class="text-green-400">Secure & Reliable</CardTitle>
                        <CardDescription class="text-gray-400">
                            Built on Laravel with Stripe integration. Two-factor authentication, API tokens, and secure payment processing out of the box.
                        </CardDescription>
                    </CardHeader>
                </Card>

                <!-- Feature 5 -->
                <Card class="bg-green-500/5 border-green-500/30 hover:border-green-500/50 transition-all hover:bg-green-500/10">
                    <CardHeader>
                        <div class="h-12 w-12 rounded-lg bg-green-500/20 flex items-center justify-center mb-4">
                            <KeyIcon class="h-6 w-6 text-green-400" />
                        </div>
                        <CardTitle class="text-green-400">API Token Management</CardTitle>
                        <CardDescription class="text-gray-400">
                            Create and manage multiple API tokens for different applications. Each token can be revoked independently for security.
                        </CardDescription>
                    </CardHeader>
                </Card>

                <!-- Feature 6 -->
                <Card class="bg-green-500/5 border-green-500/30 hover:border-green-500/50 transition-all hover:bg-green-500/10">
                    <CardHeader>
                        <div class="h-12 w-12 rounded-lg bg-green-500/20 flex items-center justify-center mb-4">
                            <Zap class="h-6 w-6 text-green-400" />
                        </div>
                        <CardTitle class="text-green-400">PWA Support</CardTitle>
                        <CardDescription class="text-gray-400">
                            Progressive Web App with offline support and Payment Request API integration for seamless mobile payments.
                        </CardDescription>
                    </CardHeader>
                </Card>
            </div>
        </section>

        <!-- Use Cases -->
        <section class="relative z-10 container mx-auto px-4 py-20">
            <div class="max-w-4xl mx-auto">
                <h2 class="text-3xl lg:text-4xl font-bold text-white mb-12 text-center">How It Works</h2>
                
                <div class="space-y-8">
                    <!-- For Game Developers -->
                    <Card class="bg-green-500/5 border-green-500/30">
                        <CardHeader>
                            <CardTitle class="text-2xl text-green-400 flex items-center gap-3">
                                <Gamepad2 class="h-8 w-8" />
                                For Game Developers
                            </CardTitle>
                        </CardHeader>
                        <CardContent class="space-y-4 text-gray-300">
                            <div class="space-y-2">
                                <p class="font-semibold text-white">1. Register your game/app</p>
                                <p>Create an account and generate API tokens for your application.</p>
                            </div>
                            <div class="space-y-2">
                                <p class="font-semibold text-white">2. Integrate the API</p>
                                <p>Use our RESTful API to check balances, deduct tokens for purchases, and view transaction history. Simple HTTP requests with Bearer token authentication.</p>
                            </div>
                            <div class="space-y-2">
                                <p class="font-semibold text-white">3. Handle payments</p>
                                <p>When players need more tokens, redirect them to our checkout or use the Payment Request API for in-app purchases.</p>
                            </div>
                            <div class="mt-6 p-4 rounded-lg bg-black border border-green-500/20 font-mono text-sm text-green-400">
                                <code>
                                    // Check balance<br/>
                                    GET /api/v1/tokens/balance<br/><br/>
                                    // Deduct tokens<br/>
                                    POST /api/v1/tokens/deduct<br/>
                                    { "amount": 100, "description": "Premium Sword" }
                                </code>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- For Merchants -->
                    <Card class="bg-green-500/5 border-green-500/30">
                        <CardHeader>
                            <CardTitle class="text-2xl text-green-400 flex items-center gap-3">
                                <DollarSign class="h-8 w-8" />
                                For Merchants & Services
                            </CardTitle>
                        </CardHeader>
                        <CardContent class="space-y-4 text-gray-300">
                            <div class="space-y-2">
                                <p class="font-semibold text-white">Accept micropayments</p>
                                <p>Perfect for digital goods, subscriptions, and pay-per-use services. Low friction checkout with token-based payments.</p>
                            </div>
                            <div class="space-y-2">
                                <p class="font-semibold text-white">Stripe integration</p>
                                <p>Powered by Stripe Checkout and Laravel Cashier. Secure payment processing with automatic balance updates via webhooks.</p>
                            </div>
                            <div class="space-y-2">
                                <p class="font-semibold text-white">Transaction tracking</p>
                                <p>Complete transaction history, balance management, and billing portal access for your users.</p>
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="relative z-10 container mx-auto px-4 py-20">
            <Card class="max-w-4xl mx-auto bg-gradient-to-br from-green-500/10 to-green-700/10 border-green-500/50">
                <CardContent class="p-12 text-center space-y-6">
                    <h2 class="text-3xl lg:text-4xl font-bold text-white">Ready to Get Started?</h2>
                    <p class="text-xl text-gray-300">
                        Create an account, generate an API token, and start accepting payments in minutes.
                    </p>
                    <div class="flex items-center justify-center gap-4 flex-wrap pt-4">
                        <Link :href="register()">
                            <Button size="lg" class="bg-green-500 text-black hover:bg-green-400 text-lg px-8 py-6">
                                Create Free Account
                            </Button>
                        </Link>
                        <Link href="/api-docs">
                            <Button size="lg" variant="outline" class="border-green-500 text-green-400 hover:bg-green-500 hover:text-black text-lg px-8 py-6">
                                Read Documentation
                            </Button>
                        </Link>
                    </div>
                </CardContent>
            </Card>
        </section>

        <!-- Footer -->
        <footer class="relative z-10 border-t border-green-500/20 bg-black/80 backdrop-blur-sm mt-20">
            <div class="container mx-auto px-4 py-8">
                <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="h-8 w-8 rounded-lg bg-gradient-to-br from-green-500 to-green-700 flex items-center justify-center">
                            <Zap class="h-5 w-5 text-black" />
                        </div>
                        <span class="text-green-400 font-semibold">Payment Handler API</span>
                    </div>
                    <p class="text-gray-500 text-sm">
                        Powered by Laravel, Vue 3, and Stripe
                    </p>
                </div>
            </div>
        </footer>
    </div>
</template>
