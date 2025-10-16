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

interface Bloque {
    id: number;
    name: string;
}

interface User {
    id: number;
    name: string;
}

interface Props {
    bloques: Bloque[];
    users: User[];
}

const props = defineProps<Props>();

const breadcrumbItems: BreadcrumbItemType[] = [
    {
        title: 'Piezas',
        href: '/piezas',
    },
    {
        title: 'Crear Pieza',
        href: '/piezas/create',
    },
];

const form = useForm({
    name: '',
    bloque_id: '',
    user_id: '',
    peso_teorico: '',
    peso_real: '',
    estado: 'pendiente',
});

const submit = () => {
    form.post('/piezas', {
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbItems">
        <Head title="Crear Pieza" />

        <div class="flex flex-col gap-6 px-10 py-4">
            <Heading
                title="Crear Pieza"
                description="Completa el formulario para crear una nueva pieza"
            />

            <Card class="w-full">
                <CardHeader>
                    <CardTitle>Información de la Pieza</CardTitle>
                    <CardDescription>
                        Ingresa los datos de la pieza
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit" class="space-y-6">
                        <div class="grid gap-2">
                            <Label for="name">Nombre de la Pieza</Label>
                            <Input
                                id="name"
                                v-model="form.name"
                                type="text"
                                placeholder="Ej: Pieza A1"
                                required
                                autocomplete="off"
                            />
                            <InputError :message="form.errors.name" />
                        </div>

                        <div class="grid gap-2">
                            <Label for="bloque_id">Bloque</Label>
                            <Select
                                id="bloque_id"
                                v-model="form.bloque_id"
                                required
                            >
                                <option value="" disabled>
                                    Selecciona un bloque
                                </option>
                                <option
                                    v-for="bloque in bloques"
                                    :key="bloque.id"
                                    :value="bloque.id"
                                >
                                    {{ bloque.name }}
                                </option>
                            </Select>
                            <InputError :message="form.errors.bloque_id" />
                        </div>

                        <div class="grid gap-2">
                            <Label for="user_id"
                                >Usuario Asignado (Opcional)</Label
                            >
                            <Select id="user_id" v-model="form.user_id">
                                <option value="">Sin asignar</option>
                                <option
                                    v-for="user in users"
                                    :key="user.id"
                                    :value="user.id"
                                >
                                    {{ user.name }}
                                </option>
                            </Select>
                            <InputError :message="form.errors.user_id" />
                        </div>

                        <div class="grid gap-4">
                            <div class="grid gap-2">
                                <Label for="peso_teorico">Peso Teórico (kg)</Label>
                                <Input
                                    id="peso_teorico"
                                    v-model="form.peso_teorico"
                                    type="number"
                                    step="0.01"
                                    placeholder="0.00"
                                    required
                                    autocomplete="off"
                                />
                                <InputError
                                    :message="form.errors.peso_teorico"
                                />
                            </div>

                            
                        </div>

                        <div class="grid gap-2">
                            <Label for="estado">Estado</Label>
                            <Select
                                id="estado"
                                v-model="form.estado"
                                required
                            >
                                <option value="pendiente">Pendiente</option>
                                <option value="en_proceso">En Proceso</option>
                                <option value="completado">Completado</option>
                            </Select>
                            <InputError :message="form.errors.estado" />
                        </div>

                        <div class="flex items-center gap-4 flex-row-reverse justify-between">
                            <Button type="submit" :disabled="form.processing">
                                {{
                                    form.processing ? 'Creando...' : 'Crear Pieza'
                                }}
                            </Button>

                            <Button
                                type="button"
                                variant="outline"
                                @click="$inertia.visit('/piezas')"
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
