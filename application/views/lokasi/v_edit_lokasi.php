


<div class="row">
    <div class="col-sm-8">
        <div id="map" style="width:100%; height:400px;"></div>
    </div>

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
<?= form_open_multipart('lokasi/edit/'.$lokasi->id_lokasi); ?>
    

    <div class="form-group">
        <label>Nama Lokasi</label>
        <input class="form-control" name="nama_lokasi" value="<?= $lokasi->nama_lokasi ?>" placeholder ="Nama Lokasi">
    </div>

    <div class="form-group">
     <label>Latitude</label>
     <input class="form-control" name="latitude" value="<?= $lokasi->latitude ?>" placeholder ="Latitude">
 </div>

 <div class="form-group">
     <label>Longitude</label>
     <input class="form-control" name="longitude" value="<?= $lokasi->longitude ?>" placeholder ="Longitude">
 </div>

 <div class="form-group">
     <label>Alamat</label>
     <input class="form-control" name="alamat" value="<?= $lokasi->alamat ?>" placeholder ="Alamat">
 </div>

 <div class="form-group">
     <label>Kecamatan</label>
     <input class="form-control" name="kecamatan" value="<?= $lokasi->kecamatan ?>" placeholder ="Kecamatan">
 </div>

 <div class="form-group">
     <label>NPSN Sekolah</label>
     <input class="form-control" name="npsn" value="<?= $lokasi->npsn ?>" placeholder ="npsn Sekolah">
 </div>

 <div class="form-group">
     <label>status Sekolah</label>
     <input class="form-control" name="status" value="<?= $lokasi->status ?>" placeholder ="status Sekolah">
 </div>

 <div class="form-group">
     <label>No HP Pengurus Sekolah</label>
     <input class="form-control" name="nohp" value="<?= $lokasi->nohp ?>" placeholder ="No HP Pengurus Sekolah">
 </div>

  <div class="form-group">
        <label>Foto Sekolah</label>
        <input type="file" name="foto" class="form-control">
    </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="<?= base_url("lokasi/pemetaan") ?>" type="reset" class="btn btn-warning">Kembali</a>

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
		center: [<?= $lokasi->latitude ?> , <?= $lokasi->longitude ?>],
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

//getcoordinat 
var latInput = document.querySelector("[name=latitude");
var lngInput = document.querySelector("[name=longitude");

var curLocation = [<?= $lokasi->latitude ?> , <?= $lokasi->longitude ?>];

map.attributionControl.setPrefix(false);

var marker = new L.marker(curLocation, { 
  draggable: 'true',
});
//mengambil coordinat ketika marker digeser
marker.on('dragend', function(e) {
  var position = marker.getLatLng();
  marker.setLatLng(position, {
      curLocation
  }).bindPopup(position).update();
  $("#latitude").val(position.lat);
  $("#longitude").val(position.lng);
});

// mengambil coordinat ketika di klik
map.on("click", function(e) {
  var lat = e.latlng.lat;
  var lng = e.latlng.lng;
  if(!marker) {
      marker = L.marker(e.latlng).addTo(map);
  }else{
      marker.setLatLng(e.latlng);
  }
  latInput.value = lat;
  lngInput.value = lng;
});
map.addLayer(marker);
</script>