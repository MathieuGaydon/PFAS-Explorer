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
            <div id="measurmentFilter"> <!-- filtres disparaissant si category != measurment -->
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
                        <!-- finir d'ajouter les options -->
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
                        <!-- finir d'ajouter les options -->
                    </div>
                </details>

                <details name="filtres">
                    <summary>Années</summary>
                    <div class="panel">
                        <div class="range-values">
                            <span id="yearMinOut">1977</span> – <span id="yearMaxOut">2026</span>
                        </div>
                        <div class="range-slider"> <!-- slider pour la séléction de l'année de 1977 à 2026 (comme sur le pdh)-->
                            <div class="range-fill" id="rangeFill"></div>
                            <input type="range" id="yearMin" name="year_min" min="1977" max="2026" step="1" value="1977" aria-label="Année minimum">
                            <input type="range" id="yearMax" name="year_max" min="1977" max="2026" step="1" value="2026" aria-label="Année maximum">
                        </div>
                    </div>
                </details>
            </div>
            <input type="reset" class="button" value="Réinitialiser" /> <!-- bouton de reset -->
        </form>
        <div id="main-content">
            <div id="map"></div> <!-- corps de la carte -->
            <div id="info"> <!-- fenetre d'information sur le point cliqué (caché au démarrage)-->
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
        <!-- chargement des scripts js (ceux des plugins et le notre)-->
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
        <script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
        <script src="/_assets/scripts/map.js" defer></script>
        HTML;
    }
}