<div id="map" style="width: 100%; height: 400px;"></div>

<script>
    var map = L.map('map').setView([-6.202686555253393, 106.80197101205641], 16);

    // Tambahkan layer peta dasar
    var tiles = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);

    // Ambil dan tampilkan GeoJSON dengan warna per desa
    fetch('<?php echo base_url("assets/geojson/id3173010_tanah_abang.geojson"); ?>')
        .then(response => response.json())
        .then(data => {
            var geoLayer = L.geoJSON(data, {
                style: function (feature) {
                    // Logika warna berdasarkan nama desa
                    switch (feature.properties.village) {
                        case 'Bendungan Hilir': return { color: "red", fillColor: "red", fillOpacity: 0.5 };
                        case 'Gelora': return { color: "green", fillColor: "green", fillOpacity: 0.5 };
                        case 'Karet Tengsin': return { color: "yellow", fillColor: "yellow", fillOpacity: 0.5 };
                        case 'Kebon Melati': return { color: "pink", fillColor: "pink", fillOpacity: 0.5 };
                        case 'Kebon Kacang': return { color: "purple", fillColor: "purple", fillOpacity: 0.5 };
                        case 'Kampung Bali': return { color: "chocolate", fillColor: "chocolate", fillOpacity: 0.5 };
                        case 'Petamburan': return { color: "blue", fillColor: "blue", fillOpacity: 0.5 };
                        default: return { color: "#888888", fillColor: "#eeeeee", fillOpacity: 0.4 };
                    }
                },
                onEachFeature: function (feature, layer) {
                    if (feature.properties && feature.properties.village) {
                        layer.bindPopup("Desa: " + feature.properties.village);
                    }
                }
            }).addTo(map);

            // Zoom agar pas ke semua polygon
            map.fitBounds(geoLayer.getBounds());
        });
</script>
