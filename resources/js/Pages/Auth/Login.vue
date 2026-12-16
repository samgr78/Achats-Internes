<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AppHeader from '../../Components/AppHeader.vue';

const props = defineProps({
    loginUrl: { type: String, required: true },
});

const form = useForm({ email: '', password: '' });

function signIn() {
    form.post(props.loginUrl, { onFinish: () => form.reset('password') });
}
</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-900">
        <Head title="Connexion" />
        <AppHeader />

        <main class="mx-auto max-w-md px-5 py-12 sm:py-20">
            <section aria-labelledby="login-title" class="rounded-xl border border-slate-200 bg-white p-6 sm:p-8">
                <h1 id="login-title" class="text-3xl font-semibold tracking-tight">Connexion</h1>
                <form class="mt-6 grid gap-4" @submit.prevent="signIn">
                    <label class="grid gap-1.5 text-sm font-medium">
                        Adresse e-mail
                        <input v-model="form.email" type="email" autocomplete="username" required
                            :aria-invalid="!!form.errors.email" :aria-describedby="form.errors.email ? 'login-email-error' : undefined"
                            class="rounded-lg border border-slate-300 px-3 py-2.5 font-normal outline-offset-2 focus:outline-emerald-700">
                        <span v-if="form.errors.email" id="login-email-error" role="alert" class="text-red-700">{{ form.errors.email }}</span>
                    </label>
                    <label class="grid gap-1.5 text-sm font-medium">
                        Mot de passe
                        <input v-model="form.password" type="password" autocomplete="current-password" required
                            :aria-invalid="!!form.errors.password" :aria-describedby="form.errors.password ? 'login-password-error' : undefined"
                            class="rounded-lg border border-slate-300 px-3 py-2.5 font-normal outline-offset-2 focus:outline-emerald-700">
                        <span v-if="form.errors.password" id="login-password-error" role="alert" class="text-red-700">{{ form.errors.password }}</span>
                    </label>
                    <button type="submit" :disabled="form.processing"
                        class="mt-2 rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-900 disabled:cursor-wait disabled:opacity-70">
                        {{ form.processing ? 'Connexion…' : 'Se connecter' }}
                    </button>
                </form>
            </section>
        </main>
    </div>
</template>
