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
import { Select } from '@/components/ui/select';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItemType } from '@/types';

interface Project {
    id: number;
    name: string;
}

interface Props {
    projects: Project[];
}

const props = defineProps<Props>();

const breadcrumbItems: BreadcrumbItemType[] = [
    {
        title: 'Bloques',
        href: '/bloques',
    },
    {
        title: 'Crear Bloque',
        href: '/bloques/create',
    },
];

const form = useForm({
    name: '',
    project_id: '',
    code: '',
});

const submit = () => {
    form.post('/bloques', {
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbItems">
        <Head title="Crear Bloque" />

        <div class="flex flex-col gap-6 px-10 py-4">
            

            <Card class="w-full">
                <CardHeader>
                    <CardTitle>Información del Bloque</CardTitle>
                    <CardDescription>
                        Ingresa los datos del bloque
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="space-y-6">
                        <div class="grid gap-2">
                            <Label for="project_id">Proyecto</Label>
                            <Select
                                id="project_id"
                                v-model="form.project_id"
                                required
                            >
                                <option value="" disabled>
                                    Selecciona un proyecto
                                </option>
                                <option
                                    v-for="project in projects"
                                    :key="project.id"
                                    :value="project.id"
                                >
                                    {{ project.name }}
                                </option>
                            </Select>
                            <InputError :message="form.errors.project_id" />
                        </div>

                        <div class="grid gap-2">
                            <Label for="name">Nombre del Bloque</Label>
                            <Input
                                id="name"
                                v-model="form.name"
                                type="text"
                                placeholder="Ej: Bloque A"
                                required
                                autocomplete="off"
                            />
                            <InputError :message="form.errors.name" />
                        </div>

                        <div class="grid gap-2">
                            <Label for="code">Código del Bloque</Label>
                            <Input
                                id="code"
                                v-model="form.code"
                                type="text"
                                placeholder="Ej: BLQ-001"
                                required
                                autocomplete="off"
                            />
                            <InputError :message="form.errors.code" />
                        </div>

                        <div class="flex items-center gap-4 flex-row-reverse justify-between">
                            <Button type="submit" :disabled="form.processing">
                                {{
                                    form.processing
                                        ? 'Creando...'
                                        : 'Crear Bloque'
                                }}
                            </Button>

                            <Button
                                type="button"
                                variant="outline"
                                @click="$inertia.visit('/bloques')"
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
