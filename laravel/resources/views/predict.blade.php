<x-app-layout>
    <div class="flex column_ctn">
        <form action="{{ route('newproject') }}" method="POST" class="new_project text-center" >
            @csrf
            <br>
            <label class="title1-desktop">DEBUTER UN NOUVEAU PROJET</label>
            <br><br>
            <div class="flex row_ctn">
                <label for="projet" class="title2-desktop">Quelle année ?</label>
                <select name="project" id="annee" class="input_text_project">
                    <option value="">Choisir</option>
                    <option value="1960">2009</option>
                    <option value="1960">2010</option>
                    <option value="1960">2011</option>
                    <option value="1960">2012</option>
                    <option value="1960">2013</option>
                    <option value="1960">2014</option>
                    <option value="1960">2015</option>
                    <option value="1960">2016</option>
                    <option value="1960">2017</option>
                    <option value="1960">2018</option>
                    <option value="1960">2019</option>
                    <option value="1960">2020</option>
                    <option value="1960">2021</option>
                    <option value="1960">2022</option>
                    <option value="1960">2023</option>
                    <option value="1960">2024</option>
                    <option value="1960">2025</option>
                    <option value="1960">2026</option>

                </select>
                {{-- <input type="number" min="1900" max="2030" name="project" id="annee" class="input_text_project" placeholder=" Ex: 2024"> --}}
            </div>
            <div class="text-center">
                <button type="submit" class="btn2" href="">CLIQUEZ ICI</button>
            </div>
        </form>

        <form action="{{ route('project.index') }}" method="POST" class="new_project" >
            @csrf
            <br>
            <span class="consult_old_lbl flex">
                <label for="consult" class="title1-desktop ">CONSULTER LES PROJETS PRECEDENTS</label>
            </span> 
            <br><br>
            <div class="text-center">
                <button type="submit" class="btn2" name="consult">CLIQUEZ ICI</button>
            </div>
        </form>
 
    </div>
</x-app-layout>