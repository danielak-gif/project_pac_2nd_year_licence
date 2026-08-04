<nav class="flex pdlf10 toColumn bdstyle sidebar-nav hg100vh">
    <!-- Titre / Année -->
    <div class="flex aligncenter gap-sm year-title">
        <svg class="svg30" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 512">
            <path fill="var(--off-white)" d="M249.3 235.8c10.2 12.6 9.5 31.1-2.2 42.8l-128 128c-9.2 9.2-22.9 11.9-34.9 6.9S64.5 396.9 64.5 384l0-256c0-12.9 7.8-24.6 19.8-29.6s25.7-2.2 34.9 6.9l128 128 2.2 2.4z"/>
        </svg>
        
        <a href="/project-year" target="content" class="year-link">

            Annee_{{ $newyear}}
        </a>
    </div>

    <!-- Liste des mois -->
    <div class="flex toColumn month-list">
        @php
        $les_mois = [
            '01' => 'Janvier' , '02' => 'Février', '03' => 'Mars', '04' => 'Avril', '05' => 'Mai', '06' => 'Juin', 
            '07' => 'Juillet', '08' => 'Août', '09' => 'Septembre', 
            '10' => 'Octobre', '11' => 'Novembre', '12' => 'Décembre'
        ];
        @endphp
        
            @foreach ($les_mois as $num => $nom )
            <a href="{{ route('monthproject', ['mois' => $num ]) }}" target="content" >
                {{ $nom }}
            </a>
            @endforeach
     
    </div>
</nav>