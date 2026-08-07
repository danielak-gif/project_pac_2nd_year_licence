<x-app-layout>
    {{-- <div class="slider">
        <img src="images/prediction_slider.svg"  class="myslider" alt="prediction">
    </div> --}}
    <section class="dashboard-stats container-for-user">
        <!-- Conteneur contennant l'image-->
        <div class="center-img-container">
            <img src="{{ asset('images/prediction_slider.svg') }}" alt="Image d'accueil" class="theimage">
        </div>

        @auth
        <!-- LES 3 blocs -->
        <div class="stats-grid">
            <!--Bloc 1 : Nombre d'escales -->
            <div class="stat-card">
                <div class="stat-icon bg-blue">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M0 2a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1v7.5a2.5 2.5 0 0 1-2.5 2.5h-9A2.5 2.5 0 0 1 1 12.5V5a1 1 0 0 1-1-1zm2 3v7.5A1.5 1.5 0 0 0 3.5 14h9a1.5 1.5 0 0 0 1.5-1.5V5z"/>
                    </svg>
                </div>
                <div class="stat-content">
                    <h3 class="counter" data-target="15998">0</h3>
                    <p>Escales analysées</p>
                </div>
            </div>

            <!-- Bloc 2 : Performance du modèle ML -->
            <div class="stat-card">
                <div class="stat-icon bg-emerald">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M6 12v-6h3v6zM11 12v-9h3v9zM1 12v-3h3v3z"/>
                    </svg>
                </div>
                <div class="stat-content">
                    <h3><span class="counter" data-target="74">0</span></h3>
                    <p>Précision du modèle ML</p>
                </div>
            </div>

            <!-- Bloc3 : Temps moyen d'attente estimé  -->
            <div class="stat-card">
                <div class="stat-icon bg-yellow">
                   <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71z"/>
                    <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16m7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0"/>
                </svg> 
                </div>
                <div class="stat-content">
                    <h3><span class="counter" data-target="30">0</span></h3>
                    <p>Temps d'attente Moyen des Vraquiers</p>
                </div>
            </div>
        </div>
        @endauth
    </section>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const counters = document.querySelectorAll('.counter');
            const speed = 1000;

            counters.forEach(counter => {
                const updateCount = () => {
                    const target = +counter.getAttribute('data-target');
                    const count = +counter.innerText;

                    const increment = target / speed ;

                    if (count < target) {
                        counter.innerText = Math.ceil(count +   increment);
                        setTimeout(updateCount, 25);
                    } else {
                        counter.innerText = target;
                    }
                };
                updateCount();
            });
        })
    </script>
</x-app-layout>


    
    

   

    

