<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import axios from 'axios';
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
import InputError from '@/components/InputError.vue';
import { Badge } from '@/components/ui/badge';

interface Project {
    id: number;
    name: string;
}

interface Bloque {
    id: number;
    name: string;
    code: string;
    project_id: number;
}

interface Pieza {
    id: number;
    name: string;
    bloque_id: number;
    peso_teorico: number;
    peso_real: number | null;
    estado: string;
}

interface Props {
    projects: Project[];
}

const props = defineProps<Props>();

// Estado del formulario
const selectedProjectId = ref<number | string>('');
const selectedBloqueId = ref<number | string>('');
const selectedPiezaId = ref<number | string>('');
const pesoReal = ref<number | string>('');
const errors = ref<Record<string, string>>({});
const isSubmitting = ref(false);
const successMessage = ref('');

// Listas para los selects anidados
const bloques = ref<Bloque[]>([]);
const piezas = ref<Pieza[]>([]);
const selectedPieza = ref<Pieza | null>(null);

// Computed para la diferencia de pesos
const diferenciaPesos = computed(() => {
    if (selectedPieza.value && pesoReal.value) {
        const pesoTeorico = selectedPieza.value.peso_teorico;
        const pesoRealNum =
            typeof pesoReal.value === 'string'
                ? parseFloat(pesoReal.value)
                : pesoReal.value;

        if (!isNaN(pesoRealNum)) {
            return (pesoRealNum - pesoTeorico).toFixed(2);
        }
    }
    return '0.00';
});

// Watch para cargar bloques cuando se selecciona un proyecto
watch(selectedProjectId, async (newProjectId) => {
    if (newProjectId) {
        try {
            const response = await axios.get(
                `/api/bloques-by-project/${newProjectId}`,
            );
            bloques.value = response.data;
            // Reset selecciones dependientes
            selectedBloqueId.value = '';
            selectedPiezaId.value = '';
            piezas.value = [];
            selectedPieza.value = null;
            pesoReal.value = '';
        } catch (error) {
            console.error('Error al cargar bloques:', error);
            bloques.value = [];
        }
    } else {
        bloques.value = [];
        selectedBloqueId.value = '';
        selectedPiezaId.value = '';
        piezas.value = [];
        selectedPieza.value = null;
        pesoReal.value = '';
    }
});

// Watch para cargar piezas pendientes cuando se selecciona un bloque
watch(selectedBloqueId, async (newBloqueId) => {
    if (newBloqueId) {
        try {
            const response = await axios.get(
                `/api/piezas-by-bloque/${newBloqueId}`,
            );
            piezas.value = response.data;
            // Reset selecciones dependientes
            selectedPiezaId.value = '';
            selectedPieza.value = null;
            pesoReal.value = '';
        } catch (error) {
            console.error('Error al cargar piezas:', error);
            piezas.value = [];
        }
    } else {
        piezas.value = [];
        selectedPiezaId.value = '';
        selectedPieza.value = null;
        pesoReal.value = '';
    }
});

// Watch para cargar peso teórico cuando se selecciona una pieza
watch(selectedPiezaId, (newPiezaId) => {
    if (newPiezaId) {
        const pieza = piezas.value.find((p) => p.id === Number(newPiezaId));
        if (pieza) {
            selectedPieza.value = pieza;
            pesoReal.value = '';
        }
    } else {
        selectedPieza.value = null;
        pesoReal.value = '';
    }
});

// Función para enviar el formulario
const submitForm = async () => {
    errors.value = {};
    successMessage.value = '';

    if (!selectedPiezaId.value) {
        errors.value.pieza_id = 'Debes seleccionar una pieza';
        return;
    }

    if (!pesoReal.value) {
        errors.value.peso_real = 'Debes ingresar el peso real';
        return;
    }

    isSubmitting.value = true;

    try {
        const response = await axios.post('/api/piezas/update-peso', {
            pieza_id: selectedPiezaId.value,
            peso_real: pesoReal.value,
        });

        successMessage.value = response.data.message;

        // Reset formulario
        selectedProjectId.value = '';
        selectedBloqueId.value = '';
        selectedPiezaId.value = '';
        pesoReal.value = '';
        bloques.value = [];
        piezas.value = [];
        selectedPieza.value = null;

        // Limpiar mensaje después de 3 segundos
        setTimeout(() => {
            successMessage.value = '';
        }, 3000);
    } catch (error: any) {
        if (error.response?.data?.errors) {
            errors.value = error.response.data.errors;
        } else {
            errors.value.general = 'Error al actualizar la pieza';
        }
    } finally {
        isSubmitting.value = false;
    }
};

const resetForm = () => {
    selectedProjectId.value = '';
    selectedBloqueId.value = '';
    selectedPiezaId.value = '';
    pesoReal.value = '';
    bloques.value = [];
    piezas.value = [];
    selectedPieza.value = null;
    errors.value = {};
    successMessage.value = '';
};
</script>

<template>
    <Card class="w-full">
        <CardHeader>
            <CardTitle>Formulario de Edición de Piezas</CardTitle>
            <CardDescription>
                Selecciona un proyecto, bloque y pieza pendiente para
                actualizar su peso real
            </CardDescription>
        </CardHeader>
        <CardContent>
            <!-- Mensaje de éxito -->
            <div v-if="successMessage"
                class="mb-6 rounded-md bg-green-50 p-4 text-sm text-green-800 dark:bg-green-900/20 dark:text-green-400">
                {{ successMessage }}
            </div>

            <!-- Error general -->
            <div v-if="errors.general"
                class="mb-6 rounded-md bg-red-50 p-4 text-sm text-red-800 dark:bg-red-900/20 dark:text-red-400">
                {{ errors.general }}
            </div>

            <form @submit.prevent="submitForm" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <!-- A. Selección de Proyecto -->
                <div class="grid gap-2">
                    <Label for="project">Proyecto</Label>
                    <Select id="project" v-model="selectedProjectId" required>
                        <option value="">Selecciona un proyecto</option>
                        <option v-for="project in projects" :key="project.id" :value="project.id">
                            {{ project.name }}
                        </option>
                    </Select>
                </div>

                <!-- A. Selección de Bloque (anidada) -->
                <div class="grid gap-2">
                    <Label for="bloque">Bloque</Label>
                    <Select id="bloque" v-model="selectedBloqueId" :disabled="!selectedProjectId || bloques.length === 0
                        " required>
                        <option value="">
                            {{
                                !selectedProjectId
                                    ? 'Primero selecciona un proyecto'
                                    : bloques.length === 0
                                        ? 'No hay bloques disponibles'
                                        : 'Selecciona un bloque'
                            }}
                        </option>
                        <option v-for="bloque in bloques" :key="bloque.id" :value="bloque.id">
                            {{ bloque.name }} - {{ bloque.code }}
                        </option>
                    </Select>
                </div>

                <!-- B y C. Selección de Pieza Pendiente -->
                <div class="grid gap-2">
                    <Label for="pieza">
                        Pieza
                        <Badge v-if="piezas.length > 0" variant="secondary" class="ml-2">
                            {{ piezas.length }} pendiente(s)
                        </Badge>
                    </Label>
                    <Select id="pieza" v-model="selectedPiezaId" :disabled="!selectedBloqueId || piezas.length === 0"
                        required>
                        <option value="">
                            {{
                                !selectedBloqueId
                                    ? 'Primero selecciona un bloque'
                                    : piezas.length === 0
                                        ? 'No hay piezas pendientes'
                                        : 'Selecciona una pieza'
                            }}
                        </option>
                        <option v-for="pieza in piezas" :key="pieza.id" :value="pieza.id">
                            {{ pieza.name }}
                        </option>
                    </Select>
                    <InputError :message="errors.pieza_id" />
                </div>

                <!-- B. Peso Teórico (No editable) -->
                <div class="grid gap-2">
                    <Label for="peso_teorico">Peso Teórico (kg)</Label>
                    <Input id="peso_teorico" :value="selectedPieza?.peso_teorico || ''" type="number" step="0.01"
                        disabled placeholder="Se cargará automáticamente" class="bg-muted" />
                </div>

                <!-- D. Peso Real (Editable) -->
                <div class="grid gap-2">
                    <Label for="peso_real">Peso Real (kg)</Label>
                    <Input id="peso_real" v-model="pesoReal" type="number" step="0.01" :disabled="!selectedPiezaId"
                        placeholder="Ingresa el peso real" required />
                    <InputError :message="errors.peso_real" />
                </div>

                <!-- E. Diferencia de Pesos (No editable) -->
                <div class="grid gap-2">
                    <Label for="diferencia">
                        Diferencia de Pesos (kg)
                        <span class="text-xs text-muted-foreground">
                            (Peso Real - Peso Teórico)
                        </span>
                    </Label>
                    <Input id="diferencia" :value="diferenciaPesos" type="text" disabled :class="[
                        'bg-muted font-semibold',
                        parseFloat(diferenciaPesos) > 0
                            ? 'text-red-600 dark:text-red-400'
                            : parseFloat(diferenciaPesos) < 0
                                ? 'text-green-600 dark:text-green-400'
                                : 'text-muted-foreground',
                    ]" />
                </div>

                <!-- Botones de acción -->
                <div class="flex items-center gap-4 justify-end col-span-1 md:col-span-2 lg:col-span-3">
                    <Button type="submit" :disabled="isSubmitting || !selectedPiezaId || !pesoReal
                        ">
                        {{
                            isSubmitting ? 'Guardando...' : 'Guardar Peso Real'
                        }}
                    </Button>

                    <Button type="button" variant="outline" @click="resetForm" :disabled="isSubmitting">
                        Limpiar Formulario
                    </Button>
                </div>
            </form>
        </CardContent>
    </Card>
</template>
