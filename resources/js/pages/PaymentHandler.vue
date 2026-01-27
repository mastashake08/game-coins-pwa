<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { computed, onMounted, ref } from 'vue';
import AlertError from '@/components/AlertError.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Separator } from '@/components/ui/separator';
import { useTokens } from '@/composables/useTokens';
import type { BreadcrumbItem } from '@/types';

const props = defineProps<{
    paymentRequest?: {
        id: string;
        amount: number;
        description: string;
        origin: string;
    };
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { label: 'Payment', href: '/payment' },
];

const { balance, loading, error, fetchBalance, deductTokens, addTokens } = useTokens();

const processingPayment = ref(false);
const paymentComplete = ref(false);
const showCheckout = ref(false);
const checkoutAmount = ref(0);

const hasInsufficientBalance = computed(() => {
    if (!balance.value || !props.paymentRequest) return false;
    return balance.value.balance < props.paymentRequest.amount;
});

const amountNeeded = computed(() => {
    if (!balance.value || !props.paymentRequest) return 0;
    return Math.max(0, props.paymentRequest.amount - balance.value.balance);
});

onMounted(async () => {
    await fetchBalance();
    
    if (props.paymentRequest && hasInsufficientBalance.value) {
        // Set checkout amount to cover the deficit plus a buffer
        checkoutAmount.value = amountNeeded.value + 100; // Add 100 token buffer
        showCheckout.value = true;
    }
});

const handlePayment = async () => {
    if (!props.paymentRequest) return;
    
    processingPayment.value = true;
    
    try {
        // Deduct tokens for the payment
        await deductTokens(
            props.paymentRequest.amount,
            `Payment to ${props.paymentRequest.origin}: ${props.paymentRequest.description}`
        );
        
        paymentComplete.value = true;
        
        // Send payment response via BroadcastChannel
        const channel = new BroadcastChannel('payment_channel');
        channel.postMessage({
            type: 'PAYMENT_RESPONSE',
            requestId: props.paymentRequest.id,
            details: {
                amount: props.paymentRequest.amount,
                transactionId: Date.now().toString(),
            },
        });
        channel.close();
        
        // Redirect after 2 seconds
        setTimeout(() => {
            router.visit('/tokens');
        }, 2000);
    } catch (e) {
        // Send error response
        const channel = new BroadcastChannel('payment_channel');
        channel.postMessage({
            type: 'PAYMENT_ERROR',
            requestId: props.paymentRequest.id,
            error: error.value || 'Payment failed',
        });
        channel.close();
    } finally {
        processingPayment.value = false;
    }
};

const handleAddTokensForPayment = async () => {
    try {
        await addTokens(checkoutAmount.value, 'Checkout for payment');
        showCheckout.value = false;
        
        // Automatically process payment after adding tokens
        if (!hasInsufficientBalance.value) {
            await handlePayment();
        }
    } catch (e) {
        // Error handled by composable
    }
};

const cancelPayment = () => {
    if (props.paymentRequest) {
        const channel = new BroadcastChannel('payment_channel');
        channel.postMessage({
            type: 'PAYMENT_ERROR',
            requestId: props.paymentRequest.id,
            error: 'Payment cancelled by user',
        });
        channel.close();
    }
    
    router.visit('/tokens');
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <Head title="Payment Handler" />

        <div class="max-w-2xl mx-auto space-y-6">
            <div>
                <h2 class="text-3xl font-bold tracking-tight">Payment Request</h2>
                <p class="text-muted-foreground">
                    Process payment from external application
                </p>
            </div>

            <AlertError v-if="error" :message="error" />

            <!-- Payment Complete -->
            <Card v-if="paymentComplete" class="border-green-500">
                <CardHeader>
                    <CardTitle class="text-green-600 dark:text-green-400">Payment Successful!</CardTitle>
                    <CardDescription>Your payment has been processed</CardDescription>
                </CardHeader>
                <CardContent>
                    <p class="text-muted-foreground">Redirecting...</p>
                </CardContent>
            </Card>

            <!-- Insufficient Balance - Checkout -->
            <Card v-else-if="showCheckout && paymentRequest">
                <CardHeader>
                    <CardTitle>Insufficient Balance</CardTitle>
                    <CardDescription>Add tokens to complete your payment</CardDescription>
                </CardHeader>
                <CardContent class="space-y-6">
                    <div class="rounded-lg bg-amber-50 p-4 dark:bg-amber-900/20">
                        <div class="flex items-start gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-amber-600 dark:text-amber-400 mt-0.5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-amber-800 dark:text-amber-200">
                                    You need {{ amountNeeded }} more tokens
                                </p>
                                <p class="text-sm text-amber-700 dark:text-amber-300 mt-1">
                                    Current balance: {{ balance?.balance || 0 }} tokens
                                    <br />
                                    Payment amount: {{ paymentRequest.amount }} tokens
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <h3 class="font-medium mb-2">Payment Details</h3>
                            <div class="rounded-lg border p-4 space-y-2">
                                <div class="flex justify-between text-sm">
                                    <span class="text-muted-foreground">Merchant:</span>
                                    <span class="font-medium">{{ paymentRequest.origin }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-muted-foreground">Description:</span>
                                    <span class="font-medium">{{ paymentRequest.description }}</span>
                                </div>
                                <Separator />
                                <div class="flex justify-between">
                                    <span class="font-medium">Total:</span>
                                    <span class="font-bold text-lg">{{ paymentRequest.amount }} tokens</span>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <Label for="checkout-amount">Add Tokens (minimum: {{ amountNeeded }})</Label>
                            <Input
                                id="checkout-amount"
                                v-model.number="checkoutAmount"
                                type="number"
                                :min="amountNeeded"
                                placeholder="Enter amount"
                            />
                            <p class="text-sm text-muted-foreground">
                                = ${{ (checkoutAmount / 100).toFixed(2) }}
                            </p>
                        </div>

                        <div class="flex gap-3">
                            <Button
                                @click="handleAddTokensForPayment"
                                :disabled="loading || checkoutAmount < amountNeeded"
                                class="flex-1"
                            >
                                {{ loading ? 'Processing...' : `Add ${checkoutAmount} Tokens & Pay` }}
                            </Button>
                            <Button
                                @click="cancelPayment"
                                variant="outline"
                                :disabled="loading"
                            >
                                Cancel
                            </Button>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Sufficient Balance - Confirm Payment -->
            <Card v-else-if="paymentRequest && balance">
                <CardHeader>
                    <CardTitle>Confirm Payment</CardTitle>
                    <CardDescription>Review and authorize this payment</CardDescription>
                </CardHeader>
                <CardContent class="space-y-6">
                    <div class="space-y-4">
                        <div>
                            <h3 class="font-medium mb-2">Payment Details</h3>
                            <div class="rounded-lg border p-4 space-y-2">
                                <div class="flex justify-between text-sm">
                                    <span class="text-muted-foreground">Merchant:</span>
                                    <span class="font-medium">{{ paymentRequest.origin }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-muted-foreground">Description:</span>
                                    <span class="font-medium">{{ paymentRequest.description }}</span>
                                </div>
                                <Separator />
                                <div class="flex justify-between">
                                    <span class="font-medium">Amount:</span>
                                    <span class="font-bold text-lg text-red-600 dark:text-red-400">
                                        -{{ paymentRequest.amount }} tokens
                                    </span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-muted-foreground">Current balance:</span>
                                    <span>{{ balance.balance }} tokens</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-muted-foreground">Balance after payment:</span>
                                    <span class="font-medium">{{ balance.balance - paymentRequest.amount }} tokens</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <Button
                                @click="handlePayment"
                                :disabled="processingPayment"
                                class="flex-1"
                            >
                                {{ processingPayment ? 'Processing...' : 'Authorize Payment' }}
                            </Button>
                            <Button
                                @click="cancelPayment"
                                variant="outline"
                                :disabled="processingPayment"
                            >
                                Cancel
                            </Button>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- No Payment Request -->
            <Card v-else-if="!paymentRequest">
                <CardHeader>
                    <CardTitle>No Payment Request</CardTitle>
                    <CardDescription>There is no active payment request</CardDescription>
                </CardHeader>
                <CardContent>
                    <Button @click="router.visit('/tokens')">
                        Go to Token Management
                    </Button>
                </CardContent>
            </Card>

            <!-- Loading -->
            <Card v-else>
                <CardContent class="py-8">
                    <div class="text-center">
                        <p class="text-muted-foreground">Loading payment details...</p>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
