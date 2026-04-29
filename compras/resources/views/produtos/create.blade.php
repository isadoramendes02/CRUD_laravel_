<form action="{{ route('produtos.store') }}" method="POST">
    @csrf
    <input type="text" name="nome" placeholder="Nome">
    <input type="text" name="preco" placeholder="Preço">
    <button type="submit">Salvar</button>
</form>