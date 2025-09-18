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
                    <table class="border">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th>Descrição</th>
                                <th>Marca</th>
                                <th>valor</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($produtos as $produto)
                                <tr class="border">
                                    <td class="p-5">{{ $produto['id'] }}</td>
                                    <td>{{ $produto['nome'] }}</td>
                                    <td>{{ $produto['descricao'] }}</td>
                                    <td>{{ $produto['marca'] }}</td>
                                    <td>{{ $produto['valor'] }}</td>
                                    <td class="flex gap-1 items-center p-5">
                                        <a href="/edit/{{ $produto['id'] }}" class="py-2 px-3 bg-green-500">Editar</a>
                                        <form action="/destroy/{{ $produto['id'] }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button class="py-2 px-3 bg-red-500">Excluir</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                Nenhum produto cadastrado
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
