<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const account = computed(() => page.props.account);
</script>

<template>
    <header class="border-b border-slate-800 bg-slate-950 text-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-5 sm:px-8">
            <Link v-if="account" :href="account.dashboardUrl" class="text-lg font-semibold tracking-tight">
                Achats internes
            </Link>
            <span v-else class="text-lg font-semibold tracking-tight">Achats internes</span>

            <div v-if="account" class="flex items-center gap-4 text-sm">
                <span class="hidden text-slate-300 sm:inline">{{ account.name }}</span>
                <Link :href="account.logoutUrl" method="post" as="button"
                    class="rounded-md border border-slate-600 px-3 py-1.5 hover:bg-slate-800">
                    Se déconnecter
                </Link>
            </div>
        </div>
    </header>
</template>
