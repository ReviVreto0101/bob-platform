@extends('business.layouts.master')
@section('content')
    <div class="calendar-container">
        <div id="calendar"></div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const calendarEl = document.getElementById('calendar');
            const yearTabMonths = document.querySelectorAll('.fc-multimonth-view .fc-daygrid-month');
            // const searchInput = document.getElementById('search-umbrella');
            const calendar = new FullCalendar.Calendar(calendarEl, {
                timeZone: 'local',
                initialView: 'multiMonthYear',
                headerToolbar: {
                    start: '',
                    center: 'prev,title,next',
                    end: 'multiMonthYear,dayGridMonth,timeGridWeek,timeGridDay'
                },
                customButtons: {
                    staticText: {
                        text: 'Rezervimet',
                        click: function() {

                        }
                    }
                },
                views: {
                    multiMonthYear: {
                        type: 'multiMonth',
                        duration: {
                            months: 12
                        },
                        dayMaxEventRows: false,
                        monthMode: 'row',
                        multiMonthMaxColumns: 3,
                        buttonText: 'Year',
                    },

                    dayGridMonth: {
                        dayHeaderContent: (args) => {

                            return new Intl.DateTimeFormat('en-US', {
                                weekday: 'long'
                            }).format(args.date);
                        },
                        buttonText: 'Month',
                        dayCellContent: function(info) {

                            return {
                                html: `<span>${info.date.getDate()}</span>`,
                            };
                        },
                        showNonCurrentDates: true,
                    },
                    timeGridWeek: {
                        buttonText: 'Week',
                        dayHeaderFormat: {
                            weekday: 'long',
                            month: 'short',
                            day: 'numeric',
                        },
                        allDaySlot: true,
                        slotMinTime: '00:00',
                        slotMaxTime: '00:00',
                        slotDuration: '24:00',
                        eventTimeFormat: {
                            hour: '2-digit',
                            minute: '2-digit',
                            hour12: false,
                        },
                    },

                    timeGridDay: {
                        buttonText: 'Day',
                        slotMinTime: '00:00',
                        slotMaxTime: '00:00',
                        slotDuration: '24:00',
                        dayHeaderFormat: {
                            weekday: 'long',
                            hour: '2-digit',
                            minute: '2-digit',
                            hour12: false,
                        }, // Format for "Sunday, Jan. 5"
                    }


                },
                showNonCurrentDates: false,
                // events: '/fetch-reservations',
                editable: false,
                droppable: false,
                dateClick: function(info) {
                    if (info.view.type === 'multiMonthYear') {
                        calendar.changeView('dayGridMonth', info.date);
                    } else if (info.view.type === 'dayGridMonth') {
                        calendar.changeView('timeGridDay', info.date);
                    } else if (info.view.type === 'timeGridWeek') {
                        calendar.changeView('timeGridDay', info.date);
                    } 
                    else if (info.view.type === 'timeGridDay') {
                        alert('You clicked on ' + info.dateStr);
                    }
                },
                // datesSet: function(info) {
                //     if (info.view.type === 'timeGridWeek' || info.view.type === 'timeGridDay') {
                //         insertSearchBar();
                //     }
                // },
                eventContent: function (info) {
                    // Customize event display to include arrival time
                    const arrivalTime = info.event.extendedProps.arrivalTime || '';
                    return {
                        html: `
                            <div>
                                <div class="fc-event-time">Arrival: ${arrivalTime}</div>
                            </div>
                        `,
                    };
                },
                eventClick: function(info) {
                    alert(
                        `Reservation Details:\nUmbrella: ${info.event.extendedProps.umbrella}\nDate: ${info.event.start}`
                    );
                },
                // resourceAreaHeaderContent: 'Umbrella',
                // resources: @json($resources),
                events: @json($events),
                editable: false,
                droppable: false,
                eventContent: function(info) {

                    console.log(info.event);

                    if (info.view.type === 'dayGridMonth') {
                        return {
                            html: `<div class="fc-event-month"></div>`,
                        };
                    } else if (info.view.type === 'multiMonthYear') {

                        return {
                            html: `<div class="fc-event-year"></div>`,
                        };
                    } else if (info.view.type === 'timeGridWeek') {
                        return {
                            html: `<div class="fc-event">
                            <span class="week-umbrella"><img src="/assets/images/bed-beach.png" alt="umbrella">${info.event.extendedProps.umbrella_number}</span>
                            <p class="week-nameperson">${info.event.title}</p> 
                            <p class="week-arrivaltime">${info.event.extendedProps.arrivalTime}</p>
                            </div>`,
                        };

                    } else {
                        return {
                            html: `<div class="fc-event">
                            <span class="week-umbrella"><img src="/assets/images/bed-beach.png" alt="umbrella">${info.event.extendedProps.umbrella_number}</span>
                            <p class="week-nameperson">${info.event.title}</p> 
                            <p class="week-arrivaltime">${info.event.extendedProps.arrivalTime}</p>
                            </div>`,
                        };
                    }
                },






                dayCellDidMount: function(info) {
                    if (info.view.type === 'dayGridMonth') {
                        if (info.isOther) return;

                        const cellDate = info.date.toISOString().split('T')[
                            0];


                        const today = new Date();
                        today.setHours(0, 0, 0, 0);
                        const todayDateString = today.toISOString().split('T')[
                            0];

                        const events = calendar.getEvents();

                        const eventsForDay = events.filter(event => {
                            const startDate = new Date(event.start).toISOString().split('T')[0];
                            const endDate = new Date(event.end).toISOString().split('T')[0];
                            return cellDate >= startDate && cellDate <= endDate;
                        });

                        const reservationCount = eventsForDay.length;


                        let reservationDiv = info.el.querySelector('.reservation-container');
                        if (!reservationDiv) {
                            reservationDiv = document.createElement('div');
                            reservationDiv.className = 'reservation-container';

                            info.el.querySelector('.fc-daygrid-day-number').appendChild(reservationDiv);
                        }


                        let boxColorClass = 'no-event';


                        if (reservationCount > 0) {
                            boxColorClass = 'default-box';
                        }


                        if (cellDate === todayDateString) {
                            boxColorClass = 'today-box';
                        }


                        reservationDiv.innerHTML = `
                            <div class="reservation-box ${boxColorClass}">
                                <span class="reservation-count">${reservationCount || 0}</span>
                                <span class="reservation-text">${cellDate === todayDateString ? "Today's Bookings" : "All Bookings"} <span>></span></span>
                            </div>
                        `;
                    }
                },

                viewDidMount: function(view) {
                    const calendarContainer = document.querySelector('.fc');
                    if (view.view.type === 'multiMonthYear') {
                        calendarContainer.classList.add('year-view');
                        calendarContainer.classList.remove('month-view');
                    } else if (view.view.type === 'dayGridMonth') {
                        calendarContainer.classList.add('month-view');
                        calendarContainer.classList.remove('year-view');
                    } else {
                        calendarContainer.classList.remove('year-view');
                        calendarContainer.classList.remove('month-view');
                    }
                },


            });



            calendar.render();

            // function insertSearchBar() {
            //     const allDayArea = document.querySelector('.fc .fc-timegrid-axis-cushion');
            //     if (allDayArea && !allDayArea.querySelector('.search-bar')) {
            //         const searchBar = document.createElement('div');
            //         searchBar.className = 'search-bar';
            //         searchBar.innerHTML = `
            //     <input type="text" id="search-umbrella" placeholder="Search by Umbrella ID" />
            // `;
            //         allDayArea.appendChild(searchBar);
            //     }
            // }
            yearTabMonths.forEach(month => {
                month.addEventListener('click', function() {
                    const date = this.getAttribute('data-date');
                    calendar.changeView('dayGridMonth', info.date);
                });
            });
        });
    </script>
@endsection
