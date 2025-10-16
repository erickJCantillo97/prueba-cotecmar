<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';

import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItemType } from '@/types';

const breadcrumbItems: BreadcrumbItemType[] = [
    {
        title: 'Proyectos',
        href: '/projects',
    },
    {
        title: 'Crear Proyecto',
        href: '/projects/create',
    },
];

const form = useForm({
    name: '',
});

const submit = () => {
    form.post('/projects', {
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbItems">
        <Head title="Crear Proyecto" />

        <div class="flex flex-col gap-6 w-full px-10 py-4">
           

            <Card class="w-full">
                <CardHeader>
                    <CardTitle>Información del Proyecto</CardTitle>
                    <CardDescription>
                        Ingresa el nombre del proyecto
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="space-y-6">
                        <div class="grid gap-2">
                            <Label for="name">Nombre del Proyecto</Label>
                            <Input
                                id="name"
                                v-model="form.name"
                                type="text"
                                placeholder="Ej: Proyecto ABC"
                                required
                                autocomplete="off"
                            />
                            <InputError :message="form.errors.name" />
                        </div>

                        <div class="flex items-center gap-4">
                            <Button type="submit" :disabled="form.processing">
                                {{ form.processing ? 'Creando...' : 'Crear Proyecto' }}
                            </Button>

                            <Button
                                type="button"
                                variant="outline"
                                @click="$inertia.visit('/projects')"
                            >
                                <ArrowLeft class="mr-2 h-4 w-4" />
                                Volver
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
