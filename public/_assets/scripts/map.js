//bloc js donné par leaflet
var map = L.map('map').setView([46.603354, 1.888334], 6);
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
}).addTo(map);

//le plugin cluster regroupe automatiquement les points proches
var layer = L.markerClusterGroup({maxClusterRadius: 15, disableClusteringAtZoom: 12}).addTo(map);

//imprime le point de coordonnée p sur la carte
function printDot(p) {
    L.circleMarker([p.lat, p.long], {radius: 4, color: '#ffffff', weight: 1, fillColor: '#d62828', fillOpacity: 0.8, dotId: p.dotId, dotName: p.dotName}).addTo(layer).on('click', getInfo);
}

function getInfo(e) {
    var p = e.target.getLatLng();
    //document.getElementById('dotId').textContent = 'ID : '+e.target.options.dotId;
    document.getElementById('dotName').textContent = 'Nom : '+e.target.options.dotName;
    document.getElementById('lat').textContent = 'Latitude : '+p.lat;
    document.getElementById('long').textContent = 'Longitude : '+p.lng;
    document.getElementById('category').textContent = 'Categorie : '+p.cat;
    document.getElementById('matrix').textContent = 'Matrice : '+p.mat;
    document.getElementById('substance').textContent = 'Substance : '+p.sub;
    document.getElementById('date').textContent = 'Date : '+p.cat;
    document.getElementById('info').style.display = 'block';
    e.target.setStyle({fillColor: 'green', fillOpacity: 1});
}

var form = document.querySelector('.filters');
//fonction qui nettoie la carte des points affichés et re-imprime tout
async function refresh() {
    //on met à jours les coordonnées visibles à l'écran
    var bounds = map.getBounds();
    var minLat = bounds.getSouth();
    var maxLat = bounds.getNorth();
    var minLong  = bounds.getWest();
    var maxLong  = bounds.getEast();
    var url = '/api/dots'+'?minLat='+minLat+'&maxLat='+maxLat+'&minLong='+minLong+'&maxLong='+maxLong;
    url += '&' + new URLSearchParams(new FormData(form));
    //attend le traitement de la requête et récupère le résultat en json
    var dots = await (await fetch(url)).json();
    layer.clearLayers();
    dots.forEach(printDot);
}

var measurementFilter = document.getElementById('measurmentFilter');
function showFilters() {
    measurementFilter.style.display = 'flex';
    measurementFilter.querySelectorAll('input').forEach(function (i) { i.disabled = false; });
}
function hideFilters() {
    measurementFilter.style.display = 'none';
    measurementFilter.querySelectorAll('input').forEach(function (i) { i.disabled = true; });
}
function updateFilters() {
    if (form.elements['category'].value === 'Measurement') {
        showFilters();
    } else {
        hideFilters();
    }
}
updateFilters();

form.addEventListener('reset', function () {
    setTimeout(function () {
        updateFilters();
        refresh();
    }, 0);
});

//on rafraichis la carte a chaque mouvement
map.on('moveend', refresh);

refresh();
form.addEventListener('change', updateFilters);
form.addEventListener('change', refresh);

document.addEventListener('click', function (e) {
    form.querySelectorAll('details[open]').forEach(function (d) {
        if (!d.contains(e.target)) d.open = false;
    });
});