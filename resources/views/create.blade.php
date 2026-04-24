@extends ('template')

@section('main')
    <main class="container my-5">
        <h2>Ajouter une compétence</h2>
        <form action="{{ route('web.competences.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="label_comp">Label :</label>
                <input type="text" class="form-control" id="label_comp" name="label_comp" required>
            </div>
            <div class="form-group">
                <label for="description_comp">Description :</label>
                <textarea class="form-control" id="description_comp" name="description_comp"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Ajouter</button>
            <a href="{{ route('web.competences.index') }}" class="btn btn-secondary">Retour</a>
        </form>
    </main>
@endsection
