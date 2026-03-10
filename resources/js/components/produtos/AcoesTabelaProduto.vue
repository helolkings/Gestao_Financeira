<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogTrigger } from '../ui/dialog';
import { toast } from 'vue-sonner';
import produtos from '@/routes/produtos';

const props = defineProps<{
    produto: Record<string, any>;
}>();
const produto = props.produto;

function removeProduto() {
    router.delete(produtos.remove(produto.id), {
        onSuccess: () => {
            console.log('success');
            toast.success('Produto removido com sucesso!');
        },
        onError: (errors) => {
            console.error(errors);
            toast.error('Erro ao remover o produto.');
        }
    });
}



</script>

<template>


    <div class="flex gap-2">
    <Dialog>
        <DialogTrigger>
            <Button class="bg-rose-700 hover:bg-rose-800
            dark:bg-rose-600 dark:hover:bg-rose-700
            text-white
            cursor-pointer
            transition-all duration-200
            active:scale-95 active:opacity-90">                             
            <Trash/>
            <span>Remover</span>
        </Button>
    </DialogTrigger>
    <DialogContent>
        <span>
            Tem certeza que deseja remover o produto:
        <br/>
        {{ produto.nome }}
        </span>
        <div class="flex justify-end gap-2">
            <ButtonCriarProduto/>
            <!-- @click.prevent="removeProduto -->
            <Button " class="bg-rose-700 hover:bg-rose-800
            dark:bg-rose-600 dark:hover:bg-rose-700
            text-white
            cursor-pointer
            transition-all duration-200
            active:scale-95 active:opacity-90">
                Remover Produto
            </Button>
           <DialogClose>
            <Button class="bg-amber-700 hover:bg-amber-800
            dark:bg-amber-600 dark:hover:bg-amber-700
            text-white
            cursor-pointer
            transition-all duration-200
            active:scale-100 active:opacity-90">
                Cancelar

            </Button>
        </DialogClose>
        </div>
    </DialogContent>
</Dialog>
</div>
</template>

<style scoped></style>