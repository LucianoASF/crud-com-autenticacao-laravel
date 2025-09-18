<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Lista de Produtos
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h1 class="text-2xl">Cadastre o produto!</h1>
                    <form action="/store" method="POST" class="flex flex-col gap-4">
                        @csrf

                        <label for="nome">Nome:</label>
                        <input type="text" name="nome" id="nome" value="{{ old('nome') }}"
                            class="border p-2 rounded">
                        @error('nome')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror

                        <label for="descricao">Descrição:</label>
                        <input type="text" name="descricao" id="descricao" value="{{ old('descricao') }}"
                            class="border p-2 rounded">
                        @error('descricao')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                        <label for="marca">Marca:</label>
                        <input type="text" name="marca" id="marca" value="{{ old('marca') }}"
                            class="border p-2 rounded">
                        @error('marca')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror

                        <label for="valor">Valor:</label>
                        <input type="text" name="valor" id="valor" value="{{ old('valor') }}"
                            class="border p-2 rounded">
                        @error('valor')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                        <div class="flex justify-start">
                            <input type="submit" value="Criar"
                                class="bg-black text-white rounded py-2 px-3 cursor-pointer">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
