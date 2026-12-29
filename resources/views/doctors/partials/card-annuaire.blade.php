<article class="ann-card">
    <div class="ann-card-media">
        @if($doctor->photo_path)
            <img src="{{ asset('storage/'.$doctor->photo_path) }}" alt="Portrait de {{ $doctor->user->name }}" loading="lazy">
        @else
            <span class="ann-card-initial" aria-hidden="true">{{ mb_strtoupper(mb_substr($doctor->user->name, 0, 1)) }}</span>
        @endif
        <span class="ann-card-tag">{{ $doctor->specialty->name }}</span>
    </div>
    <div class="ann-card-body">
        <h3>{{ $doctor->user->name }}</h3>
        @if(($doctor->reviews_count ?? 0) > 0)
            <p class="ann-card-rating">
                @include('doctors.partials.stars', ['rating' => $doctor->reviews_avg_rating, 'size' => 'sm'])
                <span>{{ number_format((float) $doctor->reviews_avg_rating, 1, ',', ' ') }} · {{ $doctor->reviews_count }} {{ $doctor->reviews_count > 1 ? 'avis' : 'avis' }}</span>
            </p>
        @endif
        <p class="ann-card-loc">{{ $doctor->clinic_address }}</p>
        <dl class="ann-card-facts">
            <div>
                <dt>Expérience</dt>
                <dd>{{ $doctor->experience_years }} ans</dd>
            </div>
            <div>
                <dt>Consultation</dt>
                <dd>{{ number_format((float) $doctor->consultation_fee, 0, ',', ' ') }} MAD</dd>
            </div>
        </dl>
        <a class="ann-card-btn" href="{{ route('doctors.show', $doctor) }}">
            Prendre rendez-vous
            <span aria-hidden="true">&rarr;</span>
        </a>
    </div>
</article>
