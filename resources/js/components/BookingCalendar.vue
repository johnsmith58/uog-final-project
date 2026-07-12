<template>
    <div>
        <div class="relative">
            <FullCalendar :options='calendarOptions'>
                <template v-slot:eventContent='arg'>
                    <div class="flex flex-col overflow-hidden">
                        <p>{{ moment.tz(arg.event.start, 'Asia/Hong_Kong').format('hh:mm a') }} - {{ moment.tz(arg.event.end, 'Asia/Hong_Kong').format('hh:mm a') }}</p>
                        <span>{{ arg.event.title }}</span>
                    </div>
                </template>
            </FullCalendar>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue'
import FullCalendar from '@fullcalendar/vue3'
import dayGridPlugin from '@fullcalendar/daygrid'
import timeGridPlugin from '@fullcalendar/timegrid'
import moment from 'moment-timezone'

const props = defineProps({
    events: {
        type: Array,
        required: true
    }
})

const calendarOptions = ref({
    plugins: [
        dayGridPlugin,
        timeGridPlugin,
    ],
    initialView: 'dayGridMonth',
    weekends: true,
    events: props.events,
    headerToolbar: {
        left: 'prev,next today',
        center: 'title',
        right: 'dayGridMonth,timeGridWeek,timeGridDay'
    },
    eventTimeFormat: {
        hour: '2-digit',
        minute: '2-digit',
        hour12: false
    },
    dayMaxEvents: 2,
    moreLinkClick: 'popover',
    eventClick: (info) => {
        info.jsEvent.preventDefault();

        if (info.event.url) {
            window.location.href = info.event.url;
        }
    }

})
</script>
