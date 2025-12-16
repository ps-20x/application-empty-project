@component('mail::message')

# Your Appointment

Dear patient,

Your appointment with {{ $medicalProfessionalName }} has been scheduled for {{ $date }}.

Thanks,<br>
{{ config('app.name') }}
@endcomponent
