<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/AppLayout.vue';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table'
import clientes from '@/routes/clientes';
import { computed } from 'vue';
import { icons, Plus } from 'lucide-vue-next';
import AcoesTabelaCliente from '@/components/clientes/AcoesTabelaCliente.vue';

type Cliente = Record<string, any>;
const page = usePage();
const clientesList = computed<Cliente[]>(()=> {
    return page.props.clientes ?? [];
});
console.log(clientesList);


</script>
<template>

    <Head title="Cliente" />
    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <Heading title="Clientes" description="Lista de Clientes" />
            <div class="md:grid-cols 4 grid-cols-1">
                <Link :href="clientes.persistir()">
                    <Button class="bg-black dark:bg-white cursor-pointer hover:bg-accent/90">
                       <Plus/>
                    <Icon name="plus"/> Criar Novo Cliente
                    </Button>
                </Link>
            </div>
            <div
                class="relative min-h-screen flex-1 rounded-xl border border-sidebar-border/70 p-4 md:min-h-min dark:border-sidebar-border">

                <Table v-if="clientesList.length > 0">
                    <TableHeader>
                        <TableRow>
                            <TableHead> Nome </TableHead>
                            <TableHead>Email</TableHead>
                            <TableHead> Ações </TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-for="cliente in clientesList" :key="cliente.id">
                            <TableCell> {{ cliente.nome }} </TableCell>
                            <TableCell> {{ cliente.email }} </TableCell>
                            <TableCell>
                               <AcoesTabelaCliente :cliente="cliente" />
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>

                <!-- <div class="flex h-full w-full flex-col items-center justify-center gap-4">
                    <Icon name="users" class="h-16 w-16 text-muted-foreground" />
                    <p class="text-center text-muted-foreground">
                        Nenhum Cliente encontrado.
                    </p>
                </div> -->
            </div>
        </div>
    </AppLayout>
</template>
