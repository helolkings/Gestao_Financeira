      <script setup lang="ts">
    import { Head, Link } from '@inertiajs/vue3';
    import Heading from '@/components/Heading.vue';
    import { Button } from '@/components/ui/button';
    import AppLayout from '@/layouts/AppLayout.vue';
    import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table'
    import ButtonCriarProduto from '@/components/produtos/ButtonCriarProduto.vue';
    import { Helper } from '@/utils/Helper';
    import AcoesTabelaProduto from '@/components/produtos/AcoesTabelaProduto.vue';


</script>
<template>

    <Head title="Produtos" />
    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <Heading title="Produtos" description="Lista de Produtos" />
            <div class="md:grid-cols-4 grid-cols-1">
                <ButtonCriarProduto :produto="produto" />
            </div>

            <div
                class="relative min-h-screen flex-1 rounded-xl border border-sidebar-border/70 p-4 md:min-h-min dark:border-sidebar-border">

                <Table v-if="produtosList.length > 0">
                    <TableHeader>
                        <TableRow>
                            <TableHead class="w-[70%]"> Nome </TableHead>
                            <TableHead class=""> Preço </TableHead>

                            <TableHead> Ação </TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-for="produto in produtosList" :key="produto.id">
                            <TableCell>{{ produto.nome ?? '-' }}</TableCell>
                            <TableCell>
                                R$ {{ Helper.formatarValorMonetarioPtBr(produto.preco) ?? '-' }}
                            </TableCell>
                            <TableCell>
                                <AcoesTabelaProduto :produto="produto" />
                            </TableCell>
                            <TableCell>
                                <div class="flex gap-2">
                                    <Button class="bg-amber-700 hover:bg-amber-800
                                    dark:bg-amber-600 dark:hover:bg-amber-700
                                    text-white
                                    cursor-pointer
                                    transition-all duration-200
                                    active:scale-100 active:opacity-90">
                                        <Pencil />
                                        <Icon name="pencil" /> Editar
                                    </Button>
                                    <Button class="bg-rose-700 hover:bg-rose-800
                                    dark:bg-rose-600 dark:hover:bg-rose-700
                                    text-white
                                    cursor-pointer
                                    transition-all duration-200
                                    active:scale-95 active:opacity-90">
                                        <Trash2 />
                                        <Icon name="trash-2" /> Remover
                                    </Button>
                                </div>
                                <!-- <Button class="bg-black dark:bg-white hover:bg-accent/90">
                                    <Icon name="plus" />Remover
                                </Button> -->
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
                <!-- <div class="flex h-full w-full flex-col items-center justify-center gap-4">
                    <Icon name="users" class="h-16 w-16 text-muted-foreground" />
                    <p class="text-center text-muted-foreground">
                        Nenhum vendedor encontrado.
                    </p>
                </div> -->
            </div>
        </div>
    </AppLayout>
</template>
