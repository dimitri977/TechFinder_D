@extends('template')

@section('main')
    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h2 class="mb-4">Modifier la competence</h2>

                        <form action="{{ route('web.competences.update', $competence->code_comp) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="label_comp" class="form-label">Label</label>
                                <input
                                    type="text"
                                    id="label_comp"
                                    name="label_comp"
                                    class="form-control"
                                    value="{{ old('label_comp', $competence->label_comp) }}"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label for="description_comp" class="form-label">Description</label>
                                <textarea
                                    id="description_comp"
                                    name="description_comp"
                                    class="form-control"
                                    rows="4"
                                    required
                                >{{ old('description_comp', $competence->description_comp) }}</textarea>
                            </div>

                            <div class="d-flex gap-2">
                                <a href="{{ route('web.competences.index') }}" class="btn btn-secondary">Retour</a>
                                <button type="submit" class="btn btn-primary">Enregistrer</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
