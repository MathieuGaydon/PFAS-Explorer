<?php

namespace App\View\Component;

final class MapView extends Component
{
    public function render(): string
    {
        return <<<HTML
        <form class="filters">
            <select name="category">
                <option value="Measurement">Dosage</option>
                <option value="Presumptive">Présumé</option>
                <option value="Known PFAS User">Utilisateur</option>
                <option value="PFAS Production Facility">Site de production de PFAS</option>
            </select>
            <div id="measurmentFilter">
                <details name="filtres">
                    <summary>Matrice</summary>
                    <div class="panel">
                        <label><input type="checkbox" name="matrix[]" value="Biota"> Biota</label>
                        <label><input type="checkbox" name="matrix[]" value="Drinking water"> Eau potable</label>
                        <label><input type="checkbox" name="matrix[]" value="Groundwater"> Eau souterraine</label>
                        <label><input type="checkbox" name="matrix[]" value="Leachate"> Lixiviat</label>
                        <label><input type="checkbox" name="matrix[]" value="Rainwater"> Eau de pluie</label>
                        <label><input type="checkbox" name="matrix[]" value="Sediment"> Sédiment</label>
                        <label><input type="checkbox" name="matrix[]" value="Soil"> Sol</label>
                        <label><input type="checkbox" name="matrix[]" value="Surface water"> Eau de surface</label>
                    </div>
                </details>

                <details name="filtres">
                    <summary>Substance</summary>
                    <div class="panel">
                        <label><input type="checkbox" name="substance[]" value="PFOSi"> PFOSi</label>
                        <label><input type="checkbox" name="substance[]" value="PFOS"> PFOS</label>
                        <label><input type="checkbox" name="substance[]" value="PFOA"> PFOA</label>
                        <label><input type="checkbox" name="substance[]" value="PFHxA"> PFHxA</label>
                        <label><input type="checkbox" name="substance[]" value="PFHxS"> PFHxS</label>
                        <label><input type="checkbox" name="substance[]" value="PFNA"> PFNA</label>
                    </div>
                </details>

                <details name="filtres">
                    <summary>Années</summary>
                    <div class="panel">
                        <label><input type="checkbox" name="year[]" value="2026"> 2026</label>
                        <label><input type="checkbox" name="year[]" value="2025"> 2025</label>
                        <label><input type="checkbox" name="year[]" value="2024"> 2024</label>
                        <label><input type="checkbox" name="year[]" value="2023"> 2023</label>
                        <label><input type="checkbox" name="year[]" value="2022"> 2022</label>
                        <label><input type="checkbox" name="year[]" value="2021"> 2021</label>
                        <label><input type="checkbox" name="year[]" value="2020"> 2020</label>
                    </div>
                </details>
            </div>
            <input type="reset" class="button" name="reset" value="Réinitialiser" />
        </form>
        <div id="main-content">
            <div id="map"></div>
            <div id="info"> 
                <h2>Point sélectionné :</h2>
                <ul>
                    <li id="dotName"></li>
                    <li id="lat"></li>
                    <li id="long"></li>
                    <li id="category"></li>
                    <li id="matrix"></li>
                    <li id="substance"></li>
                    <li id ="date"></li>
                </ul>
            </div>
        </div>
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
        <script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
        <script src="/_assets/scripts/map.js" defer></script>
        HTML;
    }
}