<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppHeader from '../Components/AppHeader.vue';

defineProps({
    account: { type: Object, required: true },
    budgetsUrl: { type: String, default: null },
    assignmentsUrl: { type: String, default: null },
});
</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-900">
        <Head title="Tableau de bord" />
        <AppHeader />

        <main class="mx-auto max-w-7xl px-5 py-9 sm:px-8 sm:py-12">
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Tableau de bord</h1>
            <p class="mt-2 text-slate-600">{{ account.name }} · {{ account.role }}</p>

            <section v-if="budgetsUrl" aria-labelledby="budgets-title" class="mt-7 max-w-lg rounded-xl border border-slate-200 bg-white p-5">
                <h2 id="budgets-title" class="text-lg font-semibold">Services et budgets</h2>
                <Link :href="budgetsUrl" class="mt-3 inline-block rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-900">
                    Ouvrir les budgets
                </Link>
                <Link v-if="assignmentsUrl" :href="assignmentsUrl" class="mt-3 block text-sm font-medium text-emerald-800 underline">
                    Affecter les valideurs aux services
                </Link>
            </section>
            <p v-else class="mt-7 text-sm text-slate-600">Aucune action disponible pour ce rôle pour le moment.</p>
        </main>
    </div>
</template>
