
@extends('base')

@section('title', $appointment->exists? 'Editer le Rendez-vous' : 'Ajouter un Rendez-vous')

@section('content')
    <h1>@yield('title')</h1>
    <form action="{{route($appointment->exists ? 'admin.appointments.update' : 'admin.appointments.store', $appointment)}}" method="post">
        @csrf
        @method($appointment->exists ? 'put' : 'post')
        <div class="row d-flex flex-column align-items-center justify-content-center">
            <div class="col-12 col-lg-6 mb-3">
                <label class="form-label">Appointment Date</label>
                <input type="text" id="appointment_date" name="date" class="form-control" placeholder="Select a date">
            </div>
            <div class="col-12 col-lg-6 mb-3">
                <label class="form-label">Veuillez sélectionner une heure</label>
                <input type="text" id="appointment_time" name="time" class="form-control" placeholder="Select a time">
            </div>
            <div class="col-12 col-lg-6 mb-3">
                <label class="form-label">Votre adresse</label>
                <input type="text" id="address" name="address" class="form-control" placeholder="Ex: Dakar, Senegal">
            </div>
            <div class="col-12 col-lg-6 mt-3">
            <button class="btn btn-primary">
                @if ($appointment->exists)
                Modifier
                @else
                Créer
                @endif
            </button>
            </div>
        </div>
    </form>

    <script>

    flatpickr("#appointment_date", {dateFormat: "Y-m-d",minDate: "today",disable: @json($disabledDates),});

    flatpickr("#appointment_time", { enableTime: true, noCalendar: true, dateFormat: "H:i", time_24hr: true, minuteIncrement: 30});

    navigator.geolocation.getCurrentPosition((position) => {

        console.log("position.coords.latitude: " + position.coords.latitude);

        console.log("position.coords.longitude: " + position.coords.longitude);

    });

</script>
@endsection