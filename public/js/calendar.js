document.addEventListener('DOMContentLoaded', () => {
    const calendarEl = document.getElementById('calendar-holder');
    if (!calendarEl) return;

    const buttonText = {
        today: calendarEl.dataset.today,
        month: calendarEl.dataset.month,
        week: calendarEl.dataset.week,
        day: calendarEl.dataset.day
    };

    const calendar = new FullCalendar.Calendar(calendarEl, {
        locale: 'es',
        firstDay: 1,
        buttonText: buttonText,
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: "/case/event/events",
        eventTimeFormat: {
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        },
        height: 'auto',
        aspectRatio: 1.5
    });

    calendar.render();
});
