<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minha Loja</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 py-10">

    <div class="max-w-4xl mx-auto bg-white shadow-lg rounded-lg p-6">
        
        <div class="flex justify-between items-center border-b pb-4 mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Produtos</h1>
            <a href="{{ route('produtos.create') }}" class="bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-4 rounded-md transition duration-300">
                + Adicionar Novo
            </a>
        </div>

        <div class="grid grid-cols-1 gap-4">
            @foreach($produtos as $produto)
                <div class="flex items-center justify-between p-4 border rounded-lg hover:bg-gray-50 transition shadow-sm">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-700">{{ $produto->nome }}</h2>
                        <p class="text-blue-600 font-bold text-lg">R$ {{ number_format($produto->preco, 2, ',', '.') }}</p>
                    </div>

                    <div class="flex gap-3">
                        <a href="{{ route('produtos.edit', $produto->id) }}" 
                            class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md font-medium transition shadow">
                                Editar
                        </a>

                        <form action="{{ route('produtos.destroy', $produto->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    onclick="return confirm('Deseja mesmo excluir este produto?')"
                                    class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-md font-medium transition shadow">
                                Excluir
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach

            @if($produtos->isEmpty())
                <div class="text-center py-10">
                    <p class="text-gray-500 text-xl font-medium">Nenhum produto cadastrado ainda. 🛒</p>
                </div>
            @endif
        </div>

    </div>

</body>
</html>