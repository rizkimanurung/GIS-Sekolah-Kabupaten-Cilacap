 <?php 
        
            //notif data berhasil disimpan
            if($this->session->flashdata('pesan')){
                echo '<div class="alert alert-danger">';
                echo $this->session->flashdata('pesan');
                echo '</div>';
            }
        ?>
<!-- Morris.js charts -->
<link rel="stylesheet" href="<?= base_url('assets/plugins/morris/morris.css') ?>">
<script src="<?= base_url('assets/plugins/raphael/raphael.min.js') ?>"></script>
<script src="<?= base_url('assets/plugins/morris/morris.min.js') ?>"></script>


<div class="form-group">
    <input type="text" id="searchInput" class="form-control" placeholder="Cari nama lokasi atau sekolah...">
</div>


<div id="map" style="width: 100%; height: 400px;"></div>

<script>
   var Mapbox = L.tileLayer('https://api.mapbox.com/styles/v1/{id}/tiles/{z}/{x}/{y}?access_token=pk.eyJ1IjoibWFyZGFsaXVzIiwiYSI6ImNsZnVtbDdtZzAyYjMzdXRhdDN6djY5cWoifQ.Xqtyqa7hvGhQla2oAwpG_Q', {
        attribution: 'Map data &copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors, ' +
            '<a href="https://creativecommons.org/licenses/by-sa/2.0/">CC-BY-SA</a>, ' +
            'Imagery © <a href="https://www.mapbox.com/">Mapbox</a>',
        id: 'mapbox/streets-v11'
    });

    var Google = L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
        attribution: '© Google Maps',
        maxZoom: 20,
    });

    var Sattelite = L.tileLayer('https://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
        maxZoom: 20,
        subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
    });

    var Outdoor = L.tileLayer('https://api.mapbox.com/styles/v1/{id}/tiles/{z}/{x}/{y}?access_token={accessToken}', {
        maxZoom: 18,
        id: 'mapbox/outdoors-v11',
        tileSize: 512,
        zoomOffset: -1,
        accessToken: 'pk.eyJ1IjoibWFyZGFsaXVzIiwiYSI6ImNsZnVtbDdtZzAyYjMzdXRhdDN6djY5cWoifQ.Xqtyqa7hvGhQla2oAwpG_Q'
    });

    var Osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    });

    var Dark = L.tileLayer('https://api.mapbox.com/styles/v1/{id}/tiles/{z}/{x}/{y}?access_token=pk.eyJ1IjoibWFyZGFsaXVzIiwiYSI6ImNsZnVtbDdtZzAyYjMzdXRhdDN6djY5cWoifQ.Xqtyqa7hvGhQla2oAwpG_Q', {
        attribution: 'Map data &copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors, ' +
            '<a href="https://creativecommons.org/licenses/by-sa/2.0/">CC-BY-SA</a>, ' +
            'Imagery © <a href="https://www.mapbox.com/">Mapbox</a>',
        id: 'mapbox/dark-v10'
    });

    var Carto = L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
        maxZoom: 19,
        attribution: 'Map data &copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors, ' +
            '<a href="https://carto.com/attributions">CARTO</a>'
    });

    var Esri = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
        attribution: 'Map data &copy; <a href="https://www.arcgis.com/">ArcGIS</a>'
    });

    var Hybrid = L.tileLayer('https://{s}.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
        maxZoom: 20,
        subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
        attribution: 'Map data &copy; <a href="https://www.google.com/maps">Google Maps</a>'
    });

    var Teranin = L.tileLayer('https://{s}.google.com/vt/lyrs=p&x={x}&y={y}&z={z}', {
        maxZoom: 30,
        subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
        attribution: 'Map data &copy; <a href="https://www.google.com/maps">Google Maps</a>'
    });

  var map = L.map('map', {
        center: [-7.6905540720458685, 108.98955093131251],
        zoom: 15,
        layers: [Google]
    });

  var baseLayers = {
            'Mapbox': Mapbox,
        'Google' : Google, 
            'Sattelite': Sattelite,
        'Outdoor' : Outdoor,
        'Osm' : Osm,
        'Dark' : Dark,
        'Carto' : Carto,
        'Esri' : Esri,
        'Hybrid' : Hybrid,
        'Teranin' : Teranin,
    };

      

    var layerControl = L.control.layers(baseLayers).addTo(map);

    let dataLokasi = <?= json_encode($lokasi) ?>;

    let markers = [];

    
var customIcon = L.icon({
    iconUrl: '<?= base_url("foto/makerr.png") ?>', // lokasi file marker
    iconSize: [30, 40], // ukuran ikon
    iconAnchor: [15, 40], // titik tengah bawah
    popupAnchor: [0, -40] // posisi popup relatif ke ikon
});


   dataLokasi.forEach(function(item) {
    let marker = L.marker([parseFloat(item.latitude), parseFloat(item.longitude)], {
    icon: customIcon
})

        .bindPopup(
            "<b>" + item.nama_lokasi + "</b><br>" +
                "<img src='<?= base_url('assets/foto/') ?>" + item.foto + "' alt='Foto' style='width:100%;max-width:200px;margin:5px 0;border-radius:8px'><br>" +

            "Latitude: " + item.latitude + "<br>" +
            "Longitude: " + item.longitude + "<br><br>" +
            "Alamat: " + item.alamat + "<br><br>" +
            "Kecamatan: " + item.kecamatan + "<br><br>" +
            "NPSN: " + item.npsn + "<br><br>" +
            "Status: " + item.status + "<br><br>" +
            "No HP: " + item.nohp + "<br><br>" +
            "<div class='text-center'>" +
                "<a class='btn btn-xs btn-success' href='<?= base_url('lokasi/edit/') ?>" + item.id_lokasi + "'>Edit</a> " +
                "<a class='btn btn-xs btn-warning' href='<?= base_url('lokasi/detail/') ?>" + item.id_lokasi + "'>Detail</a> " +
                "<a onclick='return confirm(\"Yakin ingin menghapus data ini?\")' class='btn btn-xs btn-danger' href='<?= base_url('lokasi/delete/') ?>" + item.id_lokasi + "'>Delete</a>" +
            "</div>"
        )
        .addTo(map);

    marker.nama_lokasi = item.nama_lokasi.toLowerCase(); // simpan nama lokasi di marker
    markers.push(marker); // simpan marker ke array
});

  document.getElementById('searchInput').addEventListener('input', function(e) {
    let searchText = e.target.value.toLowerCase();

    markers.forEach(marker => {
        if (marker.nama_lokasi.includes(searchText)) {
            marker.setOpacity(1);
            marker.addTo(map); // pastikan terlihat
        } else {
            map.removeLayer(marker);
        }
    });
});

//POLYGON
 // Ambil dan tampilkan GeoJSON dengan warna per desa
    fetch('<?php echo base_url("assets/geojson/id3301720_cilacap_tengah.geojson"); ?>')
        .then(response => response.json())
        .then(data => {
            var geoLayer = L.geoJSON(data, {
                style: function (feature) {
                    // Logika warna berdasarkan nama desa
                    switch (feature.properties.village) {
                        case 'Donan': return { color: "red", fillColor: "red", fillOpacity: 0.5 };
                        case 'Lomans': return { color: "green", fillColor: "green", fillOpacity: 0.5 };
                        case 'Kutawaru': return { color: "yellow", fillColor: "yellow", fillOpacity: 0.5 };
                        case 'Sidanegara': return { color: "pink", fillColor: "pink", fillOpacity: 0.5 };
                        case 'Lomanis': return { color: "purple", fillColor: "purple", fillOpacity: 0.5 };
                        case 'Gunungsimping': return { color: "blue", fillColor: "blue", fillOpacity: 0.5 };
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


</script>