<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Carte des biens immobiliers</title>
  <style>
    #map {
      height: 600px;
      width: 100%;
    }
  </style>
</head>
<body>
  <h2>Carte des biens immobiliers</h2>
  <div id="map"></div>

  <script>
    function initMap() {
      // Centre sur une position par défaut (ex: Paris)
      var centre = { lat: 48.8566, lng: 2.3522 };

      var map = new google.maps.Map(document.getElementById("map"), {
        zoom: 12,
        center: centre,
      });

      // Biens envoyés depuis CodeIgniter en JSON
      var biens = <?php echo json_encode($biens); ?>;

      biens.forEach(function(bien) {
        var position = { lat: parseFloat(bien.latitude), lng: parseFloat(bien.longitude) };

        var iconColor = bien.disponible == 1
          ? "http://maps.google.com/mapfiles/ms/icons/green-dot.png"
          : "http://maps.google.com/mapfiles/ms/icons/red-dot.png";

        var marker = new google.maps.Marker({
          position: position,
          map: map,
          title: bien.titre,
          icon: iconColor
        });

        var info = new google.maps.InfoWindow({
          content: "<b>" + bien.titre + "</b><br>Status: " + (bien.disponible == 1 ? "Disponible" : "Non disponible")
        });

        marker.addListener("click", function() {
          info.open(map, marker);
        });
      });
    }
  </script>

  <!-- ⚠️ Mets ta propre clé API ici -->
  <script async defer src="https://maps.googleapis.com/maps/api/js?key=TA_CLE_API&callback=initMap"></script>
</body>
</html>
