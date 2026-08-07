<x-app-layout>
    <div class="flex hg100vh w100vw">
        <x-prediction-sidebar 
            :newyear="$newyear ?? null"
        >
        </x-prediction-sidebar>
        <main class="main_frame">
            <iframe src="{{ $changeview ? route('monthproject', ['mois' => 1]) : url('/project-year') }}" name="content" frameborder="0"></iframe>
        </main>
    </div>
</x-app-layout>