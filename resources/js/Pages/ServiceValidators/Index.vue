<script setup>
import { Head, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AppHeader from '../../Components/AppHeader.vue';

const props = defineProps({
    services: { type: Array, required: true },
    validators: { type: Array, required: true },
    assignments: { type: Array, required: true },
    storeUrl: { type: String, required: true },
    destroyUrl: { type: String, required: true },
    notice: { type: String, default: null },
});

const form = useForm({ service_id: '', validator_id: '' });
const removing = ref(false);

function assign() {
    form.post(props.storeUrl, { preserveScroll: true, onSuccess: () => form.reset() });
}

function remove(assignment) {
    router.delete(props.destroyUrl, {
        data: { service_id: assignment.service_id, validator_id: assignment.validator_id },
        preserveScroll: true,
        onStart: () => { removing.value = true; },
        onFinish: () => { removing.value = false; },
    });
}
</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-900">
        <Head title="Affectations des valideurs" />
        <AppHeader />

        <main class="mx-auto max-w-7xl px-5 py-9 sm:px-8 sm:py-12">
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Affectations des valideurs</h1>
            <p class="mt-2 text-slate-600">Chaque valideur voit les budgets des services qui lui sont affectés.</p>

            <p v-if="notice" role="status" class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                {{ notice }}
            </p>

            <div class="mt-7 grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_21rem]">
                <section aria-labelledby="assignments-title" class="rounded-xl border border-slate-200 bg-white">
                    <h2 id="assignments-title" class="px-5 py-4 text-lg font-semibold">Affectations enregistrées</h2>
                    <p v-if="assignments.length === 0" class="border-t border-slate-200 px-5 py-6 text-sm text-slate-600">Aucune affectation enregistrée.</p>
                    <ul v-else class="divide-y divide-slate-100 border-t border-slate-200">
                        <li v-for="assignment in assignments" :key="`${assignment.service_id}-${assignment.validator_id}`"
                            class="flex items-center justify-between gap-4 px-5 py-4">
                            <div>
                                <span class="block text-sm font-semibold">{{ assignment.service }}</span>
                                <span class="text-sm text-slate-600">{{ [assignment.first_name, assignment.validator].filter(Boolean).join(' ') }}</span>
                            </div>
                            <button type="button" :disabled="removing" @click="remove(assignment)"
                                :aria-label="`Retirer l’affectation de ${assignment.validator} au service ${assignment.service}`"
                                class="rounded-md border border-slate-300 px-3 py-1.5 text-sm font-medium hover:bg-slate-50 disabled:opacity-70">
                                Retirer
                            </button>
                        </li>
                    </ul>
                </section>

                <section aria-labelledby="new-assignment" class="rounded-xl border border-slate-200 bg-white p-5">
                    <h2 id="new-assignment" class="text-lg font-semibold">Nouvelle affectation</h2>
                    <p v-if="!services.length || !validators.length" class="mt-2 text-sm text-slate-600">
                        Ajoute un service et un compte valideur actif pour créer une affectation.
                    </p>
                    <form v-else class="mt-5 grid gap-4" @submit.prevent="assign">
                        <label class="grid gap-1.5 text-sm font-medium">
                            Service
                            <select v-model="form.service_id" required class="rounded-lg border border-slate-300 px-3 py-2.5 font-normal">
                                <option disabled value="">Choisir un service</option>
                                <option v-for="service in services" :key="service.id" :value="service.id">{{ service.name }}</option>
                            </select>
                            <span v-if="form.errors.service_id" role="alert" class="text-red-700">{{ form.errors.service_id }}</span>
                        </label>
                        <label class="grid gap-1.5 text-sm font-medium">
                            Valideur
                            <select v-model="form.validator_id" required class="rounded-lg border border-slate-300 px-3 py-2.5 font-normal">
                                <option disabled value="">Choisir un valideur</option>
                                <option v-for="validator in validators" :key="validator.id" :value="validator.id">
                                    {{ [validator.first_name, validator.name].filter(Boolean).join(' ') }} — {{ validator.email }}
                                </option>
                            </select>
                            <span v-if="form.errors.validator_id" role="alert" class="text-red-700">{{ form.errors.validator_id }}</span>
                        </label>
                        <button type="submit" :disabled="form.processing"
                            class="rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-900 disabled:opacity-70">
                            Affecter le valideur
                        </button>
                    </form>
                </section>
            </div>
        </main>
    </div>
</template>
