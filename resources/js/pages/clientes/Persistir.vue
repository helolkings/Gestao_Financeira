<script setup lang="ts">
import { Form, Head, router, useForm, usePage } from '@inertiajs/vue3';
//import { vMaska } from 'maska/vue';
import { onMounted } from 'vue';
//import { toast } from 'vue-sonner';

import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Separator } from '@/components/ui/separator';
import AppLayout from '@/layouts/AppLayout.vue';
import vendedores from '@/routes/vendedores';
import clientes from '@/routes/clientes';
import { toast } from 'vue-sonner';

const page = usePage();
const props = page.props as unknown as {
    cliente?: Record<string, any>;
    idCliente: number | null;
};

const cliente = props.cliente;
const idCliente = props.idCliente;

// checa explicitamente null/undefined e mostra erro

onMounted(() => {
    if (props.idCliente != null && !cliente) {
        router.visit(clientes.listar().url);
    }
});
console.log(cliente);
const form = useForm({
    id_cliente: idCliente ?? null,
    nome: cliente?.user?.nome ?? '',
    email: cliente?.user?.email ?? '',
    cep: cliente?.endereco?.cep ?? '',
    rua: cliente?.endereco?.rua ?? '',
    numero: cliente?.endereco?.numero ?? '',
    complemento: cliente?.endereco?.complemento ?? '',
    bairro: cliente?.endereco?.bairro ?? '',
    cidade: cliente?.endereco?.cidade ?? '',
    estado: cliente?.endereco?.estado ?? '',

});

function viaCepLookup(cep: string) {
    cep = cep.replace(/\D/g, ''); // Remove non-digit characters
    fetch(`https://viacep.com.br/ws/${cep}/json/`)
        .then((response) => response.json())
        .then((data) => {
            form.rua = data.logradouro || '';
            form.bairro = data.bairro || '';
            form.cidade = data.localidade || '';
            form.estado = data.uf || '';
        })
        .catch((error) => {
            console.error('Erro ao buscar CEP:', error);
        });
}

function submit() {
    if (idCliente !== null) {

        form.put(clientes.update(idCliente).url, {
            onSuccess: () => {

                toast.success('Cliente editado com sucesso');
            },
            onError: () => {

                toast.error('Erro ao editar cliente')
            },
        });

        return;
    }

    form.post(clientes.create().url, {
        onSuccess: () => {

            toast.success('Cliente criado com sucesso');
        },
        onError: () => {

            toast.error('Erro ao criar cliente')
        },
    });
}
</script>

<template>
    <Head title="Cliente" />

    <AppLayout>
        <div
            class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <Heading title="Cliente" description="Criar Cliente" />
            <div class="md:grid-cols 4 grid-cols-1">
                <div
                    class="relative min-h-screen flex-1 rounded-xl border border-sidebar-border/70 p-4 md:min-h-min dark:border-sidebar-border">
                    <Form @submit.prevent="submit">
                        <Heading title="Informações pessoais" />

                        <div class="mb-4 grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div class="grid gap-2">
                                <Label for="nome">Nome</Label>
                                <Input
                                    v-model="form.nome"
                                    id="nome"
                                    type="text"
                                    autofocus :tabindex="1"
                                    autocomplete="nome"
                                    name="nome"
                                    placeholder="Nome Completo"/>

                                <InputError :message="form.errors.nome" />
            
                            </div>

                            <div class="grid gap-2">
                                <Label for="email">Email</Label>
                                <Input
                                    v-model="form.email"
                                    id="email"
                                    type="email"
                                    :tabindex="2"
                                    autocomplete="email"
                                    name="email"
                                    placeholder="email@exemplo.com"/>

                                <InputError :message="form.errors.email" />

                            </div>
                        </div>      

                        <Separator />
                        <Heading title="Endereço" class="mt-4" />
                        <div
                            class="mt-4 mb-4 grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div class="grid gap-2">
                                <Label for="cep">CEP</Label>

                                 <Input
                                    @blur="viaCepLookup(form.cep)"
                                    v-model="form.cep"
                                    id="cep"
                                    type="text"
                                    :tabindex="2"
                                    autocomplete="cep"
                                    name="cep"
                                    placeholder="Insira seu CEP"
                                    v-maska="'#####-###'"/> 
                                
                                 <InputError :message="form.errors.cep" /> 

                            </div>

                            <div class="grid gap-2">
                                <Label for="rua">Rua</Label>
                                <Input
                                    v-model="form.rua"
                                    id="rua"
                                    type="text"
                                    :tabindex="2"
                                    autocomplete="rua"
                                    name="rua"
                                    placeholder="Insira sua Rua" />
                               
                                <InputError :message="form.errors.rua" />

                            </div>

                            <div class="grid gap-2">
                                <Label for="numero">Número</Label>
                                <Input
                                    v-model="form.numero"
                                    id="numero"
                                    type="text"
                                    :tabindex="2"
                                    autocomplete="numero"
                                    name="numero"
                                    placeholder="Insira seu Número"/>
                                
                                <InputError :message="form.errors.numero" />

                            </div>

                            <div class="grid gap-2">
                                <Label for="complemento">Complemento</Label>
                                <Input
                                    v-model="form.complemento"
                                    id="complemento"
                                    type="text"
                                    :tabindex="2"
                                    autocomplete="complemento"
                                    name="complemento"
                                    placeholder="Insira sua complemento"
                                />
                                <InputError
                                    :message="form.errors.complemento"
                                />
                            </div>

                            <div class="grid gap-2">
                                <Label for="bairro">Bairro</Label>
                                <Input
                                    v-model="form.bairro"
                                    id="bairro"
                                    type="text"
                                    :tabindex="2"
                                    autocomplete="bairro"
                                    name="bairro"
                                    placeholder="Insira seu Bairro"/>
                                
                                <InputError :message="form.errors.bairro" />

                            </div>

                            <div class="grid gap-2">
                                <Label for="cidade">Cidade</Label>
                                <Input
                                    v-model="form.cidade"
                                    id="cidade"
                                    type="text"
                                    :tabindex="2"
                                    autocomplete="cidade"
                                    name="cidade"
                                    placeholder="Insira sua Cidade"/>
                                
                                <InputError :message="form.errors.cidade" />

                            </div>

                            <div class="grid gap-2">
                                <Label for="estado">Estado</Label>
                                <Input
                                    v-model="form.estado"
                                    id="estado"
                                    type="text"
                                    :tabindex="2"
                                    autocomplete="estado"
                                    name="estado"
                                    placeholder="Insira seu Estado"/>
                                
                                <InputError :message="form.errors.estado" />

                            </div>
                        </div>

                        <div class="mt-4 grid grid-cols-1 gap-6 md:grid-cols-5">
                            <Button type="submit" class="mt-2 w-full
                                                        bg-teal-700 hover:bg-teal-800
                                                        dark:bg-teal-600 dark:hover:bg-teal-700
                                                        text-white
                                                        cursor-pointer
                                                        transition-all duration-200
                                                        active:scale-90"> 
                                                        Salvar Cliente
                                                    </Button> 
                            <!-- <Button
                                type="submit"
                                class="mt-2 w-full bg-black dark:bg-white hover:bg-accent/90"
                                tabindex="5"
                                data-test="register-user-button">
                                Salvar Cliente
                            </Button> -->

                        </div>
                    </Form>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped></style>