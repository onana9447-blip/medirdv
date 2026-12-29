<article class="doctor-card">
    <div class="doctor-card-top">
        <span class="avatar avatar-lg" aria-hidden="true">
            @if($doctor->photo_path)
                <img src="{{ asset('storage/'.$doctor->photo_path) }}" alt="">
            @else
                {{ mb_strtoupper(mb_substr($doctor->user->name, 0, 1)) }}
            @endif
        </span>
        <span class="badge badge-mint badge-plain">{{ $doctor->specialty->name }}</span>
    </div>
    <h3>{{ $doctor->user->name }}</h3>
    @if(($doctor->reviews_count ?? 0) > 0)
        <p class="doctor-rating">
            @include('doctors.partials.stars', ['rating' => $doctor->reviews_avg_rating, 'size' => 'sm'])
            <span>{{ number_format((float) $doctor->reviews_avg_rating, 1, ',', ' ') }} · {{ $doctor->reviews_count }} avis</span>
        </p>
    @endif
    <p class="doctor-loc">
        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s6.5-5.4 6.5-11a6.5 6.5 0 1 0-13 0c0 5.6 6.5 11 6.5 11Z"/><circle cx="12" cy="10" r="2.3"/></svg>
        {{ $doctor->clinic_address }}
    </p>
    <dl class="doctor-facts">
        <div>
            <dt>Expérience</dt>
            <dd>{{ $doctor->experience_years }} ans</dd>
        </div>
        <div>
            <dt>Consultation</dt>
            <dd>{{ number_format((float) $doctor->consultation_fee, 0, ',', ' ') }} MAD</dd>
        </div>
    </dl>
    <a class="btn btn-soft btn-block" href="{{ route('doctors.show', $doctor) }}">
        Profil et disponibilités
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
    </a>
</article>
