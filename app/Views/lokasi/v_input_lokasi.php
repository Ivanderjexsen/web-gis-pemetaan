
 <div class="row">

<div class="col-sm-8">
    <div id="map" style="width: 100%; height: 100vh;"></div>
</div>

<div class="col-sm-4">
    <div class="row">
        <?php if (session()->getFlashdata('pesan')): ?>
            <div class="alert alert-success">
                <?= session()->getFlashdata('pesan'); ?>
            </div>
        <?php endif; ?>

        <!-- ERROR VALIDASI CI4 -->
        <?= \Config\Services::validation()->listErrors(); ?>

        <form action="<?= base_url('Lokasi/insertData') ?>" method="post" enctype="multipart/form-data">

            <div class="form-group">
                <label>Nama Lokasi</label>
                <input class="form-control" name="nama_lokasi" value="<?= old('nama_lokasi') ?>">
            </div>

            <div class="form-group">
                <label>Alamat Lokasi</label>
                <input class="form-control" name="alamat_lokasi" value="<?= old('alamat_lokasi') ?>">
            </div>

            <div class="form-group">
                <label>Latitude</label>
                <input class="form-control" name="latitude" id="Latitude" readonly value="<?= old('latitude') ?>">
            </div>

            <div class="form-group">
                <label>Longitude</label>
                <input class="form-control" name="longitude" id="Longitude" readonly value="<?= old('longitude') ?>">
            </div>

            <div class="form-group">
                <label>Foto Lokasi</label>
                <input type="file" class="form-control" name="foto_lokasi" accept="image/*">
            </div>

            <br>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <button type="reset" class="btn btn-success">Reset</button>

        </form>

    </div>
</div>
        </div>


<script>
    var streets = L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; OpenStreetMap & CartoDB'
        });

    var dark = L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; OpenStreetMap & CartoDB'
        });

    var satellite = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            attribution: 'Tiles © Esri'
    });


    const map = L.map('map', {
	center: [-0.5058111112685578, 100.7787948063588],
	zoom: 17,
	layers: [streets]
});
    
const baseLayers = {
        "Streets": streets,
        "Dark": dark,
        "Satellite": satellite
    };

    const layerControl = L.control.layers(baseLayers, null, {collapsed:false}).addTo(map);

var latinput = document.querySelector("[name=latitude]");
var lnginput = document.querySelector("[name=longitude]");
var posisi = document.querySelector("[name=posisi]");

var curLocation = [-0.5058111112685578, 100.7787948063588];

map.attributionControl.setPrefix(false);

var marker = new L.marker(curLocation, {
    draggable: true,
});

// mengambil titik koordinat pada saat marker dipindahkan
marker.on('dragend', function (e) {
    var position = marker.getLatLng();

    marker.setLatLng(position, {
        curLocation,
    }).bindPopup(position).update();

    $("#Latitude").val(position.lat);
    $("#Longitude").val(position.lng);
    $("#Posisi").val(position.lat + ',' + position.lng);
});

// mengambil titik koordinat pada saat map di klik
map.on('click', function(e){
    var lat = e.latlng.lat;
    var lng = e.latlng.lng;

    if (!marker){
        marker = L.marker(e.latlng).addTo(map);
    } else {
        marker.setLatLng(e.latlng);
    }

    latinput.value = lat;
    lnginput.value = lng;
    posisi.value = lat + ',' + lng;
});

map.addLayer(marker);
</script>