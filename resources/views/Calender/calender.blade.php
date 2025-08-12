@extends('layouts.app')

@section('styles')
<!-- ✅ Only use one working version of FullCalendar CSS -->
<link href="https://unpkg.com/@fullcalendar/core@6.1.8/main.min.css" rel="stylesheet" />
<link href="https://unpkg.com/@fullcalendar/daygrid@6.1.8/main.min.css" rel="stylesheet" />
<link href="https://unpkg.com/@fullcalendar/timegrid@6.1.8/main.min.css" rel="stylesheet" />
@endsection

@section('content')
<div class="container py-4">
    <h4 class="mb-4">📅 Task Calendar</h4>
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div id="calendar"></div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- ✅ FullCalendar JS (match the views used above) -->
<script src="https://unpkg.com/@fullcalendar/core@6.1.8/main.min.js"></script>
<script src="https://unpkg.com/@fullcalendar/daygrid@6.1.8/main.min.js"></script>
<script src="https://unpkg.com/@fullcalendar/timegrid@6.1.8/main.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var calendarEl = document.getElementById('calendar');

        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            height: 'auto',
            events: [
                { title: 'All Day Event', start: '2025-07-16' },
                { title: 'Long Event', start: '2025-07-20', end: '2025-07-22' },
                { title: 'Conference', start: '2025-07-25', end: '2025-07-27' },
                { title: 'Meeting', start: '2025-07-28T10:30:00' },
                { title: 'Lunch', start: '2025-07-28T12:00:00' },
                { title: 'Birthday Party', start: '2025-07-29T07:00:00' }
            ]
        });

        calendar.render();
    });
</script>
@endsection
