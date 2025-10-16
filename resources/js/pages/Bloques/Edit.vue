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

interface Bloque {
    id: number;
    name: string;
    code: string;
    project_id: number;
    project: Project;
    created_at: string;
    updated_at: string;
}

interface Props {
    bloque: Bloque;
    projects: Project[];
}

const props = defineProps<Props>();

const breadcrumbItems: BreadcrumbItemType[] = [
    {
        title: 'Bloques',
        href: '/bloques',
    },
    {
        title: 'Editar Bloque',
        href: `/bloques/${props.bloque.id}/edit`,
    },
];

const form = useForm({
    name: props.bloque.name,
    project_id: props.bloque.project_id,
    code: props.bloque.code,
});

const submit = () => {
    form.put(`/bloques/${props.bloque.id}`);
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbItems">
        <Head title="Editar Bloque" />

        <div class="flex flex-col gap-6 px-10 py-4">
           

            <Card class="w-full">
                <CardHeader>
                    <CardTitle>Información del Bloque</CardTitle>
                    <CardDescription>
                        Modifica los datos del bloque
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
                                        ? 'Actualizando...'
                                        : 'Actualizar Bloque'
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

                            <Transition
                                enter-active-class="transition ease-in-out"
                                enter-from-class="opacity-0"
                                leave-active-class="transition ease-in-out"
                                leave-to-class="opacity-0"
                            >
                                <p
                                    v-show="form.recentlySuccessful"
                                    class="text-sm text-green-600"
                                >
                                    Guardado.
                                </p>
                            </Transition>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
