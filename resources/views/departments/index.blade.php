<x-app-layout>

    <div class="container py-4">

        <div class="d-flex justify-content-between mb-4">
            <h2>Departments</h2>

            <a href="/departments/create" class="btn btn-primary">
                Add Department
            </a>
            
        </div>

        <table class="table table-bordered">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                </tr>
            </thead>

            <tbody>

                @foreach($departments as $department)

                <tr>
                    <td>{{ $department->id }}</td>
                    <td>{{ $department->name }}</td>
                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</x-app-layout>
