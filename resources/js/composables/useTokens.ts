import { router } from '@inertiajs/vue3';
import { ref } from 'vue';
import axios from '@/lib/axios';
import type {
    TokenAddResponse,
    TokenBalance,
    TokenBalanceResponse,
    TokenDeductResponse,
    TokenPayoutResponse,
    TokenTransaction,
    TokenTransactionsResponse,
} from '@/types';

export function useTokens() {
    const balance = ref<TokenBalance | null>(null);
    const transactions = ref<TokenTransaction[]>([]);
    const loading = ref(false);
    const error = ref<string | null>(null);

    const fetchBalance = async () => {
        loading.value = true;
        error.value = null;

        try {
            const response = await axios.get<TokenBalanceResponse>('/api/v1/tokens/balance');
            balance.value = response.data.data;
        } catch (e) {
            error.value = axios.isAxiosError(e) ? e.response?.data?.message || e.message : 'An error occurred';
        } finally {
            loading.value = false;
        }
    };

    const addTokens = async (amount: number, description?: string) => {
        loading.value = true;
        error.value = null;

        try {
            const response = await axios.post<TokenAddResponse>('/api/v1/tokens/add', {
                amount,
                description,
            });

            // Redirect to Stripe Checkout
            if (response.data.data.checkout_url) {
                window.location.href = response.data.data.checkout_url;
            }

            return response.data;
        } catch (e) {
            error.value = axios.isAxiosError(e) ? e.response?.data?.message || e.message : 'An error occurred';
            throw e;
        } finally {
            loading.value = false;
        }
    };

    const deductTokens = async (amount: number, description?: string, merchantId?: string) => {
        loading.value = true;
        error.value = null;

        try {
            const response = await axios.post<TokenDeductResponse>('/api/v1/tokens/deduct', {
                amount,
                description,
                merchant_id: merchantId,
            });

            balance.value = {
                balance: response.data.data.balance,
                balance_in_cents: response.data.data.balance_in_cents,
                balance_in_dollars: response.data.data.balance_in_dollars,
            };

            return response.data;
        } catch (e) {
            error.value = axios.isAxiosError(e) ? e.response?.data?.message || e.message : 'An error occurred';
            throw e;
        } finally {
            loading.value = false;
        }
    };

    const fetchTransactions = async () => {
        loading.value = true;
        error.value = null;

        try {
            const response = await axios.get<TokenTransactionsResponse>('/api/v1/tokens/transactions');
            transactions.value = response.data.data;
        } catch (e) {
            error.value = axios.isAxiosError(e) ? e.response?.data?.message || e.message : 'An error occurred';
        } finally {
            loading.value = false;
        }
    };

    const processPayout = async () => {
        loading.value = true;
        error.value = null;

        try {
            const response = await axios.post<TokenPayoutResponse>('/api/v1/tokens/payout');

            balance.value = {
                balance: 0,
                balance_in_cents: 0,
                balance_in_dollars: '0.00',
            };

            return response.data;
        } catch (e) {
            error.value = axios.isAxiosError(e) ? e.response?.data?.message || e.message : 'An error occurred';
            throw e;
        } finally {
            loading.value = false;
        }
    };

    return {
        balance,
        transactions,
        loading,
        error,
        fetchBalance,
        addTokens,
        deductTokens,
        fetchTransactions,
        processPayout,
    };
}
