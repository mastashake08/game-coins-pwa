<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';
import AlertError from '@/components/AlertError.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Separator } from '@/components/ui/separator';
import { useTokens } from '@/composables/useTokens';
import type { BreadcrumbItem } from '@/types';

const breadcrumbs: BreadcrumbItem[] = [
    { label: 'Dashboard', href: '/dashboard' },
    { label: 'Tokens', href: '/tokens' },
];

const { balance, transactions, loading, error, fetchBalance, addTokens, deductTokens, fetchTransactions } = useTokens();

const addAmount = ref<number>(100);
const deductAmount = ref<number>(50);
const successMessage = ref<string | null>(null);

onMounted(async () => {
    await fetchBalance();
    await fetchTransactions();
});

const handleAddTokens = async () => {
    try {
        successMessage.value = null;
        const result = await addTokens(addAmount.value, 'Manual token addition');
        successMessage.value = `Successfully added ${result.data.added} tokens!`;
        await fetchTransactions();
    } catch (e) {
        // Error handled by composable
    }
};

const handleDeductTokens = async () => {
    try {
        successMessage.value = null;
        const result = await deductTokens(deductAmount.value, 'Manual token deduction');
        successMessage.value = `Successfully deducted ${result.data.deducted} tokens!`;
        await fetchTransactions();
    } catch (e) {
        // Error handled by composable
    }
};

const formatDate = (timestamp: number) => {
    return new Date(timestamp * 1000).toLocaleString();
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <Head title="Tokens" />

        <div class="space-y-6">
            <div>
                <h2 class="text-3xl font-bold tracking-tight">Token Management</h2>
                <p class="text-muted-foreground">
                    Manage your token balance (1 token = 1 cent = $0.01)
                </p>
            </div>

            <AlertError v-if="error" :errors="[error]" />
            <div v-if="successMessage" class="rounded-lg bg-green-50 p-4 dark:bg-green-900/20">
                <p class="text-sm text-green-800 dark:text-green-200">{{ successMessage }}</p>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>Current Balance</CardTitle>
                    <CardDescription>Your available token balance</CardDescription>
                </CardHeader>
                <CardContent>
                    <div v-if="loading && !balance" class="text-center py-8">
                        <p class="text-muted-foreground">Loading balance...</p>
                    </div>
                    <div v-else-if="balance" class="text-center">
                        <div class="text-5xl font-bold text-primary mb-2">
                            {{ balance.balance }}
                        </div>
                        <div class="text-lg text-muted-foreground">
                            tokens = ${{ balance.balance_in_dollars }}
                        </div>
                    </div>
                </CardContent>
            </Card>

            <div class="grid gap-6 md:grid-cols-2">
                <Card>
                    <CardHeader>
                        <CardTitle>Add Tokens</CardTitle>
                        <CardDescription>Credit tokens to your balance</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label for="add-amount">Amount (tokens)</Label>
                            <Input
                                id="add-amount"
                                v-model.number="addAmount"
                                type="number"
                                min="1"
                                placeholder="Enter amount"
                            />
                            <p class="text-sm text-muted-foreground">
                                = ${{ (addAmount / 100).toFixed(2) }}
                            </p>
                        </div>
                        <Button
                            @click="handleAddTokens"
                            :disabled="loading || !addAmount || addAmount < 1"
                            class="w-full"
                        >
                            {{ loading ? 'Processing...' : 'Add Tokens' }}
                        </Button>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Deduct Tokens</CardTitle>
                        <CardDescription>Debit tokens from your balance</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label for="deduct-amount">Amount (tokens)</Label>
                            <Input
                                id="deduct-amount"
                                v-model.number="deductAmount"
                                type="number"
                                min="1"
                                placeholder="Enter amount"
                            />
                            <p class="text-sm text-muted-foreground">
                                = ${{ (deductAmount / 100).toFixed(2) }}
                            </p>
                        </div>
                        <Button
                            @click="handleDeductTokens"
                            :disabled="loading || !deductAmount || deductAmount < 1"
                            variant="destructive"
                            class="w-full"
                        >
                            {{ loading ? 'Processing...' : 'Deduct Tokens' }}
                        </Button>
                    </CardContent>
                </Card>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>Transaction History</CardTitle>
                    <CardDescription>Your recent token transactions</CardDescription>
                </CardHeader>
                <CardContent>
                    <div v-if="loading && transactions.length === 0" class="text-center py-8">
                        <p class="text-muted-foreground">Loading transactions...</p>
                    </div>
                    <div v-else-if="transactions.length === 0" class="text-center py-8">
                        <p class="text-muted-foreground">No transactions yet</p>
                    </div>
                    <div v-else class="space-y-4">
                        <div
                            v-for="(transaction, index) in transactions"
                            :key="transaction.id"
                            class="flex items-center justify-between"
                        >
                            <div class="flex-1">
                                <div class="flex items-center gap-2">
                                    <span
                                        :class="[
                                            'font-medium',
                                            transaction.type === 'payment' ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'
                                        ]"
                                    >
                                        {{ transaction.type === 'payment' ? '+' : '-' }}{{ transaction.amount }}
                                    </span>
                                    <span class="text-sm text-muted-foreground">tokens</span>
                                </div>
                                <p class="text-sm text-muted-foreground">{{ transaction.description }}</p>
                                <p class="text-xs text-muted-foreground">{{ formatDate(transaction.created_at) }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-medium">Balance: {{ transaction.balance_after }}</p>
                            </div>
                            <Separator v-if="index < transactions.length - 1" class="my-2" />
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
