<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import AppHeader from '../../Components/AppHeader.vue';

const props = defineProps({
    budgets: { type: Array, required: true },
    storeUrl: { type: String, default: null },
    notice: { type: String, default: null },
});

const form = useForm({ name: '', code: '', amount: '', starts_on: '', ends_on: '' });
const services = computed(() => new Set(props.budgets.map((row) => row.service_id)).size);
const envelopes = computed(() => props.budgets.filter((row) => row.envelope_id !== null));
const euro = new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'EUR' });
const date = new Intl.DateTimeFormat('fr-FR', { timeZone: 'UTC' });

function money(cents) {
    return euro.format(cents / 100);
}

function periodDate(value) {
    return date.format(new Date(`${value}T00:00:00Z`));
}

function save() {
    form.post(props.storeUrl, { preserveScroll: true, onSuccess: () => form.reset() });
}
</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-900">
        <Head title="Services et budgets" />

        <AppHeader />

        <main class="mx-auto max-w-7xl px-5 py-9 sm:px-8 sm:py-12">
            <div class="mb-7">
                <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Services et budgets</h1>
                <p class="mt-2 text-slate-600">Consulte les enveloppes et le montant disponible pour chaque service.</p>
            </div>

            <div v-if="notice" role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                {{ notice }}
            </div>

            <dl class="mb-6 grid grid-cols-2 gap-3 sm:max-w-sm">
                <div class="rounded-xl border border-slate-200 bg-white px-4 py-3">
                    <dt class="text-sm font-medium text-slate-600">Services</dt>
                    <dd class="mt-1 text-2xl font-semibold tabular-nums">{{ services }}</dd>
                </div>
                <div class="rounded-xl border border-slate-200 bg-white px-4 py-3">
                    <dt class="text-sm font-medium text-slate-600">Enveloppes</dt>
                    <dd class="mt-1 text-2xl font-semibold tabular-nums">{{ envelopes.length }}</dd>
                </div>
            </dl>

            <div class="grid items-start gap-6" :class="{ 'xl:grid-cols-[minmax(0,1fr)_21rem]': storeUrl }">
                <section aria-labelledby="budget-list" class="min-w-0 overflow-hidden rounded-xl border border-slate-200 bg-white">
                    <h2 id="budget-list" class="px-5 py-4 text-lg font-semibold">Enveloppes par service</h2>
                    <p v-if="budgets.length === 0" class="border-t border-slate-200 px-5 py-8 text-sm text-slate-600">
                        {{ storeUrl ? 'Aucun service enregistré.' : 'Aucun service ne t’est affecté.' }}
                    </p>
                    <div v-else class="overflow-x-auto">
                        <table class="w-full min-w-[37rem] border-collapse text-left text-sm">
                            <thead class="border-y border-slate-200 bg-slate-50 text-slate-600">
                                <tr>
                                    <th scope="col" class="px-5 py-3 font-medium">Service</th>
                                    <th scope="col" class="px-3 py-3 font-medium">Période</th>
                                    <th scope="col" class="px-3 py-3 text-right font-medium">Plafond</th>
                                    <th scope="col" class="px-3 py-3 text-right font-medium">Réservé</th>
                                    <th scope="col" class="px-5 py-3 text-right font-medium">Disponible</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr v-for="row in budgets" :key="`${row.service_id}-${row.envelope_id}`">
                                    <th scope="row" class="px-5 py-4 text-left font-semibold">
                                        {{ row.name }}
                                        <span class="mt-0.5 block text-xs font-medium text-slate-500">{{ row.code }}</span>
                                    </th>
                                    <template v-if="row.envelope_id !== null">
                                        <td class="whitespace-nowrap px-3 py-4 text-slate-600">
                                            {{ periodDate(row.starts_on) }}<span aria-hidden="true"> – </span><span class="sr-only"> au </span>{{ periodDate(row.ends_on) }}
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-right tabular-nums">{{ money(row.limit_cents) }}</td>
                                        <td class="whitespace-nowrap px-3 py-4 text-right tabular-nums">{{ money(row.reserved_cents) }}</td>
                                        <td class="whitespace-nowrap px-5 py-4 text-right font-semibold text-emerald-800 tabular-nums">{{ money(row.limit_cents - row.reserved_cents) }}</td>
                                    </template>
                                    <td v-else colspan="4" class="px-3 py-4 text-slate-600">Aucune enveloppe</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <section v-if="storeUrl" aria-labelledby="new-service" class="rounded-xl border border-slate-200 bg-white p-5">
                    <h2 id="new-service" class="text-lg font-semibold">Nouveau service</h2>
                    <p class="mt-1 text-sm text-slate-600">Ajoute un service et sa première enveloppe.</p>

                    <form class="mt-5 grid gap-4" @submit.prevent="save">
                        <label class="grid gap-1.5 text-sm font-medium">
                            Nom du service
                            <input v-model="form.name" type="text" required maxlength="255" placeholder="Logistique"
                                :aria-invalid="!!form.errors.name" :aria-describedby="form.errors.name ? 'name-error' : undefined"
                                class="rounded-lg border border-slate-300 px-3 py-2.5 font-normal outline-offset-2 focus:outline-emerald-700">
                            <span v-if="form.errors.name" id="name-error" class="text-red-700">{{ form.errors.name }}</span>
                        </label>

                        <label class="grid gap-1.5 text-sm font-medium">
                            Code
                            <input v-model="form.code" type="text" required maxlength="20" placeholder="LOG"
                                :aria-invalid="!!form.errors.code" :aria-describedby="form.errors.code ? 'code-error' : undefined"
                                class="rounded-lg border border-slate-300 px-3 py-2.5 font-normal outline-offset-2 focus:outline-emerald-700">
                            <span v-if="form.errors.code" id="code-error" class="text-red-700">{{ form.errors.code }}</span>
                        </label>

                        <label class="grid gap-1.5 text-sm font-medium">
                            Plafond en euros
                            <input v-model="form.amount" type="text" inputmode="decimal" required maxlength="13" placeholder="500,00"
                                :aria-invalid="!!form.errors.amount" :aria-describedby="form.errors.amount ? 'amount-error' : undefined"
                                class="rounded-lg border border-slate-300 px-3 py-2.5 font-normal outline-offset-2 focus:outline-emerald-700">
                            <span v-if="form.errors.amount" id="amount-error" class="text-red-700">{{ form.errors.amount }}</span>
                        </label>

                        <div class="grid gap-3 sm:grid-cols-2">
                            <label class="grid min-w-0 gap-1.5 text-sm font-medium">
                                Début
                                <input v-model="form.starts_on" type="date" required
                                    :aria-invalid="!!form.errors.starts_on" :aria-describedby="form.errors.starts_on ? 'start-error' : undefined"
                                    class="w-full min-w-0 rounded-lg border border-slate-300 px-2 py-2.5 font-normal outline-offset-2 focus:outline-emerald-700">
                                <span v-if="form.errors.starts_on" id="start-error" class="text-red-700">{{ form.errors.starts_on }}</span>
                            </label>
                            <label class="grid min-w-0 gap-1.5 text-sm font-medium">
                                Fin
                                <input v-model="form.ends_on" type="date" required :min="form.starts_on || undefined"
                                    :aria-invalid="!!form.errors.ends_on" :aria-describedby="form.errors.ends_on ? 'end-error' : undefined"
                                    class="w-full min-w-0 rounded-lg border border-slate-300 px-2 py-2.5 font-normal outline-offset-2 focus:outline-emerald-700">
                                <span v-if="form.errors.ends_on" id="end-error" class="text-red-700">{{ form.errors.ends_on }}</span>
                            </label>
                        </div>

                        <button type="submit" :disabled="form.processing"
                            class="mt-1 rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-semibold text-white outline-offset-2 hover:bg-emerald-900 focus-visible:outline-2 focus-visible:outline-emerald-800 disabled:cursor-wait disabled:opacity-70">
                            {{ form.processing ? 'Enregistrement…' : 'Créer le service' }}
                        </button>
                    </form>
                </section>
            </div>
        </main>
    </div>
</template>
