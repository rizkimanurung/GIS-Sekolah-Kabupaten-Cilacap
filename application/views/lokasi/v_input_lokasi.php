<div class="row">
    <div class="col-sm-8">
        <div id="map" style="width:100%; height:400px;"></div>
    </div>
<style>
  .polygon-label {
    font-size: 14px;
    color: black;
    text-align: center;
    pointer-events: none;
  }
</style>

    <div class="col-sm-4">
        <?php 
            //notif validasi form input
            echo validation_errors('<div class="alert alert-danger">','</div>');
            //notif data berhasil disimpan
            if($this->session->flashdata('pesan')){
                echo '<div class="alert alert-success">';
                echo $this->session->flashdata('pesan');
                echo '</div>';
            }
        ?>
<?= form_open_multipart('lokasi/input'); ?>
    

    <div class="form-group">
        <label>Nama Sekolah</label>
        <input class="form-control" name="nama_lokasi" placeholder ="Nama Sekolah">
    </div>

    <div class="form-group">
     <label>Latitude</label>
     <input class="form-control" name="latitude" placeholder ="Latitude">
 </div>

 <div class="form-group">
     <label>Longitude</label>
     <input class="form-control" name="longitude" placeholder ="Longitude">
 </div>

 <div class="form-group">
     <label>Alamat</label>
     <input class="form-control" name="alamat"  placeholder ="Alamat">
 </div>

 <div class="form-group">
     <label>Kecamatan</label>
     <input class="form-control" name="kecamatan"  placeholder ="Kecamatan">
 </div>

 <div class="form-group">
     <label>NPSN</label>
     <input class="form-control" name="npsn"  placeholder ="NPSN Sekolah">
 </div>

 <div class="form-group">
     <label>Negeri/Swasta</label>
     <input class="form-control" name="status"  placeholder =" Sekolah Negeri/Swasta">
 </div>

 <div class="form-group">
     <label>No Hp</label>
     <input class="form-control" name="nohp"  placeholder ="No HP Pengurus Sekolah">
 </div>
 
 <div class="form-group">
        <label>Foto Sekolah</label>
        <input type="file" name="foto" class="form-control">
    </div>


        <button type="submit" class="btn btn-primary">Simpan</button>
        <button type="reset" class="btn btn-warning">Reset</button>

        <?= form_close() ?>
    </div>

</div>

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
        maxZoom: 20,
        subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
        attribution: 'Map data &copy; <a href="https://www.google.com/maps">Google Maps</a>'
    });

  var map = L.map('map', {
		center: [-6.202686555253393, 106.80197101205641],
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


  
  // Inisialisasi peta dan kontrol layer
  var layerControl = L.control.layers(baseLayers).addTo(map);

  // Input koordinat
  var latInput = document.querySelector("[name=latitude]");
  var lngInput = document.querySelector("[name=longitude]");

  var curLocation = [-7.6905540720458685, 108.98955093131251];

  map.attributionControl.setPrefix(false);

  var marker = new L.marker(curLocation, {
    draggable: true,
  }).addTo(map);

  // Event ketika marker digeser
  marker.on('dragend', function(e) {
    var position = marker.getLatLng();
    marker.setLatLng(position).bindPopup(position).update();
    $("#latitude").val(position.lat);
    $("#longitude").val(position.lng);
  });

  // Event klik pada peta (mengisi input)
  map.on("click", function(e) {
    var lat = e.latlng.lat;
    var lng = e.latlng.lng;

    // Set atau pindahkan marker
    if (!marker) {
      marker = L.marker(e.latlng).addTo(map);
    } else {
      marker.setLatLng(e.latlng);
    }

    // Masukkan ke input
    latInput.value = lat;
    lngInput.value = lng;
  });

  // Fungsi untuk menentukan warna berdasarkan desa
  function getColor(village) {
    switch (village) {
      case 'Kutawaru': return "Yellow";
      case 'Lomanis': return "purpel";
      case 'Donan': return "red";
      case 'Sidanegara': return "pink";
      case 'Gunungsimping': return "blue";
     
      default: return "#888888";
    }
  }

  // Ambil dan tampilkan data GeoJSON
  fetch('<?php echo base_url("assets/geojson/id3301720_cilacap_tengah.geojson"); ?>')
    .then(response => response.json())
    .then(data => {
      var geoLayer = L.geoJSON(data, {
        style: function(feature) {
          var color = getColor(feature.properties.village);
          return {
            color: color,
            fillColor: color,
            fillOpacity: 0.5,
            weight: 2
          };
        },
        onEachFeature: function(feature, layer) {
          // Nonaktifkan interaksi agar klik map tetap jalan
          layer.options.interactive = false;

          // Tampilkan popup nama desa saat hover (opsional)
           if (feature.properties && feature.properties.village) {
          var center = layer.getBounds().getCenter();
          var label = L.marker(center, {
            icon: L.divIcon({
              className: 'polygon-label',
              html: '<b>' + feature.properties.village + '</b>',
              iconSize: [100, 20]
            })
          }).addTo(map);
        }
      }
    }).addTo(map);
      // Zoom otomatis ke semua polygon
      map.fitBounds(geoLayer.getBounds());
    });
</script>
