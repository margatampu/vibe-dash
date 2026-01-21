<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthBase from '@/layouts/AuthLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { LoaderCircle } from 'lucide-vue-next';
import moment from 'moment-timezone';

defineProps<{
    status?: string;
    server?: string;
    canResetPassword: boolean;
}>();

const defineDescription = (server?) => {
    return (server ? 'You are in ' + server + ' server' : 'Enter your username and password below to log in');
};

const defineDescriptionClass = (server?) => {
    return (server ? 'text-red-500' : '');
};

const form = useForm({
    username: 'ud-test25@dyned.com',    // TODO: Use empty username
    password: 'password',               // TODO: Use empty password
    timezone: moment.tz.guess()
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};

// TODO: Add org expired text in session flash when org is about to expired
// setCookie('bottombar-hidden', 0, 1)
</script>

<template>
    <AuthBase title="Log in to your account" :description="defineDescription(server)" :descriptionClass="defineDescriptionClass(server)">
        <Head title="Log in" />

        <div v-if="status" class="mb-4 text-center text-sm font-medium text-green-600">
            {{ status }}
        </div>

        <form @submit.prevent="submit" class="flex flex-col gap-6">
            <input id="user-timezone" name="timezone" type="hidden" v-model="form.timezone" />
            <div class="grid gap-6">
                <div class="grid gap-2">
                    <Label for="username">Username</Label>
                    <Input
                        id="username"
                        type="text"
                        required
                        autofocus
                        :tabindex="1"
                        v-model="form.username"
                        placeholder="Your username"
                    />
                    <InputError :message="form.errors.username" />
                </div>

                <div class="grid gap-2">
                    <div class="flex items-center justify-between">
                        <Label for="password">Password</Label>
                        <TextLink v-if="canResetPassword" :href="route('password.request')" class="text-sm" :tabindex="4">
                            Forgot password?
                        </TextLink>
                    </div>
                    <Input
                        id="password"
                        type="password"
                        required
                        :tabindex="2"
                        v-model="form.password"
                        placeholder="Password"
                    />
                    <InputError :message="form.errors.password" />
                </div>

                <Button type="submit" class="mt-4 w-full" :tabindex="3" :disabled="form.processing">
                    <LoaderCircle v-if="form.processing" class="h-4 w-4 animate-spin" />
                    Log in
                </Button>
            </div>
        </form>
    </AuthBase>
</template>
