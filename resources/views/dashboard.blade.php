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
        <div class="container">
    
        <div class="card shadow">
    <a href="{{ route('admin.appointments.create') }}" class="btn btn-outline-success col-4 m-3"><span class="fs-3">Ajouter un rendez-vous</span></a>
    
            <div class="card-header bg-success text-white">
                <h1>Liste des rendez-vous</h1>
            </div>
   
            @error('error')
                <div class="alert alert-danger">
                    <ul class="my-0">
                        <li>{{ $error}}</li>
                    </ul>
                </div>
            @enderror
            <div class="card-body table-responsive">
            
            <table class="table table-hover">
                
                <thead>
                    
                    <tr>
                        <th scope="col">Patient</th>
                        <th scope="col">Date</th>
                        <th scope="col">Heure</th>
                        <th scope="col">Status</th>
                        <th></th>
                        @if (Auth::user()->role !=  'user')
                            <th scope="col">Actions</th>
                        @endif
                        
                    </tr>
                </thead>        
                @foreach ($appointments as $appointment)
                    <td>{{ $appointment->user->name }}</td>
                    <td>{{ $appointment->date }}</td>
                    <td>{{ $appointment->time }}</td>
                    <td>
                        @if($appointment->status == 'pending')
                            <span class="badge bg-warning text-dark">En attente</span>
                        @elseif($appointment->status == 'accepted')
                            <span class="badge bg-success">Accepté</span>
                        @elseif($appointment->status == 'cancelled')
                            <span class="badge bg-danger">Annulé</span>
                        @elseif($appointment->status == 'completed')
                            <span class="badge bg-primary">Terminé</span>
                        @elseif($appointment->status == 'rejected')
                            <span class="badge bg-danger">Rejeté</span>
                        @endif
                    </td>
                    <td></td>
                    @if (Auth::user()->role !=  'user')
                        <td>
                            <a href="{{ route('admin.appointments.edit', $appointment->id) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
                            <a href="{{ route('admin.appointments.show', $appointment->id) }}" class="btn btn-sm btn-outline-primary">Voir</a>
                            <form action="{{ route('admin.appointments.destroy', $appointment->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce rendez-vous ?')">Supprimer</button>
                            </form>
                        </td>
                    @endif
                </tr>
                @endforeach
            </table>   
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
