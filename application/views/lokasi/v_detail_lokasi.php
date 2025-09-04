


<div class="row">
    <div class="col-sm-6">
        <div id="map" style="width:100%; height:400px;"></div>
    </div>

    <div class="col-sm-6">
       <?php if (!empty($lokasi->foto)) { ?>
    <div class="text-center mb-3">
        <img src="<?= base_url('assets/foto/' . $lokasi->foto) ?>" 
             alt="Foto Sekolah" 
             style="max-width:100%; width:300px; height:auto; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.2);">
    </div>
<?php } ?>

       <table class="table table-bordered">
           
           <tr>
               <th>Nama Lokasi</th>
               <th>:</th>
               <td><?= $lokasi->nama_lokasi ?></td>
           </tr>

            <tr>
               <th>Latitude</th>
               <th>:</th>
               <td><?= $lokasi->latitude ?></td>
           </tr>

            <tr>
               <th>Longitude</th>
               <th>:</th>
               <td><?= $lokasi->longitude ?></td>
           </tr>

            <tr>
               <th>Alamat</th>
               <th>:</th>
               <td><?= $lokasi->alamat ?></td>
           </tr>
            <tr>
               <th>Kecamatan</th>
               <th>:</th>
               <td><?= $lokasi->kecamatan ?></td>
           </tr>
            <tr>
               <th>NPSN Sekolah</th>
               <th>:</th>
               <td><?= $lokasi->npsn ?></td>
           </tr>
            <tr>
               <th>status Sekolah </th>
               <th>:</th>
               <td><?= $lokasi->status ?></td>
           </tr>
            <tr>
               <th>No HP Pengurus Sekolah</th>
               <th>:</th>
               <td><?= $lokasi->nohp ?></td>
           </tr>
       </table>

       <a class="btn btn-success" href="<?= base_url ('lokasi/pemetaan')  ?>">Kembali</a>

        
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

    L.marker([<?= $lokasi->latitude ?> , <?= $lokasi->longitude ?>]).addTo(map)
        .bindPopup("<b> <?= $lokasi->nama_lokasi ?> </b><br>" + 
                " Latitude : <?= $lokasi->latitude ?><br>" + 
                " Longitude : <?= $lokasi->longitude ?><br><br>" + 
                " Alamat : <?= $lokasi->alamat ?><br><br>" + 
                " Kecamatan : <?= $lokasi->kecamatan ?><br><br>" + 
                " npsn Sekolah: <?= $lokasi->npsn ?><br><br>" + 
                " status Sekolah: <?= $lokasi->status ?><br><br>" + 
                " No HP Pengurus Sekolah : <?= $lokasi->nohp ?><br><br>" )
    .openPopup();
 
</script>