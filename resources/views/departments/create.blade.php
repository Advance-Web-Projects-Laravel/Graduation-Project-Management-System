<x-app-layout>

    <div class="container py-4">

        <h2 class="mb-4">
            Add Department
        </h2>

        <form action="/departments" method="POST">

            @csrf

            <div class="mb-3">

                <label class="form-label">
                    Department Name
                </label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    required>

            </div>

            <button
                type="submit"
                class="btn btn-primary">

                Save Department

            </button>

        </form>

    </div>

</x-app-layout>
