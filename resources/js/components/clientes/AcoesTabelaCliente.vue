<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogTrigger, DialogClose } from '@/components/ui/dialog';
import clientes from '@/routes/clientes';
import { toast } from 'vue-sonner';

const props = defineProps<{
    cliente: Record<string, any>;
}>();
const cliente = props.cliente;

function removeCliente() {
    router.delete(clientes.remove(cliente.id), {
        onSuccess: () => {
            console.log('success');
            toast.success('Cliente removido com sucesso!');
        },
        onError: (errors) => {
            console.error(errors);
            toast.error('Erro ao remover o Cliente.');
        }
    });
}



</script>

<template>


    <div class="flex gap-2">
    <Link :href="clientes.persistir(cliente.id)">
        <Button class="bg-amber-700 hover:bg-amber-800
            dark:bg-amber-600 dark:hover:bg-amber-700
            text-white
            cursor-pointer
            transition-all duration-200
            active:scale-100 active:opacity-90">
            Editar Cliente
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
            Tem certeza que deseja remover o cliente:
        <br/>
        {{ cliente.nome }}
        </span>
        <div class="flex justify-end gap-2">
            <Button @click.prevent="removeCliente()" class="bg-rose-700 hover:bg-rose-800
            dark:bg-rose-600 dark:hover:bg-rose-700
            text-white
            cursor-pointer
            transition-all duration-200
            active:scale-95 active:opacity-90">
                Remover Cliente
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