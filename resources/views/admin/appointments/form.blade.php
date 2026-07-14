
@extends('base')

@section('title', $appointment->exists? 'Editer le Rendez-vous' : 'Ajouter un Rendez-vous')

@section('content')
    <h1>@yield('title')</h1>
    <form id="appointmentForm" action="{{route($appointment->exists ? 'admin.appointments.update' : 'admin.appointments.store', $appointment)}}" method="post">
        @csrf
        @method($appointment->exists ? 'put' : 'post')
            <input type="hidden" name="latitude" id="latitude">

            <input type="hidden" name="longitude" id="longitude">
        <div class="row d-flex flex-column align-items-center justify-content-center">
            <div class="col-12 col-lg-6 mb-3">
                <label class="form-label">Appointment Date</label>
                <input type="text" id="appointment_date" name="date" class="form-control" placeholder="Select a date" value="{{ $appointment->date }}">
            </div>
            <div class="col-12 col-lg-6 mb-3">
                <label class="form-label">Veuillez sélectionner une heure</label>
                <input type="text" id="appointment_time" name="time" class="form-control" placeholder="Select a time" value="{{ $appointment->time }}">
            </div>
            <div class="col-12 col-lg-6 mb-3">
                <label class="form-label">Votre adresse</label>
                <input type="text" id="address" name="address" class="form-control" placeholder="Ex: Dakar, Senegal" value="{{ $appointment->address }}">
            </div>
            @if (Auth::user()->role == "doctor" && $appointment->exists)
                 <div class="col-12 col-lg-6 mb-3">
                    @include('shared.selectStatus', ['class' => '', 'name' => 'status', 'label' => 'Statut', 'value' => $statuses, 'disabled' => true, 'multiple' => false])
                </div>
            @endif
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

    document.getElementById('appointmentForm').addEventListener('submit', function (e) {
    e.preventDefault();

    if (!navigator.geolocation) {
        alert('Geolocation is not supported by your browser.');
        return;
    }

    navigator.geolocation.getCurrentPosition(
        function (position) {

            document.getElementById('latitude').value = position.coords.latitude;
            document.getElementById('longitude').value = position.coords.longitude;

            // Submit the form after adding the coordinates
            document.getElementById('appointmentForm').submit();
        },
        function (error) {
            alert('Unable to retrieve your location.');
            console.error(error);
        }
    );
});

</script>
@endsection