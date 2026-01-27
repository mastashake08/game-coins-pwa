<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed, onMounted } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardFooter, CardHeader, CardTitle } from '@/components/ui/card';
import { Separator } from '@/components/ui/separator';
import { useTokens } from '@/composables/useTokens';
import { dashboard } from '@/routes';
import type { BreadcrumbItem } from '@/types';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
];

const { balance, transactions, loading, fetchBalance, fetchTransactions } = useTokens();

onMounted(async () => {
    await fetchBalance();
    await fetchTransactions();
});

const formatDate = (timestamp: number) => {
    return new Date(timestamp * 1000).toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const recentTransactions = computed(() => transactions.value.slice(0, 5));
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 p-6">
            <!-- Stats Overview -->
            <div class="grid gap-4 md:grid-cols-3">
                <!-- Token Balance Card -->
                <Card>
                    <CardHeader>
                        <CardDescription>Token Balance</CardDescription>
                        <CardTitle class="text-3xl">
                            {{ loading ? '...' : balance?.balance || 0 }}
                        </CardTitle>
                    </CardHeader>
                    <CardContent>
                        <p class="text-sm text-muted-foreground">
                            ${{ balance?.balance_in_dollars || '0.00' }}
                        </p>
                    </CardContent>
                    <CardFooter class="flex gap-2">
                        <Link href="/tokens" class="flex-1">
                            <Button class="w-full" size="sm">Manage</Button>
                        </Link>
                        <form method="GET" action="/billing" class="flex-1">
                            <Button type="submit" variant="outline" class="w-full" size="sm">Billing</Button>
                        </form>
                    </CardFooter>
                </Card>

                <!-- Total Transactions Card -->
                <Card>
                    <CardHeader>
                        <CardDescription>Total Transactions</CardDescription>
                        <CardTitle class="text-3xl">
                            {{ loading ? '...' : transactions.length }}
                        </CardTitle>
                    </CardHeader>
                    <CardContent>
                        <p class="text-sm text-muted-foreground">
                            All time activity
                        </p>
                    </CardContent>
                </Card>

                <!-- Quick Actions Card -->
                <Card>
                    <CardHeader>
                        <CardTitle class="text-lg">Quick Actions</CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-2">
                        <Link href="/tokens">
                            <Button variant="outline" class="w-full justify-start" size="sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z" />
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd" />
                                </svg>
                                Add Tokens
                            </Button>
                        </Link>
                        <form method="GET" action="/billing" class="w-full">
                            <Button type="submit" variant="outline" class="w-full justify-start" size="sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z" />
                                    <path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd" />
                                </svg>
                                Billing Portal
                            </Button>
                        </form>
                        <Link href="/settings/profile">
                            <Button variant="outline" class="w-full justify-start" size="sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd" />
                                </svg>
                                Settings
                            </Button>
                        </Link>
                    </CardContent>
                </Card>
            </div>

            <!-- Recent Transactions -->
            <Card>
                <CardHeader>
                    <div class="flex items-center justify-between">
                        <div>
                            <CardTitle>Recent Transactions</CardTitle>
                            <CardDescription>Your latest token activity</CardDescription>
                        </div>
                        <Link href="/tokens">
                            <Button variant="ghost" size="sm">View All</Button>
                        </Link>
                    </div>
                </CardHeader>
                <CardContent>
                    <div v-if="loading && transactions.length === 0" class="text-center py-8">
                        <p class="text-muted-foreground">Loading transactions...</p>
                    </div>
                    <div v-else-if="transactions.length === 0" class="text-center py-8">
                        <p class="text-muted-foreground">No transactions yet</p>
                        <Link href="/tokens">
                            <Button class="mt-4" size="sm">Add Your First Tokens</Button>
                        </Link>
                    </div>
                    <div v-else class="space-y-4">
                        <div
                            v-for="(transaction, index) in recentTransactions"
                            :key="transaction.id"
                        >
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div
                                        :class="[
                                            'flex h-10 w-10 items-center justify-center rounded-full',
                                            transaction.type === 'payment' 
                                                ? 'bg-green-100 dark:bg-green-900/20' 
                                                : 'bg-red-100 dark:bg-red-900/20'
                                        ]"
                                    >
                                        <svg
                                            v-if="transaction.type === 'payment'"
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="h-5 w-5 text-green-600 dark:text-green-400"
                                            viewBox="0 0 20 20"
                                            fill="currentColor"
                                        >
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3.586L7.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 10.586V7z" clip-rule="evenodd" />
                                        </svg>
                                        <svg
                                            v-else
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="h-5 w-5 text-red-600 dark:text-red-400"
                                            viewBox="0 0 20 20"
                                            fill="currentColor"
                                        >
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3.586L7.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 10.586V7z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-medium">{{ transaction.description }}</p>
                                        <p class="text-sm text-muted-foreground">
                                            {{ formatDate(transaction.created_at) }}
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p
                                        :class="[
                                            'font-semibold',
                                            transaction.type === 'payment' 
                                                ? 'text-green-600 dark:text-green-400' 
                                                : 'text-red-600 dark:text-red-400'
                                        ]"
                                    >
                                        {{ transaction.type === 'payment' ? '+' : '-' }}{{ transaction.amount }}
                                    </p>
                                    <p class="text-sm text-muted-foreground">
                                        Balance: {{ transaction.balance_after }}
                                    </p>
                                </div>
                            </div>
                            <Separator v-if="index < recentTransactions.length - 1" class="my-4" />
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
