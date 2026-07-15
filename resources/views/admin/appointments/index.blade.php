
@extends('base')
@section('title')

@section('content')
    <style>
        body {
            background-color: #F2F2F2;
        }
    </style>
    @php
        if (Auth::user()->role == "doctor"){
            $titre = "Docteur";
        }else{
            $titre = "Patient";
        }
    @endphp
    <a href="{{ route('admin.appointments.create') }}" class="btn btn-outline-success col-4 m-3">Ajouter un rendez-vous</a>
    <div class="card shadow">
    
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
                        <th scope="col">{{ $titre }}</th>
                        <th scope="col">Date</th>
                        <th scope="col">Heure</th>
                        <th scope="col">Status</th>
                        <th></th>
                        <th scope="col">Actions</th>
                        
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
                <td>
                    <a href="{{ route('admin.appointments.edit', $appointment->id) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
                    <a href="{{ route('admin.appointments.show', $appointment->id) }}" class="btn btn-sm btn-outline-primary">Voir</a>
                    <form action="{{ route('admin.appointments.destroy', $appointment->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce rendez-vous ?')">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>   
    </div>     
    {{ $appointments->links() }}

@endsection