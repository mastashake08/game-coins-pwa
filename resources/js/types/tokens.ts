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
    data: TokenBalance & {
        added: number;
    };
    message: string;
};

export type TokenDeductResponse = {
    data: TokenBalance & {
        deducted: number;
    };
    message: string;
};

export type TokenTransactionsResponse = {
    data: TokenTransaction[];
};
