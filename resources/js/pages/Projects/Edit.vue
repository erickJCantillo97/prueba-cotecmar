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

interface Project {
    id: number;
    name: string;
    created_at: string;
    updated_at: string;
}

interface Props {
    project: Project;
}

const props = defineProps<Props>();

const breadcrumbItems: BreadcrumbItemType[] = [
    {
        title: 'Proyectos',
        href: '/projects',
    },
    {
        title: 'Editar Proyecto',
        href: `/projects/${props.project.id}/edit`,
    },
];

const form = useForm({
    name: props.project.name,
});

const submit = () => {
    form.put(`/projects/${props.project.id}`);
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbItems">
        <Head title="Editar Proyecto" />

        <div class="flex flex-col gap-6 w-full py-4 px-10">
            <!-- <Heading
                title="Editar Proyecto"
                description="Actualiza la información del proyecto"
            /> -->

            <Card class="w-full">
                <CardHeader>
                    <CardTitle>Información del Proyecto</CardTitle>
                    <CardDescription>
                        Modifica el nombre del proyecto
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
                                {{ form.processing ? 'Actualizando...' : 'Actualizar Proyecto' }}
                            </Button>

                            <Button
                                type="button"
                                variant="outline"
                                @click="$inertia.visit('/projects')"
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
