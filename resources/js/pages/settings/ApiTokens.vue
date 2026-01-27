<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { CopyIcon, KeyIcon, TrashIcon } from 'lucide-vue-next';
import { computed, ref } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Separator } from '@/components/ui/separator';
import {
    AlertDialog,
    AlertDialogAction,
    AlertDialogCancel,
    AlertDialogContent,
    AlertDialogDescription,
    AlertDialogFooter,
    AlertDialogHeader,
    AlertDialogTitle,
} from '@/components/ui/alert-dialog';
import type { BreadcrumbItem } from '@/types';

type ApiToken = {
    id: string;
    name: string;
    abilities: string[];
    last_used_at: string | null;
    created_at: string;
};

type Props = {
    tokens: ApiToken[];
    flash?: {
        plainTextToken?: string;
        tokenName?: string;
        message?: string;
    };
};

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    { label: 'Dashboard', href: '/dashboard' },
    { label: 'Settings', href: '/settings' },
    { label: 'API Tokens', href: '/settings/api-tokens' },
];

const form = useForm({
    name: '',
});

const tokenToDelete = ref<ApiToken | null>(null);
const showDeleteDialog = ref(false);
const copiedTokenId = ref<string | null>(null);

const newlyCreatedToken = computed(() => {
    if (props.flash?.plainTextToken) {
        return {
            name: props.flash.tokenName,
            token: props.flash.plainTextToken,
        };
    }
    return null;
});

const createToken = () => {
    form.post('/settings/api-tokens', {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
        },
    });
};

const confirmDeleteToken = (token: ApiToken) => {
    tokenToDelete.value = token;
    showDeleteDialog.value = true;
};

const deleteToken = () => {
    if (!tokenToDelete.value) return;

    router.delete(`/settings/api-tokens/${tokenToDelete.value.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            showDeleteDialog.value = false;
            tokenToDelete.value = null;
        },
    });
};

const copyToken = (token: string, tokenId: string) => {
    navigator.clipboard.writeText(token);
    copiedTokenId.value = tokenId;
    setTimeout(() => {
        copiedTokenId.value = null;
    }, 2000);
};

const formatDate = (dateString: string | null) => {
    if (!dateString) return 'Never';
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>

<template>
    <Head title="API Tokens" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-6">
            <div>
                <h2 class="text-3xl font-bold tracking-tight">API Tokens</h2>
                <p class="text-muted-foreground">
                    Manage API tokens to authenticate with the Payment Handler API.
                </p>
            </div>

            <!-- New Token Alert -->
            <Card v-if="newlyCreatedToken" class="border-green-500 dark:border-green-700">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2 text-green-600 dark:text-green-400">
                        <KeyIcon class="size-5" />
                        Token Created Successfully
                    </CardTitle>
                    <CardDescription>
                        Make sure to copy your token now. You won't be able to see it again!
                    </CardDescription>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div>
                        <Label class="text-sm font-medium">Token Name</Label>
                        <p class="mt-1 text-sm">{{ newlyCreatedToken.name }}</p>
                    </div>
                    <div>
                        <Label class="text-sm font-medium">API Token</Label>
                        <div class="mt-1 flex gap-2">
                            <Input
                                :value="newlyCreatedToken.token"
                                readonly
                                class="font-mono text-sm"
                            />
                            <Button
                                @click="copyToken(newlyCreatedToken.token, 'new')"
                                variant="outline"
                                size="sm"
                            >
                                <CopyIcon class="size-4" />
                                {{ copiedTokenId === 'new' ? 'Copied!' : 'Copy' }}
                            </Button>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Success Message -->
            <div
                v-if="flash?.message"
                class="rounded-lg bg-green-50 p-4 dark:bg-green-900/20"
            >
                <p class="text-sm text-green-800 dark:text-green-200">{{ flash.message }}</p>
            </div>

            <!-- Create New Token -->
            <Card>
                <CardHeader>
                    <CardTitle>Create New Token</CardTitle>
                    <CardDescription>
                        Create a new API token for authenticating API requests.
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="createToken" class="space-y-4">
                        <div class="space-y-2">
                            <Label for="name">Token Name</Label>
                            <Input
                                id="name"
                                v-model="form.name"
                                type="text"
                                placeholder="My API Token"
                                required
                                :disabled="form.processing"
                            />
                            <p v-if="form.errors.name" class="text-sm text-destructive">
                                {{ form.errors.name }}
                            </p>
                            <p class="text-sm text-muted-foreground">
                                A descriptive name to help you identify this token.
                            </p>
                        </div>
                        <Button type="submit" :disabled="form.processing">
                            <KeyIcon class="mr-2 size-4" />
                            Create Token
                        </Button>
                    </form>
                </CardContent>
            </Card>

            <!-- Active Tokens -->
            <Card>
                <CardHeader>
                    <CardTitle>Active Tokens</CardTitle>
                    <CardDescription>
                        These tokens allow applications to authenticate with your account.
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <div v-if="tokens.length === 0" class="py-8 text-center text-muted-foreground">
                        <KeyIcon class="mx-auto size-12 opacity-20" />
                        <p class="mt-4">No API tokens yet</p>
                        <p class="text-sm">Create your first token to get started.</p>
                    </div>

                    <div v-else class="divide-y">
                        <div
                            v-for="token in tokens"
                            :key="token.id"
                            class="flex items-center justify-between py-4 first:pt-0 last:pb-0"
                        >
                            <div class="flex-1">
                                <p class="font-medium">{{ token.name }}</p>
                                <div class="mt-1 flex items-center gap-4 text-sm text-muted-foreground">
                                    <span>Created {{ formatDate(token.created_at) }}</span>
                                    <span>•</span>
                                    <span>Last used {{ formatDate(token.last_used_at) }}</span>
                                </div>
                            </div>
                            <Button
                                @click="confirmDeleteToken(token)"
                                variant="ghost"
                                size="sm"
                                class="text-destructive hover:text-destructive"
                            >
                                <TrashIcon class="size-4" />
                            </Button>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>

        <!-- Delete Confirmation Dialog -->
        <AlertDialog v-model:open="showDeleteDialog">
            <AlertDialogContent>
                <AlertDialogHeader>
                    <AlertDialogTitle>Delete API Token</AlertDialogTitle>
                    <AlertDialogDescription>
                        Are you sure you want to delete the token "{{ tokenToDelete?.name }}"?
                        Applications using this token will no longer be able to access your account.
                    </AlertDialogDescription>
                </AlertDialogHeader>
                <AlertDialogFooter>
                    <AlertDialogCancel>Cancel</AlertDialogCancel>
                    <AlertDialogAction @click="deleteToken" class="bg-destructive text-destructive-foreground hover:bg-destructive/90">
                        Delete Token
                    </AlertDialogAction>
                </AlertDialogFooter>
            </AlertDialogContent>
        </AlertDialog>
    </AppLayout>
</template>
