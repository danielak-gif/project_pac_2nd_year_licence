<x-app-layout>
    <div class="flex column_ctn mCenter">
        @can('create-export-project')
        <form action="{{ route('newproject') }}" method="POST" class="new_project text-center" >
            @csrf
            <br>
            <label class="title1-desktop">DEBUTER UN NOUVEAU PROJET</label>
            <br><br>
            <div class="flex row_ctn">
                <label for="projet" class="title2-desktop">Quelle année ?</label>
                <select name="project" id="annee" class="input_text_project" required>
                    <option value="">Choisir</option>
                    <option value="2009">2009</option>
                    <option value="2010">2010</option>
                    <option value="2011">2011</option>
                    <option value="2012">2012</option>
                    <option value="2013">2013</option>
                    <option value="2014">2014</option>
                    <option value="2015">2015</option>
                    <option value="2016">2016</option>
                    <option value="2017">2017</option>
                    <option value="2018">2018</option>
                    <option value="2019">2019</option>
                    <option value="2020">2020</option>
                    <option value="2021">2021</option>
                    <option value="2022">2022</option>
                    <option value="2023">2023</option>
                    <option value="2024">2024</option>
                    <option value="2025">2025</option>
                    <option value="2026">2026</option>

                </select>
                {{-- <input type="number" min="1900" max="2030" name="project" id="annee" class="input_text_project" placeholder=" Ex: 2024"> --}}
            </div>
            <div class="text-center">
                <button type="submit" class="btn2" href="">CLIQUEZ ICI</button>
            </div>
        </form>
        @endcan

        @can('view-prediction')
        <form action="{{ route('newproject') }}" method="POST" class="new_project" >
            @csrf
            <br>
            <span class="consult_old_lbl flex">
                <label for="consult" class="title1-desktop ">CONSULTER LES PROJETS PRECEDENTS</label>
            </span> 
            <br><br>
            <input type="hidden" name="voir" value="voir">
            <div class="text-center">
                <button type="submit" class="btn2" name="consult">CLIQUEZ ICI</button>

            </div>
        </form>
        @endcan
 
    </div>
</x-app-layout>