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

interface Pieza {
    id: number;
    name: string;
    bloque_id: number;
    bloque: Bloque;
    user_id: number | null;
    user: User | null;
    peso_teorico: number;
    peso_real: number | null;
    estado: string;
    created_at: string;
    updated_at: string;
}

interface Props {
    pieza: Pieza;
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
        title: 'Editar Pieza',
        href: `/piezas/${props.pieza.id}/edit`,
    },
];

const form = useForm({
    name: props.pieza.name,
    bloque_id: props.pieza.bloque_id,
    user_id: props.pieza.user_id || '',
    peso_teorico: props.pieza.peso_teorico,
    peso_real: props.pieza.peso_real || '',
    estado: props.pieza.estado,
});

const submit = () => {
    form.put(`/piezas/${props.pieza.id}`);
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbItems">
        <Head title="Editar Pieza" />

        <div class="flex flex-col gap-6 px-10 py-4">
            <Heading
                title="Editar Pieza"
                description="Actualiza la información de la pieza"
            />

            <Card class="w-full">
                <CardHeader>
                    <CardTitle>Información de la Pieza</CardTitle>
                    <CardDescription>
                        Modifica los datos de la pieza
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

                        <div class="grid gap-4 md:grid-cols-2">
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

                            <div class="grid gap-2">
                                <Label for="peso_real"
                                    >Peso Real (kg) (Opcional)</Label
                                >
                                <Input
                                    id="peso_real"
                                    v-model="form.peso_real"
                                    type="number"
                                    step="0.01"
                                    placeholder="0.00"
                                    autocomplete="off"
                                />
                                <InputError :message="form.errors.peso_real" />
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
                                    form.processing
                                        ? 'Actualizando...'
                                        : 'Actualizar Pieza'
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
