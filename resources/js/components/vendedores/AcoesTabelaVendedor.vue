<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogTrigger } from '../ui/dialog';
import vendedores from '@/routes/vendedores';
import { toast } from 'vue-sonner';

const props = defineProps<{
    vendedor: Record<string, any>;
}>();
const vendedor = props.vendedor;

function removeVendedor() {
    router.delete(vendedores.remove(vendedor.id_vendedor), {
        onSuccess: () => {
            console.log('success');
            toast.success('Vendedor removido com sucesso!');
        },
        onError: (errors) => {
            console.error(errors);
            toast.error('Erro ao remover o vendedor.');
        }
    });
}



</script>

<template>


    <div class="flex gap-2">
    <Link :href="vendedores.persistir(vendedor.id_vendedor)">
        <Button class="bg-amber-700 hover:bg-amber-800
            dark:bg-amber-600 dark:hover:bg-amber-700
            text-white
            cursor-pointer
            transition-all duration-200
            active:scale-100 active:opacity-90">
            Editar Vendedor
        </Button>
    </Link>

    <Dialog>
        <DialogTrigger>
            <Button class="bg-rose-700 hover:bg-rose-800
            dark:bg-rose-600 dark:hover:bg-rose-700
            text-white
            cursor-pointer
            transition-all duration-200
            active:scale-95 active:opacity-90">                             
            <span>Remover</span>
        </Button>
    </DialogTrigger>
    <DialogContent>
        <span>
            Tem certeza que deseja remover o vendedor:
        <br/>
        {{ vendedor.user.nome }}
        </span>
        <div class="flex justify-end gap-2">
            <Button @click.prevent="removeVendedor()" class="bg-rose-700 hover:bg-rose-800
            dark:bg-rose-600 dark:hover:bg-rose-700
            text-white
            cursor-pointer
            transition-all duration-200
            active:scale-95 active:opacity-90">
                Remover Vendedor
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