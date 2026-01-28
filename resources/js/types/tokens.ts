export type TokenBalance = {
    balance: number;
    balance_in_cents: number;
    balance_in_dollars: string;
};

export type TokenTransaction = {
    id: string;
    type: string;
    amount: number;
    balance_after: number;
    description: string;
    created_at: number;
};

export type TokenBalanceResponse = {
    data: TokenBalance;
};

export type TokenAddResponse = {
    data: {
        checkout_url: string;
        session_id: string;
        amount: number;
    };
    message: string;
};

export type TokenDeductResponse = {
    data: TokenBalance & {
        deducted: number;
        merchant_credited?: number;
    };
    message: string;
};

export type TokenTransactionsResponse = {
    data: TokenTransaction[];
};

export type TokenPayoutResponse = {
    data: {
        payout_amount: number;
        payout_in_cents: number;
        payout_in_dollars: string;
        platform_fee: number;
        platform_fee_in_dollars: string;
        original_balance: number;
        payout_id: string;
        status: string;
    };
    message: string;
};
