<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import Logo from '@/components/brand/Logo.vue';
import Button from '@/components/ui/Button.vue';
import Input from '@/components/ui/Input.vue';

const form = useForm({ email: '', password: '', remember: false });

function submit() {
    form.post('/login', { onFinish: () => form.reset('password') });
}
</script>

<template>
    <Head title="Connexion" />
    <main class="flex min-h-screen flex-col items-center justify-center gap-8 bg-marine-950 px-4">
        <Logo variant="light" size="md" />
        <div class="w-full max-w-sm rounded-md border border-neutre-200 bg-white p-8">
            <p class="text-sm text-neutre-600">Espace de gestion</p>
            <h1 class="mt-1 text-2xl font-bold">Connexion</h1>

            <form class="mt-6 space-y-5" novalidate @submit.prevent="submit">
                <Input v-model="form.email" label="Adresse e-mail" type="email" name="email" autocomplete="username" required :error="form.errors.email" />
                <Input v-model="form.password" label="Mot de passe" type="password" name="password" autocomplete="current-password" required :error="form.errors.password" />
                <label class="flex items-center gap-2 text-sm text-neutre-700">
                    <input v-model="form.remember" type="checkbox" name="remember" class="size-4 rounded-sm border-neutre-500 accent-accent-600 focus:ring-accent-600">
                    Rester connecté
                </label>
                <Button type="submit" class="w-full" :loading="form.processing">Se connecter</Button>
            </form>
        </div>
    </main>
</template>
