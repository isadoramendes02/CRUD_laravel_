<form action="{{ route('produtos.update', $produto->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="nome" value="{{ $produto->nome }}">
    <input type="text" name="preco" value="{{ $produto->preco }}">

    <button type="submit">Atualizar</button>
</form>