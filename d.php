<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Map Location Picker</title>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 20px;
      background: #f0f0f0;
    }
    #map {
      height: 400px;
      width: 100%;
      border-radius: 8px;
      box-shadow: 0 0 10px #ccc;
    }
    .controls {
      margin-top: 15px;
    }
    input {
      width: 100%;
      padding: 10px;
      margin-top: 10px;
      border-radius: 6px;
      border: 1px solid #ccc;
    }
    button {
      padding: 10px 20px;
      background: #27ae60;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }
    button:hover {
      background: #219150;
    }
  </style>
</head>
<body>

<h2>Select Pickup Location</h2>
<div id="map"></div>

<div class="controls">
  <button onclick="getLocation()">📍 Use My Current Location</button>
  <input type="text" id="address" placeholder="Pickup Address">
  <input type="hidden" id="lat">
  <input type="hidden" id="lng">
</div>

<script>
let map = L.map('map').setView([20.5937, 78.9629], 5); // Default: India
let marker;

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  maxZoom: 19,
}).addTo(map);

// Handle map click
map.on('click', function(e) {
  setMarker(e.latlng.lat, e.latlng.lng);
});

// Set marker and update fields
function setMarker(lat, lng) {
  if (marker) {
    marker.setLatLng([lat, lng]);
  } else {
    marker = L.marker([lat, lng], { draggable: true }).addTo(map);
    marker.on("dragend", function (e) {
      const pos = e.target.getLatLng();
      updateInputs(pos.lat, pos.lng);
      getAddress(pos.lat, pos.lng);
    });
  }
  updateInputs(lat, lng);
  getAddress(lat, lng);
}

// Update hidden inputs
function updateInputs(lat, lng) {
  document.getElementById('lat').value = lat;
  document.getElementById('lng').value = lng;
}

// Reverse geocode to get address
function getAddress(lat, lng) {
  fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
    .then(res => res.json())
    .then(data => {
      if (data.display_name) {
        document.getElementById('address').value = data.display_name;
      }
    });
}

// Get current location
function getLocation() {
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(function(pos) {
      const lat = pos.coords.latitude;
      const lng = pos.coords.longitude;

      // Center map and place marker
      map.setView([lat, lng], 17);
      setMarker(lat, lng);

      // Update hidden inputs
      updateInputs(lat, lng);

      // Reverse geocode and fill address field
      fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
        .then(res => res.json())
        .then(data => {
          if (data.display_name) {
            document.getElementById('address').value = data.display_name;
          }
        });

      // Fix rendering issues
      setTimeout(() => map.invalidateSize(), 100);
    }, function() {
      alert("Location access denied.");
    });
  } else {
    alert("Geolocation is not supported.");
  }
}

</script>

</body>
</html>
