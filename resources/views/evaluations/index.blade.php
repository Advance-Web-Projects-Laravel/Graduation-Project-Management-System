<x-app-layout>

    <div class="container py-4">
    
    <h2>Evaluations</h2>
    
    <a href="/evaluations/create"
    class="btn btn-primary mb-3">
    Add Evaluation
    </a>
    
    <table class="table table-bordered">
    
    <tr>
    <th>ID</th>
    <th>Evaluator</th>
    <th>Score</th>
    </tr>
    
    @foreach($evaluations as $evaluation)
    
    <tr>
    <td>{{ $evaluation->id }}</td>
    <td>{{ $evaluation->evaluator }}</td>
    <td>{{ $evaluation->score }}</td>
    </tr>
    
    @endforeach
    
    </table>
    
    </div>
    
    </x-app-layout>
    