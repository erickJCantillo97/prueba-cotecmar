<script setup lang="ts">
import { computed } from 'vue';
import { Bar } from 'vue-chartjs';
import {
    Chart as ChartJS,
    Title,
    Tooltip,
    Legend,
    BarElement,
    CategoryScale,
    LinearScale,
    type ChartData,
    type ChartOptions,
} from 'chart.js';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';

// Registrar componentes de Chart.js
ChartJS.register(Title, Tooltip, Legend, BarElement, CategoryScale, LinearScale);

interface Dataset {
    label: string;
    data: number[];
    backgroundColor: string;
    borderColor: string;
    borderWidth: number;
}

interface ChartDataProp {
    labels: string[];
    datasets: Dataset[];
}

interface Props {
    chartData: ChartDataProp;
}

const props = defineProps<Props>();

// Configurar datos del gráfico
const data = computed<ChartData<'bar'>>(() => ({
    labels: props.chartData.labels,
    datasets: props.chartData.datasets,
}));

// Configurar opciones del gráfico
const options = computed<ChartOptions<'bar'>>(() => ({
    responsive: true,
    maintainAspectRatio: true,
    aspectRatio: 2,
    plugins: {
        legend: {
            position: 'top',
        },
        title: {
            display: false,
        },
        tooltip: {
            callbacks: {
                label: function (context) {
                    const label = context.dataset.label || '';
                    const value = context.parsed.y;
                    return `${label}: ${value} pieza${value !== 1 ? 's' : ''}`;
                },
            },
        },
    },
    scales: {
        x: {
            stacked: false,
            grid: {
                display: false,
            },
        },
        y: {
            stacked: false,
            beginAtZero: true,
            ticks: {
                stepSize: 1,
                precision: 0,
            },
            title: {
                display: true,
                text: 'Cantidad de Piezas',
            },
        },
    },
}));
</script>

<template>
    <Card>
        <CardHeader>
            <CardTitle>Gráfico de Estado de Piezas por Proyecto</CardTitle>
            <CardDescription>
                Comparación de piezas pendientes, en proceso y completadas
            </CardDescription>
        </CardHeader>
        <CardContent>
            <div v-if="chartData.labels.length === 0" class="text-center py-8 text-muted-foreground">
                No hay datos disponibles para mostrar
            </div>
            <div v-else class="w-full">
                <Bar :data="data" :options="options" />
            </div>
        </CardContent>
    </Card>
</template>
