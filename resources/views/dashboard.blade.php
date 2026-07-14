<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
    <div class="container py-5">

    <div class="row g-4">

        <div class="col-md-4">

            <div class="card border-0 shadow">

                <div class="card-body text-center">

                    <h3 class="text-success">
                        25
                    </h3>

                    <h6>
                        Appointments
                    </h6>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card border-0 shadow">

                <div class="card-body text-center">

                    <h3 class="text-warning">
                        5
                    </h3>

                    <h6>
                        Pending
                    </h6>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card border-0 shadow">

                <div class="card-body text-center">

                    <h3 class="text-success">
                        18
                    </h3>

                    <h6>
                        Completed
                    </h6>

                </div>

            </div>

        </div>

    </div>

</div>
</x-app-layout>
